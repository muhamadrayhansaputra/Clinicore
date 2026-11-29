<?php

namespace Tests\Feature\Filament\Resources;

use App\Filament\Resources\UserResource\Pages\ViewUser;
use App\Models\GameAttempt;
use App\Models\GameLevel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class UserResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_detail_summarizes_scores_and_attempts_per_mode_and_level(): void
    {
        $player = User::factory()->create();
        $quizLevelOne = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $memoryLevelTwo = GameLevel::query()->where('mode', 'memory')->where('level_number', 2)->firstOrFail();
        GameAttempt::factory()->for($player)->for($quizLevelOne)->create([
            'started_at' => '2026-11-28 09:00:00',
            'points' => 20,
        ]);
        GameAttempt::factory()->for($player)->for($quizLevelOne)->create([
            'started_at' => '2026-11-28 09:10:00',
            'points' => 35,
        ]);
        GameAttempt::factory()->for($player)->for($quizLevelOne)->create([
            'started_at' => '2026-11-28 09:20:00',
            'completed_at' => null,
            'points' => 999,
        ]);
        GameAttempt::factory()->for($player)->for($memoryLevelTwo)->create([
            'started_at' => '2026-11-28 09:05:00',
            'points' => 15,
        ]);

        Livewire::test(ViewUser::class, ['record' => $player->getRouteKey()])
            ->assertSuccessful()
            ->assertSeeText('Skor terbaik')
            ->assertSeeText('Jumlah percobaan')
            ->assertSeeText('Skor percobaan pertama')
            ->assertSeeText('Kuis')
            ->assertSeeText('Level 1')
            ->assertSeeText('35 PTS')
            ->assertSeeText('3')
            ->assertSeeText('20 PTS')
            ->assertSeeText('Memory Card')
            ->assertSeeText('Level 2')
            ->assertSeeText('15 PTS');
    }

    public function test_player_detail_shows_an_empty_state_when_the_player_has_no_attempts(): void
    {
        $player = User::factory()->create();

        Livewire::test(ViewUser::class, ['record' => $player->getRouteKey()])
            ->assertSuccessful()
            ->assertSeeText('Belum ada percobaan permainan.');
    }
}
