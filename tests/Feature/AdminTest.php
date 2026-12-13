<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\Token;
use App\Models\User;
use Database\Seeders\EVotingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EVotingSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin-candidates')->assertRedirect('/admin/login');
        $this->get('/admin-rooms')->assertRedirect('/admin/login');
        $this->get('/admin-tokens')->assertRedirect('/admin/login');
        $this->get('/admin-results')->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_gets_forbidden(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/admin')
            ->assertStatus(403);
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@evoting.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => 'admin@evoting.test',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
    }

    public function test_admin_dashboard_renders_successfully(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Pemilihan');
        $response->assertSee('BEM-UNIV-2026');
        $response->assertSee('Ahmad Fauzi');
        $response->assertSee('admin-assets/css/app.min.css');
        $response->assertSee('admin-assets/js/app.min.js');
    }

    public function test_admin_dashboard_paginates_tokens(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $room = Room::first();

        for ($i = 1; $i <= 12; $i++) {
            Token::create([
                'room_id' => $room->id,
                'key' => 'PAGE-TOK-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'label' => 'Batch',
                'status' => 'UNUSED',
            ]);
        }

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('tokens_page=2');
    }

    public function test_admin_login_renders_successfully(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
        $response->assertSee('Panel Admin E-Voting');
        $response->assertSee('admin-assets/css/app.min.css');
    }

    public function test_admin_results_renders_successfully(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin-results');

        $response->assertStatus(200);
        $response->assertSee('Rekapitulasi & Grafik Perolehan Suara', false);
        $response->assertSee('apexcharts.min.js');
    }
}
