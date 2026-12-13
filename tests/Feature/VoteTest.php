<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\Room;
use App\Models\Token;
use Database\Seeders\EVotingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EVotingSeeder::class);
    }
    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Bilik Suara:');
        $response->assertSee('VOTE-DEMO-01');
    }

    public function test_invalid_room_key_is_rejected(): void
    {
        $response = $this->post('/enter-room', [
            'room_key' => 'INVALID-KEY-123',
        ]);

        $response->assertRedirect('/#masuk-bilik');
        $response->assertSessionHas('error');
    }

    public function test_used_room_key_shows_warning(): void
    {
        $response = $this->post('/enter-room', [
            'room_key' => 'VOTE-DEMO-99',
        ]);

        $response->assertRedirect('/#masuk-bilik');
        $response->assertSessionHas('warning');
    }

    public function test_valid_room_key_authenticates_voter(): void
    {
        $response = $this->post('/enter-room', [
            'room_key' => 'VOTE-DEMO-01',
        ]);

        $response->assertRedirect(route('vote.room'));
        $response->assertSessionHas('active_voter_token', 'VOTE-DEMO-01');
    }

    public function test_unauthenticated_voter_cannot_access_bilik_suara(): void
    {
        $response = $this->get('/bilik-suara');
        $response->assertRedirect('/#masuk-bilik');
        $response->assertSessionHas('error');
    }

    public function test_authenticated_voter_can_access_bilik_suara(): void
    {
        $response = $this->withSession(['active_voter_token' => 'VOTE-DEMO-01'])
            ->get('/bilik-suara');

        $response->assertStatus(200);
        $response->assertSee('Bilik Suara Digital');
        $response->assertSee('Ahmad Fauzi');
        $response->assertSee('Bima Pratama');
        $response->assertSee('NO. URUT 01');
        $response->assertSee('NO. URUT 02');
    }

    public function test_candidate_detail_page_renders(): void
    {
        $response = $this->get('/kandidat/1');
        $response->assertStatus(200);
        $response->assertSee('Ahmad Fauzi');
        $response->assertSee('Siti Nurhaliza');
        $response->assertSee('Visi Calon');

        $response2 = $this->get('/kandidat/2');
        $response2->assertStatus(200);
        $response2->assertSee('Bima Pratama');
        $response2->assertSee('Dewi Lestari');

        $responseNotFound = $this->get('/kandidat/999');
        $responseNotFound->assertStatus(404);
    }

    public function test_full_voting_flow_and_receipt_generation(): void
    {
        // 1. Masukkan Room Key yang sah
        $enterResponse = $this->post('/enter-room', [
            'room_key' => 'VOTE-DEMO-02',
        ]);
        $enterResponse->assertRedirect(route('vote.room'));

        // 2. Akses Bilik Suara
        $roomResponse = $this->get('/bilik-suara');
        $roomResponse->assertStatus(200);

        // 3. Coblos Paslon 01
        $candidate = Candidate::where('candidate_number', '01')->firstOrFail();
        $initialVotes = $candidate->votes_count;

        $voteResponse = $this->post('/coblos', [
            'candidate_id' => $candidate->id,
        ]);
        $voteResponse->assertRedirect(route('vote.receipt'));

        // Pastikan suara bertambah & token hangus di database
        $this->assertEquals($initialVotes + 1, $candidate->fresh()->votes_count);
        $usedToken = Token::where('key', 'VOTE-DEMO-02')->firstOrFail();
        $this->assertEquals('USED', $usedToken->status);
        $this->assertNotNull($usedToken->receipt_hash);

        // 4. Periksa Halaman Bukti Suara
        $receiptResponse = $this->get('/bukti-suara');
        $receiptResponse->assertStatus(200);
        $receiptResponse->assertSee('Tanda Terima Suara');
        $receiptResponse->assertSee('VOTE-DEMO-02');
        $receiptResponse->assertSee('Ahmad Fauzi');
        $receiptResponse->assertSee('Sah & Terverifikasi', false);

        // 5. Pastikan sesi token pemilih sudah hangus
        $this->assertNull(session('active_voter_token'));

        // 6. Coba masukkan token VOTE-DEMO-02 lagi -> harus ditolak karena sudah USED
        $reEnterResponse = $this->post('/enter-room', [
            'room_key' => 'VOTE-DEMO-02',
        ]);
        $reEnterResponse->assertRedirect('/#masuk-bilik');
        $reEnterResponse->assertSessionHas('warning');
    }

    public function test_closed_room_rejects_voter(): void
    {
        Room::query()->update(['status' => 'CLOSED']);

        $response = $this->post('/enter-room', [
            'room_key' => 'VOTE-DEMO-01',
        ]);

        $response->assertRedirect('/#masuk-bilik');
        $response->assertSessionHas('warning');
        $this->assertNull(session('active_voter_token'));
    }
}
