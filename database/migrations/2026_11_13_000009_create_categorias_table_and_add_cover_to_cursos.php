<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 80)->unique();
            $table->timestamps();
        });

        Schema::table('cursos', function (Blueprint $table) {
            $table->string('cover_path')->nullable()->after('description');
        });

        // Preserva as categorias que já estão a ser usadas pelos cursos.
        $agora = now();

        DB::table('cursos')
            ->select('category')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category')
            ->each(fn (string $nome) => DB::table('categorias')->insertOrIgnore([
                'nome' => $nome,
                'created_at' => $agora,
                'updated_at' => $agora,
            ]));
    }

    public function down(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->dropColumn('cover_path');
        });

        Schema::dropIfExists('categorias');
    }
};
