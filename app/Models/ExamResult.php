<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    protected $fillable = [
        'user_id', 'exam_id', 'score', 'correct_count', 'total_questions', 'is_passed', 'answers',
    ];

    protected function casts(): array
    {
        return [
            'is_passed' => 'boolean',
            'answers' => 'array',
        ];
    }

    public function resolvedCorrectCount(): int
    {
        if ($this->correct_count !== null) {
            return (int) $this->correct_count;
        }

        if ($this->total_questions > 0) {
            return (int) round(($this->score / 100) * $this->total_questions);
        }

        return 0;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
