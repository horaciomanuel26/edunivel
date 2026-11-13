<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Lesson extends Model
{
    protected $table = 'aulas';

    protected $fillable = ['course_id', 'position', 'title', 'youtube_url'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Extrai o ID de 11 caracteres de qualquer formato de link do YouTube.
     */
    public function youtubeId(): ?string
    {
        $url = trim((string) $this->youtube_url);

        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([\w-]{11})~', $url, $m)) {
            return $m[1];
        }

        return preg_match('/^[\w-]{11}$/', $url) ? $url : null;
    }

    public function embedUrl(): ?string
    {
        $id = $this->youtubeId();

        return $id ? 'https://www.youtube-nocookie.com/embed/'.$id.'?rel=0' : null;
    }

    public function watchUrl(): ?string
    {
        $id = $this->youtubeId();

        return $id ? 'https://www.youtube.com/watch?v='.$id : null;
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public static function slug(string $title): string
    {
        return Str::slug($title);
    }
}
