<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    protected $table = 'cursos';

    protected $fillable = [
        'formador_id',
        'slug',
        'title',
        'category',
        'instructor',
        'hours',
        'price',
        'description',
        'cover_path',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'active' => 'boolean',
            'hours' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('position');
    }

    public function formador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'formador_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category', 'nome');
    }

    public function coverUrl(): ?string
    {
        return $this->cover_path ? Storage::disk('public')->url($this->cover_path) : null;
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    public function scopeOwnedBy(Builder $query, User|int $formador): void
    {
        $query->where('formador_id', $formador instanceof User ? $formador->id : $formador);
    }
}
