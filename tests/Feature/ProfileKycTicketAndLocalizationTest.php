<?php

namespace Tests\Feature;

use App\Models\LegalVerificationRequest;
use App\Models\User;
use App\Support\PiiHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileKycTicketAndLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_kyc_ticket_with_identity_and_attachment(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'nik' => null,
            'nib' => null,
            'npwp' => null,
        ]);

        $file = UploadedFile::fake()->image('ktp_scan.jpg', 600, 400);
        $nibFile = UploadedFile::fake()->image('nib_scan.jpg', 600, 400);
        $npwpFile = UploadedFile::fake()->image('npwp_scan.jpg', 600, 400);

        $response = $this->actingAs($user)->post('/profile/legal-verification', [
            'country'       => 'ID',
            'legal_name'    => 'John Doe Legal',
            'legal_address' => 'Jl. Jenderal Sudirman No. 45, Jakarta Pusat',
            'nik'           => '3171012345670001',
            'nib'           => '1234567890123',
            'npwp'          => '01.234.567.8-012.000',
            'ktp_photo'     => $file,
            'nib_photo'     => $nibFile,
            'npwp_photo'    => $npwpFile,
        ]);

        $response->assertSessionHas('success');

        $ticket = LegalVerificationRequest::where('user_id', $user->id)->first();
        $this->assertNotNull($ticket);
        $this->assertStringStartsWith('KYC-', $ticket->ticket_no);
        $this->assertSame('John Doe Legal', $ticket->legal_name);
        $this->assertSame('Jl. Jenderal Sudirman No. 45, Jakarta Pusat', $ticket->legal_address);
        $this->assertSame('pending', $ticket->status);
        $this->assertNotNull($ticket->ktp_photo_path);

        Storage::disk('public')->assertExists($ticket->ktp_photo_path);
    }

    public function test_superadmin_approval_copies_ticket_identity_to_user(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'superadmin']);
        $user = User::factory()->create([
            'nik' => null,
            'nib' => null,
            'npwp' => null,
            'legal_name' => null,
            'legal_address' => null,
            'ktp_photo_path' => null,
        ]);

        $file = UploadedFile::fake()->create('ktp_card.png', 400, 'image/png');
        $storedPath = $file->store('legal_docs', 'public');

        $ticket = LegalVerificationRequest::create([
            'user_id'        => $user->id,
            'type'           => 'initial',
            'legal_name'     => 'Alice Wonderland',
            'legal_address'  => 'Sudirman Central Business District',
            'ktp_photo_path' => $storedPath,
            'nik'            => '3271012345670008',
            'nib'            => '9876543210987',
            'npwp'           => '09.876.543.2-098.000',
            'status'         => 'pending',
            'submitted_at'   => now(),
        ]);

        $response = $this->actingAs($admin)->post("/admin/legal-verifications/{$ticket->id}/approve");
        $response->assertSessionHas('success');

        $ticket->refresh();
        $this->assertSame('approved', $ticket->status);

        $user->refresh();
        $this->assertSame('3271012345670008', $user->nik);
        $this->assertSame('Alice Wonderland', $user->legal_name);
        $this->assertSame('Sudirman Central Business District', $user->legal_address);
        $this->assertSame($storedPath, $user->ktp_photo_path);
        $this->assertNotNull($user->legal_verified_at);
    }

    public function test_profile_page_renders_localized_legal_terms_in_four_locales(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'nik' => '3171012345670001',
            'nib' => '1234567890123',
            'npwp' => '01.234.567.8-012.000',
            'legal_name' => 'Budi Santoso Legal',
            'legal_address' => 'Jl. Thamrin No. 1, Jakarta',
        ]);

        $locales = [
            'id'    => 'Nomor Induk Kependudukan (NIK / KTP)',
            'en'    => 'National Identification Number',
            'zh_CN' => '居民身份证号码',
            'ja'    => '個人識別番号',
        ];

        foreach ($locales as $locale => $expectedSubstring) {
            App::setLocale($locale);
            session(['locale' => $locale]);

            $response = $this->actingAs($user)->get('/profile');
            $response->assertOk();
            $response->assertSee($expectedSubstring);
        }
    }

    public function test_user_can_submit_kyc_ticket_with_nib_and_npwp_photos_and_approval_copies_all(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'superadmin']);
        $user = User::factory()->create([
            'nik' => null,
            'nib' => null,
            'npwp' => null,
        ]);

        $ktpFile = UploadedFile::fake()->image('ktp.jpg', 600, 400);
        $nibFile = UploadedFile::fake()->createWithContent('nib.pdf', "%PDF-1.4\n% " . str_repeat('A', 200) . "\n1 0 obj<</Type/Catalog>>endobj\nxref\n0 1\ntrailer<</Root 1 0 R>>\n%%EOF");
        $npwpFile = UploadedFile::fake()->image('npwp.png', 600, 400);

        $response = $this->actingAs($user)->post('/profile/legal-verification', [
            'country'       => 'ID',
            'legal_name'    => 'Enterprise Corp',
            'legal_address' => 'Tokyo Chiyoda-ku 1-1',
            'nik'           => '1234567890123456',
            'nib'           => '9876543210123',
            'npwp'          => '12.345.678.9-012.000',
            'ktp_photo'     => $ktpFile,
            'nib_photo'     => $nibFile,
            'npwp_photo'    => $npwpFile,
        ]);

        $response->assertSessionHas('success');

        $ticket = LegalVerificationRequest::where('user_id', $user->id)->first();
        $this->assertNotNull($ticket);
        $this->assertNotNull($ticket->ktp_photo_path);
        $this->assertNotNull($ticket->nib_photo_path);
        $this->assertNotNull($ticket->npwp_photo_path);

        Storage::disk('public')->assertExists($ticket->ktp_photo_path);
        Storage::disk('public')->assertExists($ticket->nib_photo_path);
        Storage::disk('public')->assertExists($ticket->npwp_photo_path);

        // Approve by admin
        $approveResponse = $this->actingAs($admin)->post("/admin/legal-verifications/{$ticket->id}/approve");
        $approveResponse->assertSessionHas('success');

        $user->refresh();
        $this->assertSame($ticket->nib_photo_path, $user->nib_photo_path);
        $this->assertSame($ticket->npwp_photo_path, $user->npwp_photo_path);
    }
}
