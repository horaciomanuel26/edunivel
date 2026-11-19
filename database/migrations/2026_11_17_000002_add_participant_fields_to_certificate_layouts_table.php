<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Acrescenta os elementos pedidos para o certificado: descrição da
     * formação, carga horária condicional e assinatura do participante.
     */
    public function up(): void
    {
        Schema::table('configuracoes_certificado', function (Blueprint $table) {
            $table->boolean('show_description')->default(config('certificate.defaults.show_description'));
            $table->boolean('show_hours')->default(config('certificate.defaults.show_hours'));
            $table->boolean('show_student_signature')->default(config('certificate.defaults.show_student_signature'));
            $table->string('student_signature_label', 80)
                ->default(config('certificate.defaults.student_signature_label'));
        });
    }

    public function down(): void
    {
        Schema::table('configuracoes_certificado', function (Blueprint $table) {
            $table->dropColumn([
                'show_description',
                'show_hours',
                'show_student_signature',
                'student_signature_label',
            ]);
        });
    }
};
