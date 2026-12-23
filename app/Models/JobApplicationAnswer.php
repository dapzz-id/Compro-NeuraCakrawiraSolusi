<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplicationAnswer extends Model
{
    protected $fillable = ['job_application_id', 'career_question_id', 'answer'];

    public function application()
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }

    public function question()
    {
        return $this->belongsTo(CareerQuestion::class, 'career_question_id');
    }
}
