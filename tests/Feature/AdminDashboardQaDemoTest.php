<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardQaDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_admin_berhasil(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect('/dashboard');
    }

    public function test_dashboard_bisa_diakses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Statistik');
    }

    public function test_staff_tidak_boleh_akses_user_management(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)
            ->get('/users')
            ->assertForbidden();
    }

    public function test_filter_laporan_berjalan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Report::create([
            'title' => 'Inside Range',
            'description' => 'Harus tampil',
            'status' => 'open',
            'report_date' => '2026-05-20',
            'created_by' => $admin->id,
        ]);

        Report::create([
            'title' => 'Outside Range',
            'description' => 'Tidak boleh tampil',
            'status' => 'open',
            'report_date' => '2026-05-01',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get('/reports?start_date=2026-05-19&end_date=2026-05-21')
            ->assertOk()
            ->assertSee('Inside Range')
            ->assertDontSee('Outside Range');
    }

    public function test_export_csv_berhasil(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Report::create([
            'title' => 'Export Demo',
            'description' => 'Harus ikut dalam CSV',
            'status' => 'closed',
            'report_date' => '2026-05-20',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get('/reports/export')
            ->assertOk()
            ->assertSee('Export Demo');
    }
}
