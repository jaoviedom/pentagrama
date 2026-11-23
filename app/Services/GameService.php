<?php

namespace App\Services;

use App\Models\Player;
use App\Models\Progress;
use App\Models\Reward;

/**
 * Servicio Central del Juego: Gestiona la lógica de progresión, recompensas y niveles.
 */
class GameService
{
    /**
     * Mundos disponibles y su configuración pedagógica básica.
     */
    public const WORLDS = [
        'sol' => [
            'name' => 'Clave de Sol',
            'color' => 'purple',
            'levels' => 80
        ],
        'fa' => [
            'name' => 'Clave de Fa',
            'color' => 'blue',
            'levels' => 80
        ]
    ];

    /**
     * Obtiene el mapa completo de niveles para un jugador y mundo.
     * Calcula qué niveles están desbloqueados basándose en una progresión secuencial estricta.
     */
    public function getPlayerProgress(Player $player, string $worldCode): array
    {
        if (!isset(self::WORLDS[$worldCode])) {
            return [];
        }

        $levelsCount = self::WORLDS[$worldCode]['levels'];

        // Obtenemos todos los registros de progreso para este mundo (excluyendo retos especiales 99)
        $progressRecords = $player->progress()
            ->where('world', $worldCode)
            ->where('level', '<', 90)
            ->get()
            ->keyBy('level');

        $map = [];
        $unlockedUntil = 1;

        // Lógica de desbloqueo: solo desbloquea el siguiente nivel si el actual está completado
        for ($i = 1; $i <= $levelsCount; $i++) {
            $record = $progressRecords->get($i);
            if ($record && $record->is_completed) {
                $unlockedUntil = $i + 1;
            } else {
                // Si el nivel i no está completo, el primero bloqueado es i o i+1
                break;
            }
        }

        for ($i = 1; $i <= $levelsCount; $i++) {
            $record = $progressRecords->get($i);
            $map[] = [
                'level' => $i,
                'is_unlocked' => $i <= $unlockedUntil,
                'is_completed' => $record ? $record->is_completed : false,
                'stars' => $record ? $record->stars : 0,
            ];
        }

        return $map;
    }

    /**
     * Registra la finalización de un nivel, persistiendo estrellas y mejores puntuaciones.
     */
    public function completeLevel(Player $player, string $world, int $level, int $stars, int $score = 0): Progress
    {
        // Actualizamos o creamos el registro de progreso
        $existing = Progress::where(['player_id' => $player->id, 'world' => $world, 'level' => $level])->first();

        return Progress::updateOrCreate(
            ['player_id' => $player->id, 'world' => $world, 'level' => $level],
            [
                'stars' => max($stars, $existing?->stars ?? 0),
                'is_completed' => true,
                'best_score' => max($score, $existing?->best_score ?? 0),
            ]
        );
    }

    /**
     * Motor de Recompensas: Verifica si el jugador merece una medalla o un objeto sorpresa.
     * Retorna el código de la recompensa ganada o null.
     */
    public function checkRewards(Player $player, string $world, int $level): ?string
    {
        $newRewardCode = null;

        // 1. Hitos acumulativos (Retrospectivo): Asegura que si el niño ya pasó el nivel, reciba su medalla específica del mundo
        $milestoneLevels = [10, 20, 30, 40, 60, 70, 80];

        foreach ($milestoneLevels as $mLevel) {
            $code = "{$world}_level_{$mLevel}";

            // Si el jugador ha llegado o pasado este nivel en ESTE mundo específico
            $hasReached = Progress::where('player_id', $player->id)
                ->where('world', $world)
                ->where('level', '>=', $mLevel)
                ->where('level', '<', 90)
                ->exists();

            if ($hasReached) {
                $reward = Reward::where('code', $code)->first();
                if ($reward && !$player->rewards()->where('reward_id', $reward->id)->exists()) {
                    $player->rewards()->attach($reward->id, ['earned_at' => now()]);
                    if ($level == $mLevel)
                        $newRewardCode = $code;
                }
            }
        }

        // 2. Trofeo de Mundo Completado
        $worldMax = self::WORLDS[$world]['levels'];
        if ($level == $worldMax) {
            $code = "world_{$world}_complete";
            $reward = Reward::where('code', $code)->first();
            if ($reward && !$player->rewards()->where('reward_id', $reward->id)->exists()) {
                $player->rewards()->attach($reward->id, ['earned_at' => now()]);
                $newRewardCode = $code;
            }
        }

        if ($newRewardCode)
            return $newRewardCode;

        // 3. Sistema de Recompensas Fijas (Personajes e Instrumentos repartidos)
        $fixedRewards = [
            'sol' => [
                15 => 'inst_piano',
                25 => 'char_fox',
                35 => 'inst_guitar',
                55 => 'inst_violin',
            ],
            'fa' => [
                15 => 'inst_drum',
                25 => 'char_bear',
                35 => 'inst_trumpet',
                55 => 'char_lion',
            ]
        ];

        if (isset($fixedRewards[$world][$level])) {
            $code = $fixedRewards[$world][$level];
            $reward = Reward::where('code', $code)->first();
            if ($reward && !$player->rewards()->where('reward_id', $reward->id)->exists()) {
                $player->rewards()->attach($reward->id, ['earned_at' => now()]);
                return $code;
            }
        }

        return null;
    }

