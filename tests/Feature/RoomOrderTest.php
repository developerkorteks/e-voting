<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\Token;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RoomOrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.gateqris.base_url' => 'https://gateqris.grnstore.my.id',
            'services.gateqris.public_key' => 'test-pub-key',
            'services.gateqris.secret_key' => 'test-secret-key',
        ]);
    }

    public function test_order_page_renders_successfully(): void
    {
        $this->get('/pesan-room')
            ->assertStatus(200)
            ->assertSee('Pesan Room Pemilihan')
            ->assertSee('Estimasi Biaya Room');
    }

    public function test_guest_can_order_room_with_candidates_and_activate_via_sandbox(): void
    {
        Http::fake([
            'https://gateqris.grnstore.my.id/api/v1/invoice/create' => Http::response([
                'id' => 'inv-uuid-1234',
                'baseAmount' => 80000,
                'uniqueCode' => 123,
                'totalAmount' => 80123,
                'status' => 'PENDING',
                'qrisString' => '000201010212MOCKQRIS',
            ], 200),
            'https://gateqris.grnstore.my.id/api/v1/sandbox/simulate-payment' => Http::response([
                'invoiceId' => 'inv-uuid-1234',
                'status' => 'PAID',
                'settled' => true,
                'sandbox' => true,
            ], 200),
        ]);

        $response = $this->post('/pesan-room', [
            'organization' => 'HIMA Informatika',
            'buyer_name' => 'Andi Wijaya',
            'buyer_contact' => '081234567890',
            'title' => 'Pemilihan Ketua HIMA 2026',
            'description' => 'Pemilihan pengurus baru.',
            'start_date' => '2026-12-20T08:00',
            'duration_days' => 3,
            'total_voters' => 20,
            'candidates' => [
                [
                    'candidate_number' => '01',
                    'chairman' => 'Calon Ketua Satu',
                    'vice_chairman' => 'Calon Wakil Satu',
                    'faculty' => 'Informatika',
                    'tagline' => 'Maju Bersama',
                    'vision' => 'Visi paslon satu yang jelas.',
                    'missions' => "Misi 1\nMisi 2",
                ],
                [
                    'candidate_number' => '02',
                    'chairman' => 'Calon Ketua Dua',
                    'vice_chairman' => 'Calon Wakil Dua',
                    'faculty' => 'Informatika',
                    'tagline' => 'Karya Nyata',
                    'vision' => 'Visi paslon dua yang jelas.',
                    'missions' => "Misi A\nMisi B",
                ],
            ],
        ]);

        $room = Room::where('title', 'Pemilihan Ketua HIMA 2026')->firstOrFail();

        $this->assertEquals(80000, $room->total_price);
        $this->assertEquals(80123, $room->gateway_total_amount);
        $this->assertEquals('PENDING', $room->payment_status);
        $this->assertEquals('CLOSED', $room->status);
        $this->assertEquals(2, $room->candidates()->count());
        $this->assertEquals(0, $room->tokens()->count());

        $response->assertRedirect(route('order.tracking', ['code' => $room->tracking_code]));

        // Simulasikan pembayaran sandbox
        $this->post('/tracking/simulasi-bayar', [
            'tracking_code' => $room->tracking_code,
        ])->assertRedirect(route('order.tracking', ['code' => $room->tracking_code]));

        $room->refresh();
        $this->assertEquals('PAID', $room->payment_status);
        $this->assertEquals('OPEN', $room->status);
        $this->assertEquals(20, $room->tokens()->count());

        // Tracking page menampilkan daftar token
        $this->get('/tracking?code=' . $room->tracking_code)
            ->assertStatus(200)
            ->assertSee('Calon Ketua Satu')
            ->assertSee($room->tokens()->first()->key);

        // Token yang digenerate bisa langsung dipakai voter untuk memilih
        $token = $room->tokens()->first();
        $this->post('/enter-room', ['room_key' => $token->key])
            ->assertRedirect(route('vote.room'));
    }

    public function test_gateqris_webhook_verifies_signature_and_activates_room(): void
    {
        $room = Room::create([
            'room_code' => 'ROOM-WH01',
            'tracking_code' => 'TRK-WH0001',
            'title' => 'Pemilihan Webhook Test',
            'organization' => 'Org Test',
            'status' => 'CLOSED',
            'duration_days' => 1,
            'total_voters' => 15,
            'total_price' => 47500,
            'payment_status' => 'PENDING',
            'gateway_invoice_id' => 'uuid-webhook-999',
        ]);

        $body = json_encode([
            'id' => 'uuid-webhook-999',
            'status' => 'PAID',
            'totalAmount' => 47611,
        ]);

        // Signature salah -> 401
        $this->call('POST', '/api/webhook/gateqris', [], [], [], [
            'HTTP_X_TIMESTAMP' => (string) time(),
            'HTTP_X_SIGNATURE' => 'invalid-signature',
            'CONTENT_TYPE' => 'application/json',
        ], $body)->assertStatus(401);

        // Signature valid -> 200 & room aktif
        $timestamp = (string) time();
        $signature = hash_hmac('sha256', $timestamp . '.' . $body, 'test-secret-key');

        $this->call('POST', '/api/webhook/gateqris', [], [], [], [
            'HTTP_X_TIMESTAMP' => $timestamp,
            'HTTP_X_SIGNATURE' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ], $body)->assertStatus(200);

        $room->refresh();
        $this->assertEquals('PAID', $room->payment_status);
        $this->assertEquals('OPEN', $room->status);
        $this->assertEquals(15, Token::where('room_id', $room->id)->count());
    }
}
