<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'career_id',
        'user_id',
        'full_name',
        'npwp',
        'blood_type',
        'address',
        'phone',
        'email',
        'cv_path',
        'cover_letter_path',
        'status',
    ];

    public function career()
    {
        return $this->belongsTo(Career::class);
    }

    public function answers()
    {
        return $this->hasMany(JobApplicationAnswer::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}