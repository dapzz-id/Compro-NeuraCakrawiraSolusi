<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServicePlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederAccountsTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_provisions_pre_verified_accounts_and_duitku_client(): void
    {
        $this->seed();

        // 1. Super Admin
        $superAdmin = User::where('email', 'admin@neuracakrawira.asia')->first();
        $this->assertNotNull($superAdmin, 'Super Admin account must exist');
        $this->assertEquals('superadmin', $superAdmin->role);
        $this->assertNotNull($superAdmin->email_verified_at, 'Super Admin must be pre-verified');
        $this->assertTrue((bool) $superAdmin->is_active, 'Super Admin must be active');

        // 2. Test Midtrans Client
        $midtrans = User::where('email', 'formidtrans@mail.com')->first();
        $this->assertNotNull($midtrans, 'Test Midtrans account must exist');
        $this->assertEquals('client', $midtrans->role);
        $this->assertNotNull($midtrans->email_verified_at, 'Test Midtrans must be pre-verified');
        $this->assertTrue((bool) $midtrans->is_active, 'Test Midtrans must be active');

        // 3. Test Duitku Client
        $duitku = User::where('email', 'forduitku@mail.com')->first();
        $this->assertNotNull($duitku, 'Test Duitku account must exist');
        $this->assertEquals('client', $duitku->role);
        $this->assertNotNull($duitku->email_verified_at, 'Test Duitku account must be pre-verified');
        $this->assertTrue((bool) $duitku->is_active, 'Test Duitku account must be active');

        // Verify Encrypted PII values are properly stored and decrypted
        $this->assertEquals('081234567890', $duitku->phone);
        $this->assertEquals('3171012345670001', $duitku->nik);
        $this->assertEquals('1234567890123', $duitku->nib);
        $this->assertEquals('01.234.567.8-012.000', $duitku->npwp);
        $this->assertStringContainsString('Sudirman', $duitku->address);

        // 4. Primary Service & Active Service Plans
        $service = Service::where('name', 'Satu Sekolah')->first();
        $this->assertNotNull($service, 'Satu Sekolah service must exist');

        $plans = ServicePlan::where('service_id', $service->id)->get();
        $this->assertCount(5, $plans, 'Satu Sekolah must have 5 active service plans');

        $planNames = $plans->pluck('name')->toArray();
        $this->assertContains('1 Bulan', $planNames);
        $this->assertContains('3 Bulan', $planNames);
        $this->assertContains('5 Bulan', $planNames);
        $this->assertContains('1 Tahun', $planNames);
        $this->assertContains('3 Tahun', $planNames);
    }
}
