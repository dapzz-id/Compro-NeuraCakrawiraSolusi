<?php

namespace Tests\Unit;

use App\Services\Security\EnvManager;
use PHPUnit\Framework\TestCase;

class EnvManagerTest extends TestCase
{
    protected string $tempEnvPath;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tempEnvPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test_env_' . bin2hex(random_bytes(6));
    }

    protected function tearDown(): void
    {
        if (file_exists($this->tempEnvPath)) {
            @unlink($this->tempEnvPath);
        }
        parent::tearDown();
    }

    public function test_env_manager_reads_values_and_strips_quotes(): void
    {
        $content = <<<'ENV'
APP_NAME="Neura Cakrawira Solusi"
APP_ENV=local
# APP_KEY=commented_out
APP_KEY='base64:ORIGINAL_KEY_123='
APP_PREVIOUS_KEYS=
ENV;
        file_put_contents($this->tempEnvPath, $content);

        $manager = new EnvManager($this->tempEnvPath);

        $this->assertEquals('Neura Cakrawira Solusi', $manager->get('APP_NAME'));
        $this->assertEquals('local', $manager->get('APP_ENV'));
        $this->assertEquals('base64:ORIGINAL_KEY_123=', $manager->get('APP_KEY'));
        $this->assertEquals('', $manager->get('APP_PREVIOUS_KEYS'));
        $this->assertNull($manager->get('NON_EXISTENT'));
        $this->assertEquals('default_val', $manager->get('NON_EXISTENT', 'default_val'));
    }

    public function test_env_manager_preserves_comments_and_empty_lines_when_updating(): void
    {
        $content = <<<'ENV'
# Application Configuration
APP_NAME="Neura Cakrawira Solusi"
APP_ENV=local

# Security Keys
APP_KEY=base64:OLD_KEY=
APP_PREVIOUS_KEYS=

# Database
DB_CONNECTION=pgsql
ENV;
        file_put_contents($this->tempEnvPath, $content);

        $manager = new EnvManager($this->tempEnvPath);
        $manager->setMany([
            'APP_KEY' => 'base64:NEW_KEY_456=',
            'APP_PREVIOUS_KEYS' => 'base64:OLD_KEY=',
        ]);

        $updatedContent = file_get_contents($this->tempEnvPath);

        $this->assertStringContainsString('# Application Configuration', $updatedContent);
        $this->assertStringContainsString('# Security Keys', $updatedContent);
        $this->assertStringContainsString('# Database', $updatedContent);
        $this->assertStringContainsString('APP_KEY=base64:NEW_KEY_456=', $updatedContent);
        $this->assertStringContainsString('APP_PREVIOUS_KEYS=base64:OLD_KEY=', $updatedContent);
        $this->assertStringContainsString('DB_CONNECTION=pgsql', $updatedContent);
    }

    public function test_env_manager_appends_new_keys_atomically_if_not_present(): void
    {
        $content = "APP_NAME=MyApp\n";
        file_put_contents($this->tempEnvPath, $content);

        $manager = new EnvManager($this->tempEnvPath);
        $manager->set('APP_KEY', 'base64:GENERATED=');

        $this->assertEquals('base64:GENERATED=', $manager->get('APP_KEY'));
        $this->assertEquals('MyApp', $manager->get('APP_NAME'));
    }

    public function test_env_manager_formats_values_with_commas_or_spaces_safely(): void
    {
        $content = "APP_PREVIOUS_KEYS=\n";
        file_put_contents($this->tempEnvPath, $content);

        $manager = new EnvManager($this->tempEnvPath);
        $manager->set('APP_PREVIOUS_KEYS', 'base64:KEY1=,base64:KEY2=');

        $rawDisk = file_get_contents($this->tempEnvPath);
        $this->assertStringContainsString('APP_PREVIOUS_KEYS="base64:KEY1=,base64:KEY2="', $rawDisk);

        $this->assertEquals('base64:KEY1=,base64:KEY2=', $manager->get('APP_PREVIOUS_KEYS'));
    }
}
