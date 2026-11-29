<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\PlayerModeProgress;
use App\Models\GameAttempt;
use App\Models\GameLevel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PlayerModeProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_shows_the_highest_completed_level_for_each_player_and_mode(): void
    {
        $playerOne = User::factory()->create(['username' => 'player_one']);
        $playerTwo = User::factory()->create(['username' => 'player_two']);
        $quizLevelThree = GameLevel::query()->where('mode', 'kuis')->where('level_number', 3)->firstOrFail();
        $quizLevelSix = GameLevel::query()->where('mode', 'kuis')->where('level_number', 6)->firstOrFail();
        $memoryLevelTwo = GameLevel::query()->where('mode', 'memory')->where('level_number', 2)->firstOrFail();

        GameAttempt::factory()
            ->for($playerOne)
            ->for($quizLevelThree)
            ->create();
        GameAttempt::factory()
            ->for($playerOne)
            ->for($quizLevelSix)
            ->create();
        GameAttempt::factory()
            ->for($playerTwo)
            ->for($quizLevelThree)
            ->create();
        GameAttempt::factory()
            ->for($playerTwo)
            ->for($quizLevelSix)
            ->create(['completed_at' => null]);
        GameAttempt::factory()
            ->for($playerOne)
            ->for($memoryLevelTwo)
            ->create();

        $component = Livewire::test(PlayerModeProgress::class)
            ->assertSuccessful()
            ->assertCountTableRecords(3);
        $progressRows = $component->instance()->getTableRecords()->getCollection();
        $playerOneQuizProgress = $progressRows->first(
            fn (GameAttempt $record): bool => $record->player_username === 'player_one' && $record->mode === 'kuis',
        );
        $playerTwoQuizProgress = $progressRows->first(
            fn (GameAttempt $record): bool => $record->player_username === 'player_two' && $record->mode === 'kuis',
        );
        $playerOneMemoryProgress = $progressRows->first(
            fn (GameAttempt $record): bool => $record->player_username === 'player_one' && $record->mode === 'memory',
        );

        $this->assertNotNull($playerOneQuizProgress);
        $this->assertNotNull($playerTwoQuizProgress);
        $this->assertNotNull($playerOneMemoryProgress);

        $component
            ->assertTableColumnStateSet('highest_level', 6, $playerOneQuizProgress)
            ->assertTableColumnStateSet('completed_attempts', 2, $playerOneQuizProgress)
            ->assertTableColumnStateSet('highest_level', 3, $playerTwoQuizProgress)
            ->assertTableColumnStateSet('completed_attempts', 1, $playerTwoQuizProgress)
            ->assertTableColumnStateSet('mode', 'memory', $playerOneMemoryProgress);
    }
}
