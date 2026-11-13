<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $table = 'matriculas';

    protected $fillable = ['user_id', 'course_id', 'price_paid', 'enrolled_at'];

    protected function casts(): array
    {
        return [
            'price_paid' => 'decimal:2',
            'enrolled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Percentagem de aulas concluídas (0 a 100).
     */
    public function progressPercent(): int
    {
        $total = $this->course->lessons()->count();

        if ($total === 0) {
            return 0;
        }

        $done = LessonProgress::query()
            ->where('user_id', $this->user_id)
            ->whereIn('lesson_id', $this->course->lessons()->pluck('id'))
            ->count();

        return (int) round($done / $total * 100);
    }

    public function isCompleted(): bool
    {
        return $this->progressPercent() === 100;
    }
}
