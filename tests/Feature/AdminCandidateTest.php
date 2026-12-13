<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\EVotingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCandidateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EVotingSeeder::class);
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
    }

    public function test_candidate_crud_flow(): void
    {
        Storage::fake('public');
        $room = Room::first();

        $this->get('/admin-candidates')
            ->assertStatus(200)
            ->assertSee('Ahmad Fauzi');

        $this->get('/admin-candidates/create')
            ->assertStatus(200);

        $file = UploadedFile::fake()->image('paslon3.jpg', 400, 400);

        $this->post('/admin-candidates', [
            'room_id' => $room->id,
            'candidate_number' => '03',
            'chairman' => 'Rizky Pratama',
            'vice_chairman' => 'Nadia Putri',
            'faculty' => 'Fakultas Hukum',
            'tagline' => 'Kampus Adil dan Transparan',
            'photo' => $file,
            'vision' => 'Mewujudkan tata kelola mahasiswa yang transparan dan adil.',
            'missions' => "Misi pertama untuk transparansi.\nMisi kedua untuk advokasi.",
        ])->assertRedirect('/admin-candidates');

        $candidate = Candidate::where('candidate_number', '03')->firstOrFail();
        Storage::disk('public')->assertExists(str_replace('storage/', '', $candidate->photo));

        $this->get('/admin-candidates/' . $candidate->id)
            ->assertStatus(200)
            ->assertSee('Rizky Pratama');

        $this->get('/admin-candidates/' . $candidate->id . '/edit')
            ->assertStatus(200);

        $this->put('/admin-candidates/' . $candidate->id, [
            'room_id' => $room->id,
            'candidate_number' => '03',
            'chairman' => 'Rizky Pratama Updated',
            'vice_chairman' => 'Nadia Putri',
            'faculty' => 'Fakultas Hukum',
            'tagline' => 'Kampus Adil dan Transparan',
            'vision' => 'Mewujudkan tata kelola mahasiswa yang transparan dan adil.',
            'missions' => "Misi pertama untuk transparansi.",
        ])->assertRedirect('/admin-candidates');

        $this->assertDatabaseHas('candidates', [
            'id' => $candidate->id,
            'chairman' => 'Rizky Pratama Updated',
        ]);

        $this->delete('/admin-candidates/' . $candidate->id)
            ->assertRedirect('/admin-candidates');

        $this->assertDatabaseMissing('candidates', ['id' => $candidate->id]);
    }
}