    /**
     * Sugiere el último nivel relevante jugado por el usuario para la función "Continuar".
     */
    public function getLastPlayedLevel(Player $player): ?Progress
    {
        return $player->progress()
            ->where('level', '<', 90) // Excluimos minijuegos de velocidad
            ->orderBy('updated_at', 'desc')
            ->first();
    }

    /**
     * Generador de ejercicios: Crea secuencias de notas basadas en la dificultad y mundo.
     * Implementa la progresión pedagógica real.
     */
    public function generateLevelNotes(string $world, int $level): array
    {
        // Banco de notas Clave de Sol (Registro central y agudo básico)
        $notesSol = ['C4', 'D4', 'E4', 'F4', 'G4', 'A4', 'B4', 'C5', 'D5', 'E5', 'F5', 'G5'];
        // Registro Sobreagudo (5ª línea a 8ª línea - Ledger lines above)
        $notesSolHigh = ['F5', 'G5', 'A5', 'B5', 'C6', 'D6', 'E6'];

        // Banco de notas Clave de Fa (Registro grave y medio básico)
        $notesFaAll = ['G2', 'A2', 'B2', 'C3', 'D3', 'E3', 'F3', 'G3', 'A3', 'B3', 'C4'];
        // Registro Sobreagudo Fa (5ª línea a 9ª línea - Ledger lines above)
        $notesFaHigh = ['A3', 'B3', 'C4', 'D4', 'E4', 'F4', 'G4', 'A4', 'B4'];

        if ($world === 'sol') {
            if ($level > 70) {
                // Niveles 71-80: Desafío Final - Rango completo para Piano
                $availableNotes = $notesSol;
            } elseif ($level > 60) {
                // Niveles 61-70: Iniciación al Piano - Enfoque en líneas adicionales inferiores (F3-E4)
                $availableNotes = ['F3', 'G3', 'A3', 'B3', 'C4', 'D4', 'E4'];
            } elseif ($level > 50) {
                // Niveles 51-60: Enfoque en líneas adicionales superiores
                $availableNotes = $notesSolHigh;
            } elseif ($level >= 10 && $level <= 20) {
                // Niveles 10-20: Concentración en la octava C4-C5
                $availableNotes = ['C4', 'D4', 'E4', 'F4', 'G4', 'A4', 'B4', 'C5'];
            } else {
                // Aumentamos el rango de notas disponibles gradualmente
                $availableNotes = array_slice($notesSol, 0, min(count($notesSol), 2 + $level));
            }
        } else {
            // Lógica pedagógica para Clave de Fa
            if ($level > 70) {
                // Niveles 71-80: Desafío Final - Rango completo para Piano
                $availableNotes = $notesFaAll;
            } elseif ($level > 60) {
                // Niveles 61-70: Iniciación al Piano - Enfoque en líneas adicionales inferiores (A1-G2)
                $availableNotes = ['A1', 'B1', 'C2', 'D2', 'E2', 'F2', 'G2'];
            } elseif ($level > 50) {
                // Niveles 51-60: Enfoque en líneas adicionales superiores
                $availableNotes = $notesFaHigh;
            } elseif ($level < 10) {
                // Fase 1: Registro Superior (Notas más fáciles de relacionar con Sol)
                $availableNotes = ['D3', 'E3', 'F3', 'G3', 'A3', 'B3', 'C4'];
            } elseif ($level <= 20) {
                // Niveles 10-20: Concentración en la octava central Fa (C3-C4)
                $availableNotes = ['C3', 'D3', 'E3', 'F3', 'G3', 'A3', 'B3', 'C4'];
            } else {
                // Fase 3: Registro Completo
                $availableNotes = $notesFaAll;
            }
        }

        // Longitud de la secuencia: 10 notas para todos los niveles para mayor práctica
        $sequenceLength = 10;

        $sequence = [];
        $lastNote = null;
        $secondToLastNote = null;

        for ($i = 0; $i < $sequenceLength; $i++) {
            // Filtrar notas para evitar que se repitan más de 2 veces seguidas
            $possibleNotes = $availableNotes;
            if ($lastNote !== null && $lastNote === $secondToLastNote) {
                $possibleNotes = array_values(array_filter($availableNotes, fn($n) => $n !== $lastNote));
            }

            // Si por alguna razón nos quedamos sin notas (no debería pasar), usamos las originales
            $source = !empty($possibleNotes) ? $possibleNotes : $availableNotes;
            $note = $source[array_rand($source)];

            $sequence[] = [
                'pitch' => $note,
                'highlighted' => false,
                'status' => 'pending',
                'hidden' => ($level > 30 && $level <= 40) // Niveles 31-40: el reto es ubicar la nota sin verla
            ];

            // Actualizar historial de notas
            $secondToLastNote = $lastNote;
            $lastNote = $note;
        }

        return $sequence;
    }
}
