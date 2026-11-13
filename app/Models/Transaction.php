<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $table = 'movimentos';

    protected $fillable = [
        'user_id',
        'course_id',
        'type',
        'amount',
        'description',
        'method',
        'status',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'concluido';
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'concluido');
    }
}
