<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaaSClient extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'saas_clients';

    protected $fillable = [
        'name',
        'service_slug',
        'api_key_hash',
        'ip_whitelist',
        'is_active',
        'last_used_at',
    ];

    protected function casts(): array
    {
        return [
            'ip_whitelist' => 'array',
            'is_active' => 'boolean',
            'last_used_at' => 'datetime',
        ];
    }

    public static function hashKey(string $plainKey): string
    {
        return hash('sha256', trim($plainKey));
    }

    public function isIpWhitelisted(?string $ip): bool
    {
        if (empty($this->ip_whitelist) || !is_array($this->ip_whitelist)) {
            return true;
        }

        if (!$ip) {
            return false;
        }

        return in_array($ip, $this->ip_whitelist, true);
    }
}
