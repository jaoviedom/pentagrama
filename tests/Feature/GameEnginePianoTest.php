<?php

use App\Livewire\Game\GameEngine;
use App\Models\Player;
use App\Models\User;
use App\Services\GameService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createActivePlayer(): Player
{
    $user = User::create([
        'nombre_completo' => 'Tutor Test',
        'username' => 'tutor_test',
        'password' => 'password123',
        'rol' => 'profesor',
        'activo' => true,
    ]);

    $player = Player::create([
        'user_id' => $user->id,
        'nickname' => 'MozartJr',
        'avatar' => '🎵',
        'color' => 'purple',
        'pin' => '1234',
    ]);

    session(['active_player_id' => $player->id]);

    return $player;
}

test('levels 41 and above render 5-octave piano with middle C marker and visible notes', function () {
    createActivePlayer();

    $service = new GameService();
    $notes = $service->generateLevelNotes('sol', 41);
    expect($notes[0]['hidden'])->toBeFalse();

    $component = Livewire::test(GameEngine::class, ['world' => 'sol', 'level' => 41])
        ->call('startGame')
        ->assertSee('Toca la nota en el piano (5 octavas)')
        ->assertSee('Do central (C4)')
        ->assertSeeHtml('aria-label="F1"')
        ->assertSeeHtml('aria-label="C4"')
        ->assertSeeHtml('aria-label="E6"')
        ->assertDontSee('Debes ubicar la nota:');

    $expectedPitch = $component->get('notes')[0]['pitch'];
    $component->call('submitNote', $expectedPitch)
        ->assertSet('currentIndex', 1)
        ->assertSet('lives', 3);
});

test('level 41 validates exact octave and gives octave hint without losing life', function () {
    createActivePlayer();

    $component = Livewire::test(GameEngine::class, ['world' => 'sol', 'level' => 41])
        ->call('startGame');

    $notes = $component->get('notes');
    $notes[0]['pitch'] = 'C4';
    $component->set('notes', $notes);

    // Same note name, wrong octave -> hint, no life lost
    $component->call('submitNote', 'C5')
        ->assertSet('currentIndex', 0)
        ->assertSet('lives', 3);
    expect($component->get('hint'))->not->toBeNull();

    // Black key -> loses a life, no false octave hint
    $component->call('submitNote', 'C#4')
        ->assertSet('currentIndex', 0)
        ->assertSet('lives', 2)
        ->assertSet('hint', null);
});

test('levels 31 to 40 keep hidden notes and interactive staff', function () {
    createActivePlayer();

    $service = new GameService();
    $notes = $service->generateLevelNotes('sol', 35);
    expect($notes[0]['hidden'])->toBeTrue();

    Livewire::test(GameEngine::class, ['world' => 'sol', 'level' => 35])
        ->call('startGame')
        ->assertSee('Debes ubicar la nota:')
        ->assertDontSee('Toca la nota en el piano (5 octavas)');
});

test('bass clef levels with ledger lines allow at most 2 above and 3 below', function () {
    $service = new GameService();
    $renderer = new \App\Livewire\Game\StaffRenderer();
    $renderer->clef = 'fa';

    for ($level = 1; $level <= 60; $level++) {
        // Sample multiple times to cover the random pool
        for ($sample = 0; $sample < 20; $sample++) {
            $notes = $service->generateLevelNotes('fa', $level);
            foreach ($notes as $note) {
                $pos = $renderer->getNotePosition($note['pitch']);
                // pos >= -7 (G1 = 3 ledger lines below), pos <= 13 (F4 = 2 ledger lines above)
                expect($pos)->toBeGreaterThanOrEqual(-7)
                    ->and($pos)->toBeLessThanOrEqual(13);
            }
        }
    }

    expect($renderer->getNotePosition('G1'))->toBe(-7)
        ->and($renderer->getNotePosition('A1'))->toBe(-6)
        ->and($renderer->getNotePosition('F4'))->toBe(13);
});
