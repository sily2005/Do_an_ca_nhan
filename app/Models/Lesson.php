<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'lesson_number', 'title', 'description', 'vocab_youtube_url', 'grammar_youtube_url',
    ];

    public function vocabularies()
    {
        return $this->hasMany(Vocabulary::class);
    }

    public function grammars()
    {
        return $this->hasMany(Grammar::class);
    }

    /**
     * Convert a standard YouTube URL into an embeddable URL.
     */
    public static function youtubeEmbedUrl(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $matches)) {
            return 'https://www.youtube.com/embed/'.$matches[1];
        }

        return null;
    }
}
