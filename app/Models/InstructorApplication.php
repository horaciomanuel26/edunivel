<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class InstructorApplication extends Model
{
    public const ESTADO_PENDENTE = 'pendente';

    public const ESTADO_APROVADO = 'aprovado';

    public const ESTADO_REJEITADO = 'rejeitado';

    public const ESTADOS = [
        self::ESTADO_PENDENTE,
        self::ESTADO_APROVADO,
        self::ESTADO_REJEITADO,
    ];

    protected $table = 'candidaturas_formador';

    protected $fillable = [
        'user_id',
        'nome_completo',
        'bi',
        'data_nascimento',
        'genero',
        'provincia',
        'municipio',
        'telefone',
        'email',
        'area_atuacao',
        'apresentacao',
        'certificado_path',
        'certificado_entidade',
        'certificado_ano',
        'estado',
        'motivo_rejeicao',
        'analisado_em',
    ];

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'certificado_ano' => 'integer',
            'analisado_em' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPendente(): bool
    {
        return $this->estado === self::ESTADO_PENDENTE;
    }

    public function isAprovada(): bool
    {
        return $this->estado === self::ESTADO_APROVADO;
    }

    public function isRejeitada(): bool
    {
        return $this->estado === self::ESTADO_REJEITADO;
    }

    public function certificadoIsImage(): bool
    {
        return Str::endsWith(Str::lower($this->certificado_path), ['.jpg', '.jpeg', '.png']);
    }

    public function certificadoNome(): string
    {
        return 'certificado-'.$this->id.'.'.pathinfo($this->certificado_path, PATHINFO_EXTENSION);
    }

    public function scopePendentes(Builder $query): void
    {
        $query->where('estado', self::ESTADO_PENDENTE);
    }

    public function scopeAprovadas(Builder $query): void
    {
        $query->where('estado', self::ESTADO_APROVADO);
    }

    public function scopeRejeitadas(Builder $query): void
    {
        $query->where('estado', self::ESTADO_REJEITADO);
    }
}
