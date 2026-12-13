<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Room;
use App\Models\Token;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class RoomOrderController extends Controller
{
    public static function calculatePrice(int $totalVoters, int $durationDays): int
    {
        return 25000 + ($totalVoters * 500) + ($durationDays * 15000);
    }

    private function gateqrisHeaders(string $rawBody = '', ?string $idempotencyKey = null): array
    {
        $publicKey = (string) config('services.gateqris.public_key');
        $secretKey = (string) config('services.gateqris.secret_key');
        $timestamp = (string) time();
        $signature = hash_hmac('sha256', $timestamp . '.' . $rawBody, $secretKey);

        $headers = [
            'X-Public-Key' => $publicKey,
            'X-Timestamp' => $timestamp,
            'X-Signature' => $signature,
            'Accept' => 'application/json',
        ];

        if ($idempotencyKey) {
            $headers['X-Idempotency-Key'] = $idempotencyKey;
        }

        return $headers;
    }

    private function activatePaidRoom(Room $room): void
    {
        DB::transaction(function () use ($room) {
            $lockedRoom = Room::where('id', $room->id)->lockForUpdate()->first();
            if (!$lockedRoom || $lockedRoom->payment_status === 'PAID') {
                return;
            }

            $lockedRoom->update([
                'payment_status' => 'PAID',
                'status' => 'OPEN',
            ]);

            if ($lockedRoom->tokens()->count() === 0) {
                $prefix = strtoupper(substr(preg_replace('/[^A-Z0-9]/i', '', $lockedRoom->room_code), 0, 6) ?: 'VOTE');
                for ($i = 0; $i < $lockedRoom->total_voters; $i++) {
                    do {
                        $key = $prefix . '-' . strtoupper(Str::random(6));
                    } while (Token::where('key', $key)->exists());

                    Token::create([
                        'room_id' => $lockedRoom->id,
                        'key' => $key,
                        'label' => 'Token Pemilih #' . ($i + 1),
                        'status' => 'UNUSED',
                    ]);
                }
            }
        });
    }

    public function create()
    {
        return view('landing.order');
    }

    public function store(Request $request)
    {
        $request->validate([
            'organization' => 'required|string|min:3|max:150',
            'buyer_name' => 'required|string|min:3|max:120',
            'buyer_contact' => 'required|string|min:5|max:120',
            'title' => 'required|string|min:5|max:200',
            'description' => 'nullable|string|max:1000',
            'start_date' => 'required|date',
            'duration_days' => 'required|integer|min:1|max:30',
            'total_voters' => 'required|integer|min:10|max:5000',
            'candidates' => 'required|array|min:2',
            'candidates.*.candidate_number' => 'required|string|max:10',
            'candidates.*.chairman' => 'required|string|min:3|max:120',
            'candidates.*.vice_chairman' => 'required|string|min:3|max:120',
            'candidates.*.faculty' => 'required|string|min:2|max:120',
            'candidates.*.tagline' => 'required|string|min:3|max:200',
            'candidates.*.vision' => 'required|string|min:5',
            'candidates.*.missions' => 'required|string|min:5',
            'candidates.*.photo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $totalVoters = (int) $request->input('total_voters');
        $durationDays = (int) $request->input('duration_days');
        $totalPrice = self::calculatePrice($totalVoters, $durationDays);

        $trackingCode = 'TRK-' . strtoupper(Str::random(6));
        while (Room::where('tracking_code', $trackingCode)->exists()) {
            $trackingCode = 'TRK-' . strtoupper(Str::random(6));
        }

        $roomCode = 'ROOM-' . strtoupper(Str::random(5));
        while (Room::where('room_code', $roomCode)->exists()) {
            $roomCode = 'ROOM-' . strtoupper(Str::random(5));
        }

        $startCarbon = Carbon::parse($request->input('start_date'));
        $endCarbon = $startCarbon->copy()->addDays($durationDays);

        $idempotencyKey = (string) Str::uuid();
        $payload = json_encode([
            'amount' => $totalPrice,
            'customerRef' => $trackingCode,
            'idempotencyKey' => $idempotencyKey,
        ]);

        $baseUrl = rtrim((string) config('services.gateqris.base_url'), '/');

        try {
            $response = Http::timeout(15)
                ->withHeaders($this->gateqrisHeaders($payload, $idempotencyKey))
                ->withBody($payload, 'application/json')
                ->post($baseUrl . '/api/v1/invoice/create');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal terhubung ke gateway pembayaran GateQRIS: ' . $e->getMessage());
        }

        if (!$response->successful()) {
            return back()
                ->withInput()
                ->with('error', 'GateQRIS menolak pembuatan invoice (' . $response->status() . '). Pastikan kredensial sandbox valid.');
        }

        $invoice = $response->json();

        $room = DB::transaction(function () use ($request, $roomCode, $trackingCode, $startCarbon, $endCarbon, $durationDays, $totalVoters, $totalPrice, $invoice) {
            $createdRoom = Room::create([
                'room_code' => $roomCode,
                'tracking_code' => $trackingCode,
                'title' => $request->input('title'),
                'organization' => $request->input('organization'),
                'buyer_name' => $request->input('buyer_name'),
                'buyer_contact' => $request->input('buyer_contact'),
                'description' => $request->input('description'),
                'status' => 'CLOSED',
                'start_date' => $startCarbon->format('d M Y, H:i') . ' WIB',
                'end_date' => $endCarbon->format('d M Y, H:i') . ' WIB',
                'duration_days' => $durationDays,
                'total_voters' => $totalVoters,
                'total_price' => $totalPrice,
                'payment_status' => 'PENDING',
                'gateway_invoice_id' => $invoice['id'] ?? null,
                'gateway_total_amount' => $invoice['totalAmount'] ?? $totalPrice,
                'gateway_qris_string' => $invoice['qrisString'] ?? null,
            ]);

            foreach ($request->input('candidates', []) as $index => $cand) {
                $photoPath = $index % 2 === 0
                    ? 'landing/images/evote/paslon-1.jpg'
                    : 'landing/images/evote/paslon-2.jpg';

                if ($request->hasFile("candidates.{$index}.photo")) {
                    $file = $request->file("candidates.{$index}.photo");
                    $filename = $file->hashName();
                    $file->storeAs('candidates', $filename, 'public');
                    $photoPath = 'storage/candidates/' . $filename;
                }

                Candidate::create([
                    'room_id' => $createdRoom->id,
                    'candidate_number' => $cand['candidate_number'],
                    'chairman' => $cand['chairman'],
                    'vice_chairman' => $cand['vice_chairman'],
                    'faculty' => $cand['faculty'],
                    'tagline' => $cand['tagline'],
                    'photo' => $photoPath,
                    'vision' => $cand['vision'],
                    'missions' => $cand['missions'],
                    'votes_count' => 0,
                ]);
            }

            return $createdRoom;
        });

        return redirect()->route('order.tracking', ['code' => $room->tracking_code])
            ->with('success', 'Order room tersimpan. Selesaikan pembayaran QRIS untuk mengaktifkan room.');
    }

    public function tracking(Request $request)
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $room = null;
        $candidates = collect();
        $tokens = collect();
        $usedCount = 0;

        if ($code !== '') {
            $room = Room::where('tracking_code', $code)->first();

            if ($room) {
                $candidates = $room->candidates()->orderBy('candidate_number')->get();
                $usedCount = $room->tokens()->where('status', 'USED')->count();
                $tokens = $room->tokens()->latest()->paginate(10)->withQueryString();
            }
        }

        return view('landing.tracking', compact('code', 'room', 'candidates', 'tokens', 'usedCount'));
    }

    public function simulatePayment(Request $request)
    {
        $request->validate(['tracking_code' => 'required|string']);
        $room = Room::where('tracking_code', strtoupper(trim($request->input('tracking_code'))))->firstOrFail();

        if (!$room->gateway_invoice_id) {
            return back()->with('error', 'Invoice GateQRIS tidak ditemukan pada order ini.');
        }

        $payload = json_encode(['invoice_uuid' => $room->gateway_invoice_id]);
        $baseUrl = rtrim((string) config('services.gateqris.base_url'), '/');

        try {
            $response = Http::timeout(15)
                ->withHeaders($this->gateqrisHeaders($payload))
                ->withBody($payload, 'application/json')
                ->post($baseUrl . '/api/v1/sandbox/simulate-payment');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghubungi sandbox GateQRIS: ' . $e->getMessage());
        }

        if ($response->successful() && ($response->json('status') === 'PAID')) {
            $this->activatePaidRoom($room);
            return redirect()->route('order.tracking', ['code' => $room->tracking_code])
                ->with('success', 'Pembayaran terkonfirmasi. Room aktif dan token pemilih sudah siap.');
        }

        return back()->with('error', 'Simulasi pembayaran gagal (' . $response->status() . ').');
    }

    public function checkStatus(Request $request)
    {
        $request->validate(['tracking_code' => 'required|string']);
        $room = Room::where('tracking_code', strtoupper(trim($request->input('tracking_code'))))->firstOrFail();

        if (!$room->gateway_invoice_id) {
            return back()->with('error', 'Invoice GateQRIS tidak ditemukan pada order ini.');
        }

        $baseUrl = rtrim((string) config('services.gateqris.base_url'), '/');

        try {
            $response = Http::timeout(15)
                ->withHeaders($this->gateqrisHeaders(''))
                ->get($baseUrl . '/api/v1/invoice/status/' . $room->gateway_invoice_id);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengecek status ke GateQRIS: ' . $e->getMessage());
        }

        if ($response->successful() && ($response->json('status') === 'PAID')) {
            $this->activatePaidRoom($room);
            return redirect()->route('order.tracking', ['code' => $room->tracking_code])
                ->with('success', 'Pembayaran lunas. Room aktif dan token pemilih sudah siap.');
        }

        return redirect()->route('order.tracking', ['code' => $room->tracking_code])
            ->with('warning', 'Status pembayaran saat ini masih ' . ($response->json('status') ?? $room->payment_status) . '.');
    }

    public function webhook(Request $request)
    {
        $rawBody = $request->getContent();
        $timestamp = (string) $request->header('X-Timestamp', '');
        $signature = (string) $request->header('X-Signature', '');
        $secretKey = (string) config('services.gateqris.secret_key');

        if ($timestamp === '' || $signature === '' || $secretKey === '') {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $expected = hash_hmac('sha256', $timestamp . '.' . $rawBody, $secretKey);
        if (!hash_equals($expected, $signature)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $data = json_decode($rawBody, true);
        if (($data['status'] ?? '') === 'PAID' && !empty($data['id'])) {
            $room = Room::where('gateway_invoice_id', $data['id'])->first();
            if ($room) {
                $this->activatePaidRoom($room);
            }
        }

        return response()->json(['ok' => true]);
    }
}
