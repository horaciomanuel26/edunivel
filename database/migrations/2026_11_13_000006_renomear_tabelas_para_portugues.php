<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Renomeia as tabelas de negócio para português, preservando os dados.
     * As migrações originais já criam os nomes novos, por isso esta migração
     * só atua em bases de dados criadas antes da renomeação.
     */
    private array $tabelas = [
        'courses' => 'cursos',
        'lessons' => 'aulas',
        'enrollments' => 'matriculas',
        'lesson_progress' => 'progresso_aulas',
        'transactions' => 'movimentos',
        'certificates' => 'certificados',
    ];

    public function up(): void
    {
        foreach ($this->tabelas as $antiga => $nova) {
            if (Schema::hasTable($antiga) && ! Schema::hasTable($nova)) {
                Schema::rename($antiga, $nova);
            }
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->tabelas, true) as $antiga => $nova) {
            if (Schema::hasTable($nova) && ! Schema::hasTable($antiga)) {
                Schema::rename($nova, $antiga);
            }
        }
    }
};
