<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamQuestion extends Model
{
    protected $fillable = [
        'exam_id', 'mondai_type', 'question_text', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_answer', 'explanation',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
