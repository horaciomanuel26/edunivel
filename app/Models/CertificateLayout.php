<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Configuração do layout dos certificados.
 *
 * A tabela guarda uma única linha: os valores iniciais vêm de
 * config/certificate.php e passam a ser editados no painel admin.
 */
class CertificateLayout extends Model
{
    protected $table = 'configuracoes_certificado';

    protected $fillable = [
        'orientation',
        'frame_style',
        'title',
        'eyebrow',
        'lead',
        'body',
        'show_description',
        'show_hours',
        'primary_color',
        'accent_color',
        'show_logo',
        'logo',
        'show_qr',
        'show_code',
        'show_signatures',
        'show_student_signature',
        'signature_left',
        'signature_right',
        'student_signature_label',
        'footer',
        'title_size',
        'name_size',
    ];

    protected function casts(): array
    {
        return [
            'show_logo' => 'boolean',
            'show_qr' => 'boolean',
            'show_code' => 'boolean',
            'show_signatures' => 'boolean',
            'show_student_signature' => 'boolean',
            'show_description' => 'boolean',
            'show_hours' => 'boolean',
            'title_size' => 'integer',
            'name_size' => 'integer',
        ];
    }

    /**
     * Devolve a configuração atual, criando-a com os valores padrão
     * caso ainda não exista (base de dados nova).
     */
    public static function current(): self
    {
        $padrao = static::defaults();
        $layout = static::query()->firstOrCreate([], $padrao);

        foreach (['body', 'footer'] as $campo) {
            if ($layout->{$campo} === null) {
                $layout->{$campo} = $padrao[$campo];
            }
        }

        return $layout;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return config('certificate.defaults');
    }
}
