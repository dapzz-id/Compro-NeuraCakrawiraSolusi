<?php

namespace Database\Seeders;

use App\Models\SaaSClient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SaaSClientSeeder extends Seeder
{
    public function run(): void
    {
        $existing = SaaSClient::where('service_slug', 'satu-sekolah')->first();

        if ($existing) {
            if ($this->command) {
                $this->command->warn('SaaS Client "Satu Sekolah" already registered. Hash: ' . $existing->api_key_hash);
            }
            return;
        }

        $plainKey = 'nsk_live_satusekolah_' . Str::random(32);
        $keyHash = SaaSClient::hashKey($plainKey);

        $client = SaaSClient::create([
            'name'         => 'Satu Sekolah',
            'service_slug' => 'satu-sekolah',
            'api_key_hash' => $keyHash,
            'ip_whitelist' => null, // Whitelist disabled by default (permits configured external server IP)
            'is_active'    => true,
        ]);

        if ($this->command) {
            $this->command->info('================================================================');
            $this->command->info(' [SaaS Multi-Tenant Client Provisioned]: Satu Sekolah');
            $this->command->info(' Client ID    : ' . $client->id);
            $this->command->info(' Service Slug : satu-sekolah');
            $this->command->info(' Plain API Key: ' . $plainKey);
            $this->command->info(' API Key Hash : ' . $keyHash);
            $this->command->comment(' PERHATIAN: Simpan Plain API Key ini untuk konfigurasi aplikasi Satu Sekolah!');
            $this->command->info('================================================================');
        }
    }
}
