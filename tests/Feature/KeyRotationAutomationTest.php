<?php

namespace Tests\Feature;

use App\Console\Commands\RotateAppKeyCommand;
use App\Models\User;
use App\Services\Security\EnvManager;
use Illuminate\Encryption\Encrypter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KeyRotationAutomationTest extends TestCase
{
    use RefreshDatabase;

    protected string $tempEnvPath;
    protected string $originalAppKey;
    protected array $originalPreviousKeys;

    protected function setUp(): void
    {
        parent::setUp();
        $this->originalAppKey = config('app.key');
        $this->originalPreviousKeys = config('app.previous_keys') ?? [];

        $this->tempEnvPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test_pdp_env_' . bin2hex(random_bytes(6));
    }

    protected function tearDown(): void
    {
        if (file_exists($this->tempEnvPath)) {
            @unlink($this->tempEnvPath);
        }

        // Restore original configuration in runtime
        putenv("APP_KEY={$this->originalAppKey}");
        $_ENV['APP_KEY'] = $this->originalAppKey;
        $_SERVER['APP_KEY'] = $this->originalAppKey;
        config([
            'app.key' => $this->originalAppKey,
            'app.previous_keys' => $this->originalPreviousKeys,
        ]);
        $this->app->forgetInstance('encrypter');
        Crypt::clearResolvedInstances();

        parent::tearDown();
    }

    public function test_scenario_a_initializes_new_key_when_app_key_is_empty(): void
    {
        $content = <<<'ENV'
APP_NAME="Neura Cakrawira Solusi"
APP_KEY=
APP_PREVIOUS_KEYS=
ENV;
        file_put_contents($this->tempEnvPath, $content);

        $envManager = new EnvManager($this->tempEnvPath);

        // Bind custom EnvManager for the command
        $this->app->bind(RotateAppKeyCommand::class, function () use ($envManager) {
            return new RotateAppKeyCommand($envManager);
        });

        $this->artisan('pdp:rotate-app-key', ['--force' => true])
            ->expectsOutputToContain('Mendeteksi APP_KEY belum disetel')
            ->expectsOutputToContain('Kunci utama (APP_KEY) berhasil diinisialisasi pertama kali')
            ->assertSuccessful();

        $generatedKey = $envManager->get('APP_KEY');
        $this->assertNotEmpty($generatedKey);
        $this->assertStringStartsWith('base64:', $generatedKey);
        $this->assertEquals('', $envManager->get('APP_PREVIOUS_KEYS'));
    }

    public function test_scenario_b_rotates_existing_key_and_re_encrypts_pii_data(): void
    {
        $oldKey = $this->originalAppKey;

        $content = <<<ENV
APP_NAME="Neura Cakrawira Solusi"
APP_KEY={$oldKey}
APP_PREVIOUS_KEYS=
ENV;
        file_put_contents($this->tempEnvPath, $content);

        // Create users encrypted under oldKey
        $user1 = User::factory()->create([
            'phone' => '081234567890',
            'address' => 'Jl. Kebon Sirih No. 10 Jakarta Pusat',
            'nik' => '3171012345678901',
        ]);
        $user2 = User::factory()->create([
            'phone' => '089876543210',
            'address' => 'Jl. Braga No. 50 Bandung',
            'nik' => '3273019876543210',
        ]);

        $envManager = new EnvManager($this->tempEnvPath);
        $this->app->bind(RotateAppKeyCommand::class, function () use ($envManager) {
            return new RotateAppKeyCommand($envManager);
        });

        // Run rotation
        $this->artisan('pdp:rotate-app-key', ['--force' => true])
            ->expectsOutputToContain('Kunci lama berhasil di-backup ke APP_PREVIOUS_KEYS.')
            ->expectsOutputToContain('Seluruh record berhasil dire-enkripsi ke APP_KEY baru')
            ->assertSuccessful();

        $newKey = $envManager->get('APP_KEY');
        $previousKeys = $envManager->get('APP_PREVIOUS_KEYS');

        $this->assertNotEquals($oldKey, $newKey);
        $this->assertEquals($oldKey, $previousKeys);

        // Verify users can be read seamlessly
        $user1->refresh();
        $user2->refresh();
        $this->assertEquals('081234567890', $user1->phone);
        $this->assertEquals('Jl. Kebon Sirih No. 10 Jakarta Pusat', $user1->address);
        $this->assertEquals('3171012345678901', $user1->nik);
        $this->assertEquals('089876543210', $user2->phone);
        $this->assertEquals('3273019876543210', $user2->nik);

        // Proof of Re-encryption: Direct raw decryption using ONLY the newKey (without previous_keys) MUST SUCCEED!
        $rawUser1 = DB::table('users')->where('id', $user1->id)->first();
        $rawKey = base64_decode(substr($newKey, 7));
        $isolatedNewEncrypter = new Encrypter($rawKey, 'AES-256-CBC');

        $decryptedPhone = $isolatedNewEncrypter->decryptString($rawUser1->phone);
        $this->assertEquals('081234567890', $decryptedPhone);
    }

    public function test_scenario_b_with_clean_previous_flag_clears_previous_keys(): void
    {
        $oldKey = $this->originalAppKey;

        $content = <<<ENV
APP_NAME="Neura Cakrawira Solusi"
APP_KEY={$oldKey}
APP_PREVIOUS_KEYS=
ENV;
        file_put_contents($this->tempEnvPath, $content);

        User::factory()->create(['phone' => '08111222333']);

        $envManager = new EnvManager($this->tempEnvPath);
        $this->app->bind(RotateAppKeyCommand::class, function () use ($envManager) {
            return new RotateAppKeyCommand($envManager);
        });

        $this->artisan('pdp:rotate-app-key', ['--force' => true, '--clean-previous' => true])
            ->expectsOutputToContain('APP_PREVIOUS_KEYS berhasil dikosongkan.')
            ->assertSuccessful();

        $this->assertEquals('', $envManager->get('APP_PREVIOUS_KEYS'));
    }

    public function test_failed_decryption_preserves_previous_keys_and_returns_failure(): void
    {
        $oldKey = $this->originalAppKey;

        $content = <<<ENV
APP_NAME="Neura Cakrawira Solusi"
APP_KEY={$oldKey}
APP_PREVIOUS_KEYS=
ENV;
        file_put_contents($this->tempEnvPath, $content);

        $user = User::factory()->create(['phone' => '08111222333']);

        // Tamper raw database field with corrupted ciphertext that cannot be decrypted
        DB::table('users')->where('id', $user->id)->update(['phone' => 'corrupted_payload_garbage']);

        $envManager = new EnvManager($this->tempEnvPath);
        $this->app->bind(RotateAppKeyCommand::class, function () use ($envManager) {
            return new RotateAppKeyCommand($envManager);
        });

        $this->artisan('pdp:rotate-app-key', ['--force' => true, '--clean-previous' => true])
            ->expectsOutputToContain('PERINGATAN KRITIKAL: Ditemukan kegagalan dekripsi')
            ->expectsOutputToContain('APP_PREVIOUS_KEYS DIPERTAHANKAN')
            ->assertFailed();

        // APP_PREVIOUS_KEYS must NOT be empty even if --clean-previous was requested!
        $this->assertNotEmpty($envManager->get('APP_PREVIOUS_KEYS'));
        $this->assertEquals($oldKey, $envManager->get('APP_PREVIOUS_KEYS'));
    }
}
