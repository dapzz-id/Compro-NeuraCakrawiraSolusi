<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationInteractionAndHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_model_has_smart_target_url(): void
    {
        $user = User::factory()->create([
            'role'    => 'client',
            'nik'     => '3271012345670001',
            'address' => 'Jl. Thamrin No 1',
        ]);
        $admin = User::factory()->create(['role' => 'superadmin']);

        // Explicit action_url
        $notif1 = Notification::create([
            'user_id'    => $user->id,
            'title'      => 'Custom Alert',
            'message'    => 'Custom message',
            'type'       => 'info',
            'action_url' => 'http://localhost/custom-page',
            'read'       => false,
        ]);
        $this->assertSame('http://localhost/custom-page', $notif1->target_url);

        // KYC user notification fallback
        $notifKyc = Notification::create([
            'user_id' => $user->id,
            'title'   => 'Verifikasi Dokumen Disetujui',
            'message' => 'Dokumen Anda telah disetujui.',
            'type'    => 'success',
            'read'    => false,
        ]);
        $this->assertStringContainsString('tab=legal', $notifKyc->target_url);
        $this->assertStringContainsString('#legal-verification', $notifKyc->target_url);

        // KYC admin notification fallback
        $this->actingAs($admin);
        $notifAdminKyc = Notification::create([
            'user_id' => $admin->id,
            'title'   => 'Pengajuan Verifikasi Legalitas Baru',
            'message' => 'Tiket #123 telah diajukan.',
            'type'    => 'info',
            'read'    => false,
        ]);
        $this->assertSame(route('admin.legal-verifications.index'), $notifAdminKyc->target_url);
    }

    public function test_dropdown_json_endpoint_limits_to_three_and_returns_unread_count(): void
    {
        $user = User::factory()->create([
            'role'    => 'client',
            'nik'     => '3271012345670001',
            'address' => 'Jl. Thamrin No 1',
        ]);

        for ($i = 1; $i <= 5; $i++) {
            Notification::create([
                'user_id' => $user->id,
                'title'   => "Notifikasi #{$i}",
                'message' => "Pesan ke-{$i}",
                'type'    => 'info',
                'read'    => false,
            ]);
        }

        $response = $this->actingAs($user)
            ->getJson('/client/notifications');

        $response->assertOk();
        $response->assertJsonStructure([
            'notifications',
            'unread_count',
        ]);

        $data = $response->json();
        $this->assertCount(3, $data['notifications']);
        $this->assertSame(5, $data['unread_count']);
    }

    public function test_clicking_notification_read_and_redirect_marks_read_and_redirects(): void
    {
        $user = User::factory()->create([
            'role'    => 'client',
            'nik'     => '3271012345670001',
            'address' => 'Jl. Thamrin No 1',
        ]);

        $notif = Notification::create([
            'user_id'    => $user->id,
            'title'      => 'Verifikasi Dokumen Disetujui',
            'message'    => 'Dokumen NIK Anda disetujui',
            'type'       => 'success',
            'action_url' => route('profile.edit', ['tab' => 'legal']) . '#legal-verification',
            'read'       => false,
        ]);

        $this->assertFalse($notif->read);

        $response = $this->actingAs($user)
            ->get("/client/notifications/{$notif->id}/go");

        $response->assertRedirect(route('profile.edit', ['tab' => 'legal']) . '#legal-verification');

        $notif->refresh();
        $this->assertTrue($notif->read);
    }

    public function test_visiting_notification_history_page_automatically_marks_all_as_read(): void
    {
        $user = User::factory()->create([
            'role'    => 'client',
            'nik'     => '3271012345670001',
            'address' => 'Jl. Thamrin No 1',
        ]);

        for ($i = 1; $i <= 4; $i++) {
            Notification::create([
                'user_id' => $user->id,
                'title'   => "Alert #{$i}",
                'message' => "Message #{$i}",
                'type'    => 'info',
                'read'    => false,
            ]);
        }

        $this->assertSame(4, Notification::where('user_id', $user->id)->where('read', false)->count());

        // Regular browser visit to /client/notifications
        $response = $this->actingAs($user)->get('/client/notifications');

        $response->assertOk();
        $response->assertViewIs('client.notifications.index');
        $response->assertSee('Riwayat Notifikasi');

        // All should now be marked as read
        $this->assertSame(0, Notification::where('user_id', $user->id)->where('read', false)->count());
    }

    public function test_profile_page_activates_legal_tab_and_renders_anchor_when_tab_query_present(): void
    {
        $user = User::factory()->create([
            'role'    => 'client',
            'nik'     => '3271012345670001',
            'address' => 'Jl. Thamrin No 1',
        ]);

        $response = $this->actingAs($user)->get('/profile?tab=legal');

        $response->assertOk();
        $response->assertSee('id="legal-verification"', false);
        $response->assertSee("activeTab: 'legal'", false);
    }

    public function test_notification_history_page_localized_in_four_locales(): void
    {
        $user = User::factory()->create([
            'role'    => 'client',
            'nik'     => '3271012345670001',
            'address' => 'Jl. Thamrin No 1',
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title'   => 'Test Title',
            'message' => 'Test message content',
            'type'    => 'info',
            'read'    => false,
        ]);

        $locales = [
            'id'    => 'Riwayat Notifikasi',
            'en'    => 'Notification History',
            'ja'    => '通知履歴',
            'zh_CN' => '通知历史记录',
        ];

        foreach ($locales as $loc => $expectedTitle) {
            $response = $this->actingAs($user)
                ->withSession(['locale' => $loc])
                ->get('/client/notifications');
            $response->assertOk();
            $response->assertSee($expectedTitle);
        }
    }
}
