<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Certificate extends Model
{
    protected $table = 'certificados';

    protected $fillable = ['code', 'user_id', 'course_id', 'student_name', 'issued_at'];

    protected function casts(): array
    {
        return ['issued_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public static function generateCode(): string
    {
        $prefix = config('brand.certificate_prefix', 'EN');

        do {
            $code = $prefix.'-'.Str::upper(Str::random(6));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public static function forEnrollment(Enrollment $enrollment): self
    {
        return static::firstOrCreate(
            [
                'user_id' => $enrollment->user_id,
                'course_id' => $enrollment->course_id,
            ],
            [
                'code' => static::generateCode(),
                'student_name' => $enrollment->user->name,
                'issued_at' => now(),
            ]
        );
    }
}
