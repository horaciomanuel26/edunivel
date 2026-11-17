<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'province',
        'role',
        'formador_code',
        'status',
        'balance',
        'password',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'balance' => 'decimal:2',
        ];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function instructorApplications(): HasMany
    {
        return $this->hasMany(InstructorApplication::class);
    }

    public function latestInstructorApplication(): HasOne
    {
        return $this->hasOne(InstructorApplication::class)->latestOfMany();
    }

    public function formadorCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'formador_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isFormador(): bool
    {
        return $this->role === 'formador';
    }

    public function canManageCourses(): bool
    {
        return $this->isAdmin() || $this->isFormador();
    }

    public static function generateFormadorCode(): string
    {
        $ultimo = static::query()
            ->whereNotNull('formador_code')
            ->pluck('formador_code')
            ->map(fn (string $codigo) => (int) substr($codigo, 5))
            ->max() ?? 0;

        $numero = $ultimo + 1;

        do {
            $codigo = 'FORM-'.str_pad((string) $numero, 4, '0', STR_PAD_LEFT);
            $numero++;
        } while (static::query()->where('formador_code', $codigo)->exists());

        return $codigo;
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspenso';
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];

        return mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1).mb_substr($parts[count($parts) - 1] ?? '', 0, 1));
    }

    public function scopeStudents($query)
    {
        return $query->where('role', 'aluno');
    }
}
