<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('formador_code')->nullable()->unique()->after('role');
        });

        Schema::table('cursos', function (Blueprint $table) {
            $table->foreignId('formador_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('formador_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['formador_code']);
            $table->dropColumn('formador_code');
        });
    }
};
