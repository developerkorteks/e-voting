<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Database\Seeders\EVotingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoomTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EVotingSeeder::class);
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
    }

    public function test_room_crud_flow(): void
    {
        $this->get('/admin-rooms')
            ->assertStatus(200)
            ->assertSee('BEM-UNIV-2026');

        $this->get('/admin-rooms/create')->assertStatus(200);

        $this->post('/admin-rooms', [
            'room_code' => 'BEM-FT-2026',
            'title' => 'Pemilihan Ketua BEM Fakultas Teknik',
            'organization' => 'KPUM Fakultas Teknik',
            'description' => 'Pemilihan raya tingkat fakultas.',
            'status' => 'OPEN',
            'start_date' => '2026-12-01T08:00',
            'end_date' => '2026-12-02T16:00',
            'total_voters' => 500,
        ])->assertRedirect('/admin-rooms');

        $room = Room::where('room_code', 'BEM-FT-2026')->firstOrFail();
        $this->assertEquals('01 Dec 2026, 08:00 WIB', $room->start_date);
        $this->assertEquals('02 Dec 2026, 16:00 WIB', $room->end_date);

        $this->get('/admin-rooms/' . $room->id)
            ->assertStatus(200)
            ->assertSee('Pemilihan Ketua BEM Fakultas Teknik');

        $this->get('/admin-rooms/' . $room->id . '/edit')->assertStatus(200);

        $this->put('/admin-rooms/' . $room->id, [
            'room_code' => 'BEM-FT-2026',
            'title' => 'Pemilihan Ketua BEM FT Updated',
            'organization' => 'KPUM Fakultas Teknik',
            'status' => 'CLOSED',
            'total_voters' => 550,
        ])->assertRedirect('/admin-rooms');

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'status' => 'CLOSED',
            'total_voters' => 550,
        ]);

        $this->delete('/admin-rooms/' . $room->id)->assertRedirect('/admin-rooms');
        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }
}
