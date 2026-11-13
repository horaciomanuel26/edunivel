<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('cursos')->nullOnDelete();
            $table->string('type'); // carga | compra
            $table->decimal('amount', 12, 2);
            $table->string('description');
            $table->string('method')->nullable();
            $table->string('status')->default('concluido'); // concluido | pendente | falhado
            $table->timestamps();

            $table->index(['type', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimentos');
    }
};
