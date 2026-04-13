<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalityQuiz extends Model
{
    protected $fillable = ['user_id', 'result_type', 'result_description', 'score'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}