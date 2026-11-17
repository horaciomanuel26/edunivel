<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait ManagesCourseCover
{
    /**
     * @return array<string, array<int, string>>
     */
    protected function regrasCapa(): array
    {
        return [
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_cover' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Guarda ou remove a capa e devolve os dados prontos para gravar.
     *
     * @param  array<string, mixed>  $dados
     * @return array<string, mixed>
     */
    protected function aplicarCapa(Request $request, array $dados, ?Course $curso = null): array
    {
        unset($dados['cover'], $dados['remove_cover']);

        if ($request->hasFile('cover')) {
            if ($curso?->cover_path) {
                Storage::disk('public')->delete($curso->cover_path);
            }

            $dados['cover_path'] = $request->file('cover')->store('cursos/capas', 'public');
        } elseif ($request->boolean('remove_cover') && $curso?->cover_path) {
            Storage::disk('public')->delete($curso->cover_path);
            $dados['cover_path'] = null;
        }

        return $dados;
    }
}
