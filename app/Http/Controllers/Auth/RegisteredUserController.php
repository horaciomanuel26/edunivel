<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'phone' => preg_replace('/\D+/', '', (string) $request->input('phone')),
        ]);

        $dados = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'min:9', 'max:15', 'unique:'.User::class],
            'province' => ['nullable', 'string', 'max:80'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)],
        ], [
            'phone.unique' => 'Já existe uma conta com esse telefone.',
            'phone.min' => 'Escreve um número de telefone válido (mínimo 9 dígitos).',
        ]);

        $utilizador = User::create([
            'name' => $dados['name'],
            'phone' => $dados['phone'],
            'province' => $dados['province'] ?? null,
            'email' => null,
            'role' => 'aluno',
            'status' => 'ativo',
            'balance' => 0,
            'password' => $dados['password'],
        ]);

        event(new Registered($utilizador));

        Auth::login($utilizador);

        return redirect()->route('meus');
    }
}
