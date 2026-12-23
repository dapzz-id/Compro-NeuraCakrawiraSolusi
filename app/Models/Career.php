<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Career extends Model
{
    use HasUuids;
    protected $fillable = ['title', 'type', 'location', 'description', 'requirements', 'is_active', 'salary_min', 'salary_max'];

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function questions()
    {
        return $this->hasMany(CareerQuestion::class)->orderBy('sort_order');
    }
}