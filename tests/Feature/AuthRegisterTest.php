<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('tutor registration page can be rendered', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSee('Registro de Tutor');
});

test('a tutor can register and is assigned profesor role', function () {
    $response = $this->post('/register', [
        'nombre_completo' => 'Ana Torres',
        'username' => 'ana_tutor',
        'password' => 'secret1234',
        'password_confirmation' => 'secret1234',
        'rol' => 'admin',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();

    $user = User::where('username', 'ana_tutor')->first();
    expect($user)->not->toBeNull()
        ->and($user->rol)->toBe('profesor')
        ->and($user->activo)->toBeTrue();
});

test('tutor registration validates duplicate username and password confirmation', function () {
    User::create([
        'nombre_completo' => 'Existente',
        'username' => 'tutor_existente',
        'password' => 'password123',
        'rol' => 'profesor',
        'activo' => true,
    ]);

    $this->post('/register', [
        'nombre_completo' => 'Otro Tutor',
        'username' => 'tutor_existente',
        'password' => 'secret1234',
        'password_confirmation' => 'diferente123',
    ])->assertSessionHasErrors(['username', 'password']);

    $this->assertGuest();
});
