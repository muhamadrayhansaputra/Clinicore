<?php

namespace Tests\Feature;

use App\Filament\Resources\GameAttemptResource\Pages\ManageGameAttempts;
use App\Filament\Resources\GameLevelResource\Pages\EditGameLevel;
use App\Filament\Resources\GameLevelResource\RelationManagers\QuestionsRelationManager;
use App\Filament\Resources\UserResource;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ViewUser;
use App\Filament\Resources\UserResource\RelationManagers\GameAttemptsRelationManager;
use App\Filament\Widgets\GameTrafficChart;
use App\Filament\Widgets\TrafficOverview;
use App\Models\GameAttempt;
use App\Models\GameLevel;
use App\Models\GameQuestion;
use App\Models\User;
use App\Support\CrosswordGenerator;
use Database\Seeders\GameQuestionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use Tests\TestCase;

class GameTest extends TestCase
{
    use RefreshDatabase;

    private User $player;

    protected function setUp(): void
    {
        parent::setUp();

        $this->player = User::factory()->create(['username' => 'clinicore_player']);
        $this->actingAs($this->player);
    }

    public function test_games_page_lists_all_modes_and_six_levels(): void
    {
        $response = $this->get(route('games.index'));

        $response->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Games')
                ->has('levels.kuis', 6)
                ->has('levels.tts', 6)
                ->has('levels.memory', 6)
                ->where('levels.kuis.0.question_count', 0)
                ->where('levels.kuis.0.minimum_points_to_unlock', 0)
                ->where('levels.kuis.1.minimum_points_to_unlock', 30)
                ->where('levels.kuis.0.is_unlocked', true)
                ->where('levels.kuis.1.is_unlocked', false));
    }

    public function test_guest_can_view_games_but_cannot_start_a_level(): void
    {
        Auth::logout();

        $this->get(route('games.index'))->assertOk();
        $this->post(route('games.attempts.store'), ['game_level_id' => 1])
            ->assertRedirect(route('login'));
    }

    public function test_player_cannot_start_a_level_before_completing_the_previous_level(): void
    {
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 2)->firstOrFail();
        $this->createFiveQuestions($level);

        $response = $this->from(route('games.index'))
            ->post(route('games.attempts.store'), [
                'username' => 'Anatomi',
                'avatar' => 'avatar_1',
                'game_level_id' => $level->id,
            ]);

        $response->assertRedirect(route('games.index'))
            ->assertSessionHasErrors([
                'game_level_id' => 'Selesaikan level 1 dengan minimal 30 PTS untuk membuka level ini.',
            ]);
        $this->assertDatabaseCount('game_attempts', 0);
    }

    public function test_completing_a_level_below_its_minimum_score_does_not_unlock_the_next_level(): void
    {
        $firstLevel = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $nextLevel = GameLevel::query()->where('mode', 'kuis')->where('level_number', 2)->firstOrFail();
        $nextLevel->update(['minimum_points_to_unlock' => 45]);
        $this->createFiveQuestions($firstLevel);
        $this->createFiveQuestions($nextLevel);

        $this->post(route('games.attempts.store'), ['game_level_id' => $firstLevel->id]);
        $attempt = GameAttempt::query()->firstOrFail();
        $this->post(route('games.attempts.finish', $attempt), [
            'answers' => [1 => 'a', 2 => 'b', 3 => 'jawaban salah'],
        ]);

        $this->get(route('games.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('levels.kuis.1.is_unlocked', false)
                ->where('levels.kuis.1.minimum_points_to_unlock', 45)
                ->where('levels.kuis.0.is_completed', true)
                ->where('levels.kuis.1.previous_level_best_points', 16));

        $this->from(route('games.index'))
            ->post(route('games.attempts.store'), ['game_level_id' => $nextLevel->id])
            ->assertRedirect(route('games.index'))
            ->assertSessionHasErrors([
                'game_level_id' => 'Selesaikan level 1 dengan minimal 45 PTS untuk membuka level ini.',
            ]);

        $this->assertDatabaseCount('game_attempts', 1);
    }

    public function test_completing_a_level_unlocks_only_the_next_level_in_that_mode(): void
    {
        $firstLevel = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $nextQuizLevel = GameLevel::query()->where('mode', 'kuis')->where('level_number', 2)->firstOrFail();
        $nextMemoryLevel = GameLevel::query()->where('mode', 'memory')->where('level_number', 2)->firstOrFail();
        $this->createFiveQuestions($firstLevel);
        $this->createFiveQuestions($nextQuizLevel);
        $this->createFiveQuestions($nextMemoryLevel);

        $this->post(route('games.attempts.store'), [
            'username' => 'Anatomi',
            'avatar' => 'avatar_1',
            'game_level_id' => $firstLevel->id,
        ]);
        $firstAttempt = GameAttempt::query()->firstOrFail();
        $this->post(route('games.attempts.finish', $firstAttempt), [
            'answers' => [
                1 => 'a',
                2 => 'b',
                3 => 'c',
                4 => 'jawaban salah',
                5 => 'jawaban salah',
            ],
        ]);
        $this->assertSame(30, $firstAttempt->fresh()->points);

        $this->get(route('games.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('levels.kuis.1.is_unlocked', true)
                ->where('levels.kuis.0.is_completed', true)
                ->where('levels.memory.1.is_unlocked', false));

        $this->from(route('games.index'))
            ->post(route('games.attempts.store'), [
                'username' => 'Anatomi',
                'avatar' => 'avatar_1',
                'game_level_id' => $nextMemoryLevel->id,
            ])
            ->assertRedirect(route('games.index'))
            ->assertSessionHasErrors('game_level_id');

        $response = $this->post(route('games.attempts.store'), [
            'username' => 'Anatomi',
            'avatar' => 'avatar_1',
            'game_level_id' => $nextQuizLevel->id,
        ]);
        $nextAttempt = GameAttempt::query()
            ->where('game_level_id', $nextQuizLevel->id)
            ->firstOrFail();

        $response->assertRedirectToRoute('games.attempts.show', $nextAttempt)
            ->assertSessionHasNoErrors();
    }

    public function test_question_seeder_populates_five_editable_questions_per_level(): void
    {
        $this->seed(GameQuestionSeeder::class);

        $this->assertDatabaseCount('game_questions', 90);
        $this->assertSame(18, GameLevel::query()->has('questions', '=', 5)->count());
        $this->assertSame(30, GameQuestion::query()->whereNotNull('crossword_direction')->count());

        $crosswordGenerator = new CrosswordGenerator;

        foreach (GameLevel::query()->where('mode', 'tts')->get() as $level) {
            $board = $crosswordGenerator->generate($level->questions->map(fn (GameQuestion $question): array => [
                'position' => $question->position,
                'prompt' => $question->prompt,
                'answer' => $question->answer,
                'crossword_direction' => $question->crossword_direction,
                'crossword_row' => $question->crossword_row,
                'crossword_column' => $question->crossword_column,
            ])->all());

            $this->assertGreaterThan(0, $board['rows']);
        }

        $firstCrosswordQuestion = GameQuestion::query()
            ->whereHas('gameLevel', fn ($query) => $query->where('mode', 'tts')->where('level_number', 1))
            ->where('position', 1)
            ->firstOrFail();
        $firstCrosswordQuestion->update(['crossword_row' => 17]);

        $this->seed(GameQuestionSeeder::class);

        $this->assertDatabaseCount('game_questions', 90);
        $this->assertSame(17, $firstCrosswordQuestion->fresh()->crossword_row);
    }

    public function test_leaderboard_orders_by_points_then_completion_time(): void
    {
        $firstLevel = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $secondLevel = GameLevel::query()->where('mode', 'kuis')->where('level_number', 2)->firstOrFail();
        $this->createFiveQuestions($firstLevel);
        $this->createFiveQuestions($secondLevel);
        GameAttempt::factory()->for($firstLevel)->for($this->player)->create([
            'points' => 30,
            'completed_at' => now()->startOfWeek()->subSecond(),
        ]);

        $this->post(route('games.attempts.store'), [
            'username' => 'Pemain cepat',
            'avatar' => 'avatar_1',
            'game_level_id' => $firstLevel->id,
        ]);
        $firstAttempt = GameAttempt::query()->latest('id')->firstOrFail();
        $this->travel(20)->seconds();
        $this->post(route('games.attempts.finish', $firstAttempt), ['answers' => [1 => 'a']]);

        $this->post(route('games.attempts.store'), [
            'username' => 'Pemain skor tinggi',
            'avatar' => 'avatar_2',
            'game_level_id' => $secondLevel->id,
        ]);
        $secondAttempt = GameAttempt::query()->latest('id')->firstOrFail();
        $this->travel(40)->seconds();
        $this->post(route('games.attempts.finish', $secondAttempt), ['answers' => [1 => 'a', 2 => 'b']]);

        $this->get(route('games.leaderboard', ['mode' => 'kuis']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Leaderboard')
                ->has('leaderboard', 2)
                ->where('leaderboard.0.username', $this->player->username)
                ->where('leaderboard.0.points', 14)
                ->where('leaderboard.0.rating', 'D')
                ->where('leaderboard.1.username', $this->player->username)
                ->where('leaderboard.1.points', 2)
                ->where('leaderboard.1.rating', 'D'));
    }

    public function test_leaderboard_only_includes_results_from_the_current_monday_week(): void
    {
        $this->travelTo('2026-11-18 12:00:00');
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        GameAttempt::factory()->for($level)->create([
            'user_id' => null,
            'username' => 'Pemain minggu lalu',
            'points' => 100,
            'completed_at' => '2026-11-15 23:59:59',
        ]);
        GameAttempt::factory()->for($level)->create([
            'user_id' => null,
            'username' => 'Pemain minggu ini',
            'points' => 10,
            'completed_at' => '2026-11-16 00:00:01',
        ]);

        $this->get(route('games.leaderboard', ['mode' => 'kuis']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Leaderboard')
                ->has('leaderboard', 1)
                ->where('leaderboard.0.username', 'Pemain minggu ini'));
    }

    public function test_player_cannot_start_a_level_without_questions(): void
    {
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();

        $response = $this->from(route('games.index'))
            ->post(route('games.attempts.store'), [
                'username' => 'Anatomi',
                'avatar' => 'avatar_1',
                'game_level_id' => $level->id,
            ]);

        $response->assertRedirect(route('games.index'))
            ->assertSessionHasErrors([
                'game_level_id' => 'Level ini belum memiliki soal. Minta admin menambahkan soal terlebih dahulu.',
            ]);
        $this->assertDatabaseCount('game_attempts', 0);
    }

    public function test_player_can_play_and_score_more_than_five_questions(): void
    {
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $this->createFiveQuestions($level);

        foreach ([6, 7] as $position) {
            GameQuestion::factory()->for($level)->create([
                'position' => $position,
                'prompt' => "Pertanyaan {$position}",
                'answer' => 'a',
            ]);
        }

        $this->get(route('games.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('levels.kuis.0.question_count', 7));

        $this->post(route('games.attempts.store'), [
            'username' => 'Anatomi',
            'avatar' => 'avatar_1',
            'game_level_id' => $level->id,
        ])->assertRedirect();

        $attempt = GameAttempt::query()->firstOrFail();

        $this->get(route('games.attempts.show', $attempt))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Games/Play')
                ->has('questions', 7));

        $this->post(route('games.attempts.finish', $attempt), [
            'answers' => [
                1 => 'a',
                2 => 'b',
                3 => 'c',
                4 => 'd',
                5 => 'a',
                6 => 'a',
                7 => 'a',
            ],
        ])->assertRedirectToRoute('games.attempts.result', $attempt);

        $this->assertSame(70, $attempt->fresh()->points);
        $this->assertSame(7, $attempt->fresh()->correct_count);
    }

    public function test_start_rejects_a_missing_level_id(): void
    {
        $response = $this->from(route('games.index'))
            ->post(route('games.attempts.store'), []);

        $response->assertRedirect(route('games.index'))
            ->assertSessionHasErrors(['game_level_id']);
        $this->assertDatabaseCount('game_attempts', 0);
    }

    public function test_admin_can_open_a_level_and_its_question_manager(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $level = GameLevel::query()->where('mode', 'tts')->where('level_number', 1)->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->get(route('filament.admin.resources.game-levels.edit', $level))
            ->assertOk();
    }

    public function test_admin_can_update_the_minimum_points_required_to_unlock_a_level(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 2)->firstOrFail();

        Livewire::actingAs($admin, 'admin')
            ->test(EditGameLevel::class, ['record' => $level->getRouteKey()])
            ->fillForm([
                'minimum_points_to_unlock' => 45,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(45, $level->fresh()->minimum_points_to_unlock);
    }

    public function test_admin_can_open_edit_form_for_tts_question(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $level = GameLevel::query()->where('mode', 'tts')->where('level_number', 1)->firstOrFail();
        $question = GameQuestion::factory()->for($level)->create([
            'position' => 1,
            'crossword_direction' => 'across',
            'crossword_row' => 1,
            'crossword_column' => 1,
        ]);

        $this->actingAs($admin, 'admin');

        Livewire::test(QuestionsRelationManager::class, [
            'ownerRecord' => $level,
            'pageClass' => EditGameLevel::class,
        ])
            ->mountTableAction('edit', $question)
            ->assertTableActionDataSet([
                'crossword_direction' => 'across',
                'crossword_row' => 1,
                'crossword_column' => 1,
            ]);
    }

    public function test_admin_can_delete_completed_results_from_the_leaderboard(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $completedAttempt = GameAttempt::factory()->for($level)->create();
        $activeAttempt = GameAttempt::factory()->for($level)->create(['completed_at' => null]);

        $this->actingAs($admin, 'admin')
            ->get(route('filament.admin.resources.game-attempts.index'))
            ->assertOk();

        Livewire::test(ManageGameAttempts::class)
            ->assertCanSeeTableRecords([$completedAttempt])
            ->assertCanNotSeeTableRecords([$activeAttempt])
            ->callTableAction('delete', $completedAttempt)
            ->assertHasNoTableActionErrors();

        $this->assertModelMissing($completedAttempt);
        $this->assertModelExists($activeAttempt);
    }

    public function test_admin_can_manage_player_profiles_and_view_game_progress(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $player = User::factory()->create(['username' => 'progress_player']);
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        GameAttempt::factory()->for($level)->for($player)->create([
            'completed_at' => now(),
            'points' => 35,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('filament.admin.resources.users.index'))
            ->assertOk();

        $playerWithProgress = UserResource::getEloquentQuery()->findOrFail($player->id);
        $this->assertSame(1, $playerWithProgress->completed_attempts_count);
        $this->assertSame(35, $playerWithProgress->total_points);
    }

    public function test_admin_can_view_account_details_and_game_progress_by_mode_and_level(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $player = User::factory()->create(['username' => 'detail_player']);
        $quizLevel = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $memoryLevel = GameLevel::query()->where('mode', 'memory')->where('level_number', 2)->firstOrFail();
        $quizAttempt = GameAttempt::factory()->for($quizLevel)->for($player)->create([
            'completed_at' => now(),
            'points' => 40,
        ]);
        $memoryAttempt = GameAttempt::factory()->for($memoryLevel)->for($player)->create([
            'completed_at' => null,
            'points' => 0,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(UserResource::getUrl('view', ['record' => $player]))
            ->assertOk()
            ->assertSee($player->username)
            ->assertSee($player->email)
            ->assertSee('Ringkasan permainan');

        Livewire::actingAs($admin, 'admin')
            ->test(GameAttemptsRelationManager::class, [
                'ownerRecord' => $player,
                'pageClass' => ViewUser::class,
            ])
            ->loadTable()
            ->assertSee('Riwayat permainan')
            ->assertCanSeeTableRecords([$quizAttempt, $memoryAttempt])
            ->assertSee('Kuis')
            ->assertSee('Memory Card')
            ->assertSee('Selesai')
            ->assertSee('Belum selesai');
    }

    public function test_player_cannot_access_admin_account_management(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $player = User::factory()->create(['email' => 'player@example.test']);

        $this->actingAs($player, 'admin')
            ->get(route('filament.admin.resources.users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_update_a_player_username_and_profile(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $player = User::factory()->create(['username' => 'before_update']);

        Livewire::actingAs($admin, 'admin')
            ->test(EditUser::class, ['record' => $player->getRouteKey()])
            ->fillForm([
                'username' => 'after_update',
                'email' => $player->email,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('after_update', $player->fresh()->username);
    }

    public function test_admin_dashboard_displays_traffic_analytics(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);

        $this->actingAs($admin, 'admin')
            ->get('/admin')
            ->assertOk()
            ->assertSee('app.filament.widgets.traffic-overview')
            ->assertSee('app.filament.widgets.game-traffic-chart');
    }

    public function test_admin_traffic_overview_shows_account_and_player_activity_metrics(): void
    {
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        GameAttempt::factory()->for($level)->for($this->player)->create([
            'started_at' => today()->startOfDay(),
        ]);

        Livewire::test(TrafficOverview::class)
            ->assertSee('Total akun')
            ->assertSee('Permainan hari ini')
            ->assertSee('Pemain aktif 7 hari');
    }

    public function test_admin_game_traffic_chart_renders_recent_game_activity(): void
    {
        Livewire::test(GameTrafficChart::class)
            ->assertSee('Aktivitas permainan (7 hari)');
    }

    public function test_admin_can_add_questions_after_the_first_five(): void
    {
        config()->set('clinicore.filament_admin_email', 'admin@example.test');
        $admin = User::factory()->create(['email' => 'admin@example.test']);
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $this->createFiveQuestions($level);

        $this->actingAs($admin, 'admin');

        Livewire::test(QuestionsRelationManager::class, [
            'ownerRecord' => $level,
            'pageClass' => EditGameLevel::class,
        ])
            ->callTableAction('create', data: [
                'prompt' => 'Pertanyaan 6',
                'option_a' => 'Pilihan A 6',
                'option_b' => 'Pilihan B 6',
                'option_c' => 'Pilihan C 6',
                'option_d' => 'Pilihan D 6',
                'answer' => 'a',
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('game_questions', [
            'game_level_id' => $level->id,
            'position' => 6,
            'prompt' => 'Pertanyaan 6',
        ]);
        $this->assertSame(6, $level->questions()->count());
    }

    public function test_player_can_play_and_receive_server_scored_results(): void
    {
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $this->createFiveQuestions($level);

        $startResponse = $this->post(route('games.attempts.store'), [
            'username' => 'Anatomi',
            'avatar' => 'avatar_1',
            'game_level_id' => $level->id,
        ]);
        $startResponse->assertRedirect();

        $attempt = GameAttempt::query()->firstOrFail();

        $this->assertModelExists($attempt);
        $this->assertSame($this->player->id, $attempt->user_id);
        $this->assertSame($this->player->username, $attempt->username);
        $this->assertNull(session('game_player_token'));

        $this->get(route('games.attempts.show', $attempt))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Games/Play')
                ->has('questions', 5)
                ->where('questions.0.prompt', 'Pertanyaan 1')
                ->missing('questions.0.answer'));

        $this->travel(43)->seconds();

        $this->post(route('games.attempts.finish', $attempt), [
            'answers' => [
                1 => 'a',
                2 => 'b',
                3 => 'jawaban salah',
                4 => '',
            ],
        ])->assertRedirectToRoute('games.attempts.result', $attempt);

        $attempt->refresh();

        $this->assertSame(16, $attempt->points);
        $this->assertSame(2, $attempt->correct_count);
        $this->assertSame(1, $attempt->wrong_count);
        $this->assertSame(2, $attempt->unanswered_count);
        $this->assertSame(43, $attempt->duration_seconds);

        $this->get(route('games.attempts.result', $attempt))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Games/Result')
                ->where('result.username', $this->player->username)
                ->where('result.points', 16)
                ->where('result.correct_count', 2)
                ->where('result.rating', 'D'));
    }

    public function test_quiz_answer_check_returns_feedback_for_the_submitted_question(): void
    {
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $this->createFiveQuestions($level);

        $this->post(route('games.attempts.store'), [
            'username' => 'Anatomi',
            'avatar' => 'avatar_1',
            'game_level_id' => $level->id,
        ]);
        $attempt = GameAttempt::query()->firstOrFail();

        $this->postJson(route('games.attempts.answer', $attempt), [
            'position' => 1,
            'answer' => 'a',
        ])->assertOk()
            ->assertExactJson([
                'is_correct' => true,
                'correct_answer' => 'a',
            ]);

        $this->postJson(route('games.attempts.answer', $attempt), [
            'position' => 2,
            'answer' => 'a',
        ])->assertOk()
            ->assertExactJson([
                'is_correct' => false,
                'correct_answer' => 'b',
            ]);
    }

    public function test_quiz_answer_check_rejects_another_players_attempt(): void
    {
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $this->createFiveQuestions($level);

        $this->post(route('games.attempts.store'), [
            'username' => 'Anatomi',
            'avatar' => 'avatar_1',
            'game_level_id' => $level->id,
        ]);
        $attempt = GameAttempt::query()->firstOrFail();
        $this->actingAs(User::factory()->create());

        $this->postJson(route('games.attempts.answer', $attempt), [
            'position' => 1,
            'answer' => 'a',
        ])->assertNotFound();
    }

    public function test_tts_answer_check_returns_feedback_for_a_completed_entry(): void
    {
        $level = GameLevel::query()->where('mode', 'tts')->where('level_number', 1)->firstOrFail();
        $attempt = GameAttempt::factory()->for($level)->create([
            'completed_at' => null,
            'questions_snapshot' => [
                ['position' => 1, 'answer' => 'FEMUR', 'options' => []],
            ],
        ]);

        $this->actingAs($attempt->user)
            ->postJson(route('games.attempts.answer', $attempt), [
                'position' => 1,
                'answer' => 'femur',
            ])->assertOk()
            ->assertExactJson([
                'is_correct' => true,
                'correct_answer' => 'FEMUR',
            ]);

        $this->actingAs($attempt->user)
            ->postJson(route('games.attempts.answer', $attempt), [
                'position' => 1,
                'answer' => 'FEMOR',
            ])->assertOk()
            ->assertExactJson([
                'is_correct' => false,
                'correct_answer' => 'FEMUR',
            ]);
    }

    public function test_crossword_board_intersects_answers_and_scores_them_without_exposing_answers(): void
    {
        $level = GameLevel::query()->where('mode', 'tts')->where('level_number', 1)->firstOrFail();
        $questions = [
            ['answer' => 'FEMUR', 'direction' => 'across', 'row' => 1, 'column' => 1],
            ['answer' => 'EIP', 'direction' => 'down', 'row' => 1, 'column' => 2],
            ['answer' => 'PAX', 'direction' => 'across', 'row' => 3, 'column' => 2],
            ['answer' => 'PATELLA', 'direction' => 'across', 'row' => 5, 'column' => 1],
            ['answer' => 'ULNA', 'direction' => 'down', 'row' => 5, 'column' => 9],
        ];

        foreach (range(1, 5) as $position) {
            $question = $questions[$position - 1];
            GameQuestion::factory()->for($level)->create([
                'position' => $position,
                'prompt' => "Petunjuk {$position}",
                'answer' => $question['answer'],
                'crossword_direction' => $question['direction'],
                'crossword_row' => $question['row'],
                'crossword_column' => $question['column'],
            ]);
        }

        $this->post(route('games.attempts.store'), [
            'username' => 'Anatomi',
            'avatar' => 'avatar_1',
            'game_level_id' => $level->id,
        ]);
        $attempt = GameAttempt::query()->firstOrFail();

        $this->get(route('games.attempts.show', $attempt))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Games/Play')
                ->has('crossword.entries', 5)
                ->where('crossword.entries.0.number', 1)
                ->where('crossword.entries.0.position', 1)
                ->where('crossword.entries.0.direction', 'across')
                ->where('crossword.entries.0.row', 0)
                ->where('crossword.entries.1.number', 2)
                ->where('crossword.entries.1.direction', 'down')
                ->where('crossword.cells', fn ($cells): bool => $cells->contains(
                    fn (array $cell): bool => $cell['across_position'] === 1 && $cell['down_position'] === 2,
                ))
                ->missing('questions.0.answer')
                ->missing('crossword.entries.0.answer'));

        $this->post(route('games.attempts.finish', $attempt), [
            'answers' => [1 => 'femur'],
        ])->assertRedirectToRoute('games.attempts.result', $attempt);

        $attempt->refresh();

        $this->assertSame(2, $attempt->points);
        $this->assertSame(1, $attempt->correct_count);
    }

    public function test_tts_accepts_matching_words_that_cross_at_their_shared_start(): void
    {
        $level = GameLevel::query()->where('mode', 'tts')->where('level_number', 1)->firstOrFail();
        GameQuestion::factory()->for($level)->create([
            'position' => 1,
            'prompt' => 'Wilayah dengan banyak gedung dan jalan',
            'answer' => 'PERKOTAAN',
            'crossword_direction' => 'across',
            'crossword_row' => 1,
            'crossword_column' => 1,
        ]);
        GameQuestion::factory()->for($level)->create([
            'position' => 2,
            'prompt' => 'Tumbuhan berkayu yang memiliki batang dan ranting',
            'answer' => 'POHON',
            'crossword_direction' => 'down',
            'crossword_row' => 1,
            'crossword_column' => 1,
        ]);

        $response = $this->post(route('games.attempts.store'), [
            'username' => 'Anatomi',
            'avatar' => 'avatar_1',
            'game_level_id' => $level->id,
        ]);
        $attempt = GameAttempt::query()->firstOrFail();

        $response->assertRedirectToRoute('games.attempts.show', $attempt);

        $this->get(route('games.attempts.show', $attempt))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('crossword.cells', fn ($cells): bool => $cells->contains(
                    fn (array $cell): bool => $cell['across_position'] === 1
                        && $cell['down_position'] === 2
                        && $cell['numbers'] === [1, 2],
                )));
    }

    public function test_automatic_tts_layout_accepts_matching_words_at_their_shared_start(): void
    {
        $board = (new CrosswordGenerator)->generateAutomatic([
            ['position' => 1, 'prompt' => 'Petunjuk mendatar', 'answer' => 'AB'],
            ['position' => 2, 'prompt' => 'Petunjuk menurun', 'answer' => 'AC'],
        ]);

        $sharedCell = collect($board['cells'])->first(
            fn (array $cell): bool => $cell['across_position'] === 1 && $cell['down_position'] === 2,
        );

        $this->assertNotNull($sharedCell);
        $this->assertSame([1, 2], $sharedCell['numbers']);
    }

    public function test_tts_preview_keeps_board_visible_for_mismatched_crossings(): void
    {
        $preview = (new CrosswordGenerator)->generatePreview([
            ['position' => 1, 'prompt' => 'Kata pertama', 'answer' => 'CAT', 'crossword_direction' => 'across', 'crossword_row' => 1, 'crossword_column' => 1],
            ['position' => 2, 'prompt' => 'Kata kedua', 'answer' => 'DOG', 'crossword_direction' => 'down', 'crossword_row' => 1, 'crossword_column' => 2],
        ]);

        $conflict = collect($preview['cells'])->first(
            fn (array $cell): bool => $cell['has_conflict'] === true,
        );

        $this->assertNotEmpty($preview['cells']);
        $this->assertNotNull($conflict);
        $this->assertContains('A', $conflict['preview_letters']);
        $this->assertContains('D', $conflict['preview_letters']);
        $this->assertNotEmpty($preview['issues']);
    }

    public function test_tts_attempt_rejects_mismatched_crossing_letters_before_starting(): void
    {
        $level = GameLevel::query()->where('mode', 'tts')->where('level_number', 1)->firstOrFail();
        $questions = [
            ['answer' => 'CAT', 'direction' => 'across', 'row' => 1, 'column' => 1],
            ['answer' => 'DOG', 'direction' => 'down', 'row' => 1, 'column' => 2],
            ['answer' => 'BIRD', 'direction' => 'across', 'row' => 5, 'column' => 1],
            ['answer' => 'FISH', 'direction' => 'down', 'row' => 7, 'column' => 1],
            ['answer' => 'LION', 'direction' => 'across', 'row' => 10, 'column' => 1],
        ];

        foreach (range(1, 5) as $position) {
            $question = $questions[$position - 1];
            GameQuestion::factory()->for($level)->create([
                'position' => $position,
                'prompt' => "Petunjuk {$position}",
                'answer' => $question['answer'],
                'crossword_direction' => $question['direction'],
                'crossword_row' => $question['row'],
                'crossword_column' => $question['column'],
            ]);
        }

        $response = $this->from(route('games.index'))->post(route('games.attempts.store'), [
            'username' => 'Anatomi',
            'avatar' => 'avatar_1',
            'game_level_id' => $level->id,
        ]);

        $response->assertRedirect(route('games.index'))
            ->assertSessionHasErrors([
                'game_level_id' => 'Persilangan soal nomor 2 dan 1 tidak cocok. Periksa huruf jawaban serta koordinat di admin.',
            ]);
        $this->assertDatabaseCount('game_attempts', 0);
    }

    public function test_expired_attempt_is_scored_with_all_answers_unanswered(): void
    {
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $this->createFiveQuestions($level);

        $this->post(route('games.attempts.store'), [
            'username' => 'Pemain',
            'avatar' => 'avatar_2',
            'game_level_id' => $level->id,
        ]);
        $attempt = GameAttempt::query()->firstOrFail();

        $this->travel(184)->seconds();

        $this->post(route('games.attempts.finish', $attempt), [
            'answers' => [1 => 'a', 2 => 'b', 3 => 'c', 4 => 'd', 5 => 'a'],
        ])->assertRedirectToRoute('games.attempts.result', $attempt);

        $attempt->refresh();

        $this->assertSame(-10, $attempt->points);
        $this->assertSame(0, $attempt->correct_count);
        $this->assertSame(5, $attempt->unanswered_count);
        $this->assertSame(180, $attempt->duration_seconds);
    }

    public function test_attempt_cannot_be_opened_by_another_player(): void
    {
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $this->createFiveQuestions($level);

        $this->post(route('games.attempts.store'), [
            'username' => 'Pemain',
            'avatar' => 'avatar_1',
            'game_level_id' => $level->id,
        ]);
        $attempt = GameAttempt::query()->firstOrFail();
        $this->actingAs(User::factory()->create());

        $this->get(route('games.attempts.show', $attempt))->assertNotFound();
    }

    public function test_completed_attempt_cannot_be_scored_twice(): void
    {
        $level = GameLevel::query()->where('mode', 'kuis')->where('level_number', 1)->firstOrFail();
        $this->createFiveQuestions($level);

        $this->post(route('games.attempts.store'), [
            'username' => 'Pemain',
            'avatar' => 'avatar_1',
            'game_level_id' => $level->id,
        ]);
        $attempt = GameAttempt::query()->firstOrFail();
        $this->post(route('games.attempts.finish', $attempt), ['answers' => [1 => 'a']]);
        $originalPoints = $attempt->fresh()->points;

        $this->post(route('games.attempts.finish', $attempt), ['answers' => [1 => 'salah']])
            ->assertRedirectToRoute('games.attempts.result', $attempt);

        $this->assertSame($originalPoints, $attempt->fresh()->points);
    }

    private function createFiveQuestions(GameLevel $level): void
    {
        foreach (range(1, 5) as $position) {
            GameQuestion::factory()->for($level)->create([
                'position' => $position,
                'prompt' => "Pertanyaan {$position}",
                'option_a' => "Pilihan A {$position}",
                'option_b' => "Pilihan B {$position}",
                'option_c' => "Pilihan C {$position}",
                'option_d' => "Pilihan D {$position}",
                'answer' => ['a', 'b', 'c', 'd', 'a'][$position - 1],
            ]);
        }
    }
}
