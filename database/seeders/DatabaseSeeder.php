<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\UatChecklist;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin QA',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Staff QA',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'email_verified_at' => now(),
            ],
        );

        $statuses = ['open', 'in_progress', 'closed'];

        for ($i = 1; $i <= 20; $i++) {
            Report::updateOrCreate(
                ['title' => 'Laporan Demo '.$i],
                [
                    'description' => 'Data dummy laporan untuk latihan filter, export, dan debugging.',
                    'status' => $statuses[$i % 3],
                    'report_date' => now()->subDays($i % 8)->toDateString(),
                    'created_by' => $i % 2 === 0 ? $admin->id : $staff->id,
                ],
            );
        }

        $items = [
            ['Login', 'Admin login dengan kredensial valid', 'Admin diarahkan ke dashboard.', 'PASS', ''],
            ['Login', 'Staff login dengan kredensial valid', 'Staff diarahkan ke dashboard.', 'PASS', ''],
            ['Dashboard', 'Admin melihat statistik', 'Total user, total laporan, dan laporan hari ini tampil benar.', 'FAIL', 'Total laporan perlu diverifikasi.'],
            ['User Management', 'Admin membuka list user', 'List user tampil dan bisa dipaginasi.', 'PASS', ''],
            ['User Management', 'Staff membuka list user', 'Akses ditolak 403.', 'FAIL', 'Periksa middleware role.'],
            ['Laporan', 'Filter tanggal awal dan akhir', 'Data yang tampil sesuai rentang tanggal.', 'FAIL', 'Filter tanggal perlu debugging.'],
            ['Laporan', 'Filter status open', 'Hanya laporan open yang tampil.', 'PASS', ''],
            ['Laporan', 'Export CSV', 'File CSV berisi header dan data.', 'FAIL', 'Export hanya header.'],
            ['Laporan', 'Tambah laporan valid', 'Laporan tersimpan.', 'FAIL', 'Validasi title terlalu ketat.'],
            ['UAT Checklist', 'Buka halaman checklist', 'Daftar skenario, status, dan catatan tampil.', 'PASS', ''],
        ];

        foreach ($items as [$module, $scenario, $expected, $status, $notes]) {
            UatChecklist::updateOrCreate(
                ['module' => $module, 'scenario' => $scenario],
                [
                    'expected_result' => $expected,
                    'status' => $status,
                    'notes' => $notes,
                ],
            );
        }
    }
}
