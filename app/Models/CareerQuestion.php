<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerQuestion extends Model
{
    protected $fillable = ['career_id', 'question', 'is_required', 'sort_order'];

    public function career()
    {
        return $this->belongsTo(Career::class);
    }
}
