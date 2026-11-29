<?php

namespace Tests\Feature\Filament\Resources\UserResource\RelationManagers;

use App\Filament\Resources\UserResource\Pages\ViewUser;
use App\Filament\Resources\UserResource\RelationManagers\GameAttemptsRelationManager;
use App\Models\GameAttempt;
use App\Models\GameLevel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class GameAttemptsRelationManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_history_can_be_filtered_by_mode_level_and_completion_status(): void
    {
        $player = User::factory()->create();
        $otherPlayer = User::factory()->create();
        $quizLevelOne = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $quizLevelTwo = GameLevel::query()->where('mode', 'kuis')->where('level_number', 2)->firstOrFail();
        $memoryLevelOne = GameLevel::query()->where('mode', 'memory')->where('level_number', 1)->firstOrFail();

        $completedQuiz = GameAttempt::factory()
            ->for($player)
            ->for($quizLevelOne)
            ->create([
                'questions_snapshot' => array_fill(0, 5, []),
                'correct_count' => 2,
            ]);
        $incompleteQuiz = GameAttempt::factory()
            ->for($player)
            ->for($quizLevelTwo)
            ->create(['completed_at' => null]);
        $completedMemory = GameAttempt::factory()->for($player)->for($memoryLevelOne)->create();
        $otherPlayerAttempt = GameAttempt::factory()->for($otherPlayer)->for($quizLevelOne)->create();

        $relationManager = Livewire::test(GameAttemptsRelationManager::class, [
            'ownerRecord' => $player,
            'pageClass' => ViewUser::class,
        ])
            ->assertSuccessful()
            ->assertTableFilterExists('mode')
            ->assertTableFilterExists('game_level_id')
            ->assertTableFilterExists('completion_status')
            ->assertCanSeeTableRecords([$completedQuiz, $incompleteQuiz, $completedMemory])
            ->assertCanNotSeeTableRecords([$otherPlayerAttempt])
            ->filterTable('mode', 'kuis')
            ->assertCanSeeTableRecords([$completedQuiz, $incompleteQuiz])
            ->assertCanNotSeeTableRecords([$completedMemory])
            ->resetTableFilters()
            ->filterTable('game_level_id', $memoryLevelOne->id)
            ->assertCanSeeTableRecords([$completedMemory])
            ->assertCanNotSeeTableRecords([$completedQuiz, $incompleteQuiz])
            ->resetTableFilters()
            ->filterTable('completion_status', 'incomplete')
            ->assertCanSeeTableRecords([$incompleteQuiz])
            ->assertCanNotSeeTableRecords([$completedQuiz, $completedMemory]);

        $this->assertSame(
            '2 dari 5',
            $relationManager->instance()->getTable()->getColumn('correct_count')->record($completedQuiz)->getState(),
        );
        $this->assertSame(
            'Belum ada hasil',
            $relationManager->instance()->getTable()->getColumn('points')->record($incompleteQuiz)->getState(),
        );
    }
}
