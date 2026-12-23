<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Services\LedgerService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin (Pre-verified)
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@neuracakrawira.asia',
            'password' => Hash::make('N3ur@Solus12026'),
            'role' => 'superadmin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // 2. Test Midtrans Client (Pre-verified)
        User::create([
            'name' => 'Test Midtrans',
            'email' => 'formidtrans@mail.com',
            'password' => Hash::make('formidtrans123'),
            'role' => 'client',
            'phone' => '081234567890',
            'address' => 'Jl. Jenderal Sudirman Kav. 52-53, Senayan, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12190',
            'nik' => '3171012345670001',
            'nib' => '1234567890123',
            'npwp' => '01.234.567.8-012.000',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // 3. Dedicated Duitku Gateway Test Client (Pre-verified, Complete Encrypted PII & Balance)
        $duitkuClient = User::create([
            'name' => 'Test Duitku',
            'email' => 'forduitku@mail.com',
            'password' => Hash::make('forduitku123'),
            'role' => 'client',
            'phone' => '081234567890',
            'address' => 'Jl. Jenderal Sudirman Kav. 52-53, Senayan, Kebayoran Baru, Jakarta Selatan, DKI Jakarta 12190',
            'nik' => '3171012345670001',
            'nib' => '1234567890123',
            'npwp' => '01.234.567.8-012.000',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // Provision initial balance with cryptographically signed Ledger record
        // app(LedgerService::class)->record(
        //     $duitkuClient,
        //     'credit',
        //     1000000,
        //     'Initial Balance for Duitku Gateway Simulation'
        // );

        // 4. Primary Service & Active Service Plans
        $service = Service::create([
            'name' => 'Satu Sekolah',
            'description' => 'Platform manajemen sekolah terpadu dengan fitur absensi cerdas dan e-learning.',
            'features' => [
                'Absensi Wajah & RFID Terintegrasi',
                'Portal E-Learning (CBT, Tugas, Materi)',
                'Sistem Informasi Akademik (Nilai, Raport)',
                'Manajemen SPP & Keuangan',
                'Mobile App untuk Siswa & Orang Tua'
            ],
        ]);

        ServicePlan::create(['service_id' => $service->id, 'name' => '1 Bulan', 'duration_months' => 1, 'price' => 150000]);
        ServicePlan::create(['service_id' => $service->id, 'name' => '3 Bulan', 'duration_months' => 3, 'price' => 400000]);
        ServicePlan::create(['service_id' => $service->id, 'name' => '5 Bulan', 'duration_months' => 5, 'price' => 600000]);
        ServicePlan::create(['service_id' => $service->id, 'name' => '1 Tahun', 'duration_months' => 12, 'price' => 1200000]);
        ServicePlan::create(['service_id' => $service->id, 'name' => '3 Tahun', 'duration_months' => 36, 'price' => 3000000]);

        // 5. Multi-Tenant SaaS Client Registration
        $this->call(SaaSClientSeeder::class);
    }
}
