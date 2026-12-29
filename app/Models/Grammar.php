<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grammar extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'lesson_id', 'pattern', 'connection', 'meaning', 'usage_notes', 'examples',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
