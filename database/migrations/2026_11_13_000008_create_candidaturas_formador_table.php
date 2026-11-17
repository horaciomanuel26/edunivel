<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidaturas_formador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('nome_completo');
            $table->string('bi', 30);
            $table->date('data_nascimento');
            $table->string('genero', 20);
            $table->string('provincia', 80);
            $table->string('municipio', 120);
            $table->string('telefone', 30);
            $table->string('email')->nullable();

            $table->string('area_atuacao', 120);
            $table->text('apresentacao');

            $table->string('certificado_path');
            $table->string('certificado_entidade', 120)->nullable();
            $table->unsignedSmallInteger('certificado_ano')->nullable();

            $table->string('estado', 20)->default('pendente');
            $table->text('motivo_rejeicao')->nullable();
            $table->timestamp('analisado_em')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'estado']);
            $table->index(['estado', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidaturas_formador');
    }
};
