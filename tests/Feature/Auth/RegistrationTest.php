<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_students_can_register_with_a_phone_number(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'phone' => '923111222',
            'province' => 'Luanda',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('meus', absolute: false));

        $this->assertDatabaseHas('users', [
            'phone' => '923111222',
            'role' => 'aluno',
            'status' => 'ativo',
        ]);
    }

    public function test_phone_number_must_be_unique(): void
    {
        \App\Models\User::factory()->create(['phone' => '923111222']);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Outra Pessoa',
            'phone' => '923111222',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('phone');
        $this->assertGuest();
    }
}
