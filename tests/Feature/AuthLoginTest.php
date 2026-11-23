<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a guardian can log in with username and password and access dashboard', function () {
    $user = User::create([
        'nombre_completo' => 'María García',
        'username' => 'profesor1',
        'password' => 'password123',
        'rol' => 'profesor',
        'activo' => true,
    ]);

    $response = $this->post('/login', [
        'username' => 'profesor1',
        'password' => 'password123',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($user);
    expect(auth()->id())->toBe($user->id);

    $this->get('/dashboard')
        ->assertOk()
        ->assertSee('Centro de Guardianes');
});
