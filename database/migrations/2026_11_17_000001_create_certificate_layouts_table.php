<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Configuração do layout dos certificados, editável no painel admin.
     * A tabela guarda uma única linha com os valores atuais.
     */
    public function up(): void
    {
        Schema::create('configuracoes_certificado', function (Blueprint $table) {
            $table->id();
            $table->string('orientation', 10)->default(config('certificate.defaults.orientation'));
            $table->string('frame_style', 10)->default(config('certificate.defaults.frame_style'));
            $table->string('title', 80)->default(config('certificate.defaults.title'));
            $table->string('eyebrow', 80)->default(config('certificate.defaults.eyebrow'));
            $table->string('lead', 120)->default(config('certificate.defaults.lead'));
            $table->text('body')->nullable();
            $table->string('primary_color', 7)->default(config('certificate.defaults.primary_color'));
            $table->string('accent_color', 7)->default(config('certificate.defaults.accent_color'));
            $table->boolean('show_logo')->default(config('certificate.defaults.show_logo'));
            $table->string('logo', 120)->default(config('certificate.defaults.logo'));
            $table->boolean('show_qr')->default(config('certificate.defaults.show_qr'));
            $table->boolean('show_code')->default(config('certificate.defaults.show_code'));
            $table->boolean('show_signatures')->default(config('certificate.defaults.show_signatures'));
            $table->string('signature_left', 80)->default(config('certificate.defaults.signature_left'));
            $table->string('signature_right', 80)->default(config('certificate.defaults.signature_right'));
            $table->text('footer')->nullable();
            $table->unsignedSmallInteger('title_size')->default(config('certificate.defaults.title_size'));
            $table->unsignedSmallInteger('name_size')->default(config('certificate.defaults.name_size'));
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracoes_certificado');
    }
};
