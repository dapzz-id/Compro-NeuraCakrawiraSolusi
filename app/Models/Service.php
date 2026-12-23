<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Service extends Model
{
    use HasUuids;
    protected $fillable = ['name', 'description', 'logo_path', 'features', 'total_sales', 'is_popular', 'required_documents'];
    protected $casts = [
        'features' => 'json',
        'required_documents' => 'array',
    ];

    public function plans()
    {
        return $this->hasMany(ServicePlan::class);
    }
}
