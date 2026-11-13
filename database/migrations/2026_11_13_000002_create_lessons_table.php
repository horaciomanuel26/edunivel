<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aulas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('cursos')->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(1);
            $table->string('title');
            $table->string('youtube_url')->nullable();
            $table->timestamps();

            $table->index(['course_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aulas');
    }
};
