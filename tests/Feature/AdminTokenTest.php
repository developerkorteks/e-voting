<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\Token;
use App\Models\User;
use Database\Seeders\EVotingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTokenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EVotingSeeder::class);
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
    }

    public function test_token_crud_and_batch_flow(): void
    {
        $room = Room::first();

        $this->get('/admin-tokens')
            ->assertStatus(200)
            ->assertSee('VOTE-DEMO-01');

        $this->get('/admin-tokens/create')->assertStatus(200);

        $this->post('/admin-tokens', [
            'room_id' => $room->id,
            'key' => 'VOTE-TEST-77',
            'label' => 'Token Uji Coba',
            'quantity' => 1,
        ])->assertRedirect('/admin-tokens');

        $token = Token::where('key', 'VOTE-TEST-77')->firstOrFail();

        $this->post('/admin-tokens', [
            'room_id' => $room->id,
            'key' => 'BATCH',
            'label' => 'Batch Test',
            'quantity' => 3,
        ])->assertRedirect('/admin-tokens');

        $this->assertEquals(3, Token::where('label', 'Batch Test')->count());

        $this->get('/admin-tokens/' . $token->id . '/edit')->assertStatus(200);

        $this->put('/admin-tokens/' . $token->id, [
            'room_id' => $room->id,
            'key' => 'VOTE-TEST-77',
            'label' => 'Token Uji Updated',
            'status' => 'USED',
        ])->assertRedirect('/admin-tokens');

        $this->assertDatabaseHas('tokens', [
            'id' => $token->id,
            'status' => 'USED',
            'label' => 'Token Uji Updated',
        ]);

        $this->delete('/admin-tokens/' . $token->id)->assertRedirect('/admin-tokens');
        $this->assertDatabaseMissing('tokens', ['id' => $token->id]);
    }
}
