<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Database\Seeders\EVotingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTransactionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EVotingSeeder::class);
    }

    public function test_guest_is_redirected_from_transactions_page(): void
    {
        $this->get('/admin-transactions')->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_transactions_cashflow_and_toggle_room_status(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $paidRoom = Room::create([
            'room_code' => 'ROOM-PAID1',
            'tracking_code' => 'TRK-PAID01',
            'title' => 'Pemilihan HIMA Paid',
            'organization' => 'HIMA Mesin',
            'buyer_name' => 'Budi Santoso',
            'buyer_contact' => '08123456789',
            'status' => 'OPEN',
            'duration_days' => 2,
            'total_voters' => 100,
            'total_price' => 105000,
            'payment_status' => 'PAID',
            'gateway_total_amount' => 105123,
        ]);

        Room::create([
            'room_code' => 'ROOM-PEND1',
            'tracking_code' => 'TRK-PEND01',
            'title' => 'Pemilihan HIMA Pending',
            'organization' => 'HIMA Elektro',
            'buyer_name' => 'Sari Dewi',
            'buyer_contact' => '08987654321',
            'status' => 'CLOSED',
            'duration_days' => 1,
            'total_voters' => 50,
            'total_price' => 65000,
            'payment_status' => 'PENDING',
            'gateway_total_amount' => 65432,
        ]);

        $response = $this->actingAs($admin)->get('/admin-transactions');

        $response->assertStatus(200);
        $response->assertSee('TRK-PAID01');
        $response->assertSee('TRK-PEND01');
        $response->assertSee('Rp 105.123');
        $response->assertSee('Rp 65.432');
        $response->assertSee('AKTIF (OPEN)');
        $response->assertSee('NONAKTIF (CLOSED)');
        $response->assertSee('apexcharts.min.js');

        // Toggle paidRoom dari OPEN ke CLOSED
        $this->actingAs($admin)
            ->patch('/admin-transactions/' . $paidRoom->id . '/toggle')
            ->assertRedirect('/admin-transactions');

        $this->assertDatabaseHas('rooms', [
            'id' => $paidRoom->id,
            'status' => 'CLOSED',
        ]);

        // Toggle kembali dari CLOSED ke OPEN
        $this->actingAs($admin)
            ->patch('/admin-transactions/' . $paidRoom->id . '/toggle')
            ->assertRedirect('/admin-transactions');

        $this->assertDatabaseHas('rooms', [
            'id' => $paidRoom->id,
            'status' => 'OPEN',
        ]);
    }
}
