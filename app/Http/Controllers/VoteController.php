<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Room;
use App\Models\Token;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    /**
     * Halaman landing awal
     */
    public function index()
    {
        $room = Room::where('status', 'OPEN')->latest()->first() ?? Room::latest()->first();

        $candidates = $room
            ? $room->candidates()->orderBy('candidate_number')->get()
            : collect();

        $demoTokens = $room
            ? $room->tokens()->where('key', 'like', 'VOTE-DEMO-%')->orderBy('key')->get()
            : collect();

        return view('landing.index', compact('room', 'candidates', 'demoTokens'));
    }

    /**
     * Validasi Room Key untuk masuk ke Bilik Suara
     */
    public function enterRoom(Request $request)
    {
        $request->validate([
            'room_key' => 'required|string',
        ]);

        $key = strtoupper(trim($request->input('room_key')));
        $token = Token::with('room')->where('key', $key)->first();

        if (!$token) {
            return redirect('/#masuk-bilik')
                ->with('error', "Room Key '{$key}' tidak ditemukan dalam daftar pemilih sah. Mohon periksa kembali token Anda.")
                ->withInput();
        }

        if (!$token->room || $token->room->status !== 'OPEN') {
            return redirect('/#masuk-bilik')
                ->with('warning', 'Room pemilihan untuk token ini sedang ditutup oleh panitia.')
                ->withInput();
        }

        if ($token->status === 'USED') {
            $usedTime = $token->used_at ?? 'sebelumnya';
            return redirect('/#masuk-bilik')
                ->with('warning', "Room Key '{$key}' sudah pernah digunakan untuk mencoblos pada {$usedTime}. Setiap token hanya berlaku satu kali.")
                ->withInput();
        }

        $request->session()->put('active_voter_token', $token->key);

        return redirect()->route('vote.room')
            ->with('success', "Room Key '{$token->key}' terverifikasi! Silakan gunakan hak suara Anda secara bijak.");
    }

    /**
     * Halaman Bilik Suara (Daftar Paslon untuk Dicoblos)
     */
    public function votingRoom(Request $request)
    {
        $activeKey = $request->session()->get('active_voter_token');

        if (!$activeKey) {
            return redirect('/#masuk-bilik')
                ->with('error', 'Akses ditolak. Silakan masukkan Room Key (Token) Anda terlebih dahulu untuk membuka Bilik Suara.');
        }

        $token = Token::with('room')->where('key', $activeKey)->first();

        if (!$token || $token->status === 'USED' || !$token->room || $token->room->status !== 'OPEN') {
            $request->session()->forget('active_voter_token');
            return redirect('/#masuk-bilik')
                ->with('warning', 'Room Key Anda sudah tidak berlaku, telah digunakan, atau room pemilihan sudah ditutup.');
        }

        $room = $token->room;
        $candidates = $room->candidates()->orderBy('candidate_number')->get();

        return view('landing.room', compact('room', 'candidates', 'activeKey'));
    }

    /**
     * Halaman Detail Visi Misi Kandidat
     */
    public function candidateDetail(Request $request, $id)
    {
        $candidate = Candidate::with('room')->findOrFail($id);
        $room = $candidate->room;
        $activeKey = $request->session()->get('active_voter_token');

        return view('landing.candidate', compact('candidate', 'room', 'activeKey'));
    }

    /**
     * Proses Coblos Paslon (Eksekusi Suara)
     */
    public function castVote(Request $request)
    {
        $activeKey = $request->session()->get('active_voter_token');

        if (!$activeKey) {
            return redirect('/#masuk-bilik')
                ->with('error', 'Sesi pemilihan Anda telah kedaluwarsa. Silakan masukkan Room Key kembali.');
        }

        $request->validate([
            'candidate_id' => 'required|integer',
        ]);

        $candidateId = (int) $request->input('candidate_id');

        $result = DB::transaction(function () use ($activeKey, $candidateId) {
            $token = Token::with('room')->where('key', $activeKey)->lockForUpdate()->first();

            if (!$token || $token->status === 'USED' || !$token->room || $token->room->status !== 'OPEN') {
                return ['error' => 'Token sudah tidak berlaku atau room pemilihan sudah ditutup.', 'redirect' => '/#masuk-bilik'];
            }

            $chosenCandidate = Candidate::where('id', $candidateId)
                ->where('room_id', $token->room_id)
                ->first();

            if (!$chosenCandidate) {
                return ['error' => 'Paslon pilihan tidak valid.', 'redirect' => null];
            }

            $timestamp = now()->format('d M Y, H:i') . ' WIB';
            $receiptHash = 'VOTE-' . strtoupper(substr(hash('sha256', $activeKey . microtime(true) . 'E-VOTE-SECRET'), 0, 16));

            $chosenCandidate->increment('votes_count');

            $token->update([
                'status' => 'USED',
                'used_at' => $timestamp,
                'receipt_hash' => $receiptHash,
            ]);

            return [
                'receipt' => [
                    'room_id' => $token->room_id,
                    'token_key' => $token->key,
                    'receipt_hash' => $receiptHash,
                    'candidate_number' => $chosenCandidate->candidate_number,
                    'chairman' => $chosenCandidate->chairman,
                    'vice_chairman' => $chosenCandidate->vice_chairman,
                    'timestamp' => $timestamp,
                ],
            ];
        });

        if (isset($result['error'])) {
            if ($result['redirect']) {
                $request->session()->forget('active_voter_token');
                return redirect($result['redirect'])->with('warning', $result['error']);
            }

            return back()->with('error', $result['error']);
        }

        $request->session()->forget('active_voter_token');
        $request->session()->put('last_vote_receipt', $result['receipt']);

        return redirect()->route('vote.receipt')
            ->with('success', 'Suara Anda berhasil tercatat dengan aman dan rahasia!');
    }

    /**
     * Halaman Bukti Suara / Receipt
     */
    public function receipt(Request $request)
    {
        $receipt = $request->session()->get('last_vote_receipt');

        if (!$receipt) {
            return redirect()->route('home');
        }

        $room = isset($receipt['room_id'])
            ? Room::find($receipt['room_id'])
            : Room::latest()->first();

        return view('landing.receipt', compact('receipt', 'room'));
    }
}
