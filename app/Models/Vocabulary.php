<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vocabulary extends Model
{
    protected $fillable = [
        'lesson_id', 'word', 'reading', 'sino_vietnamese', 'meaning', 'example'
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}