<?php

namespace App\Http\Controllers;

use App\Models\GameAttempt;
use App\Models\GameLevel;
use App\Models\GameQuestion;
use App\Models\User;
use App\Support\CrosswordGenerator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class GameController extends Controller
{
    private const MODES = ['kuis', 'tts', 'memory'];

    public function index(Request $request): Response
    {
        $bestPointsByLevel = collect();
        $user = $request->user('web');

        if ($user instanceof User) {
            $bestPointsByLevel = GameAttempt::query()
                ->with('gameLevel')
                ->whereBelongsTo($user)
                ->whereNotNull('completed_at')
                ->get()
                ->groupBy(fn (GameAttempt $attempt): string => $attempt->gameLevel->mode.':'.$attempt->gameLevel->level_number)
                ->map(fn (Collection $attempts): int => (int) $attempts->max('points'));
        }

        $levels = GameLevel::query()
            ->withCount('questions')
            ->orderBy('mode')
            ->orderBy('level_number')
            ->get()
            ->groupBy('mode')
            ->map(fn (Collection $gameLevels): array => $gameLevels->map(fn (GameLevel $level): array => [
                'id' => $level->id,
                'level' => $level->level_number,
                'time_limit_seconds' => $level->time_limit_seconds,
                'minimum_points_to_unlock' => $level->minimum_points_to_unlock,
                'question_count' => $level->questions_count,
                'is_completed' => $bestPointsByLevel->has($level->mode.':'.$level->level_number),
                'is_unlocked' => $level->level_number === 1
                    || ($bestPointsByLevel->get($level->mode.':'.($level->level_number - 1)) !== null
                        && $bestPointsByLevel->get($level->mode.':'.($level->level_number - 1)) >= $level->minimum_points_to_unlock),
                'previous_level_best_points' => $level->level_number > 1
                    ? $bestPointsByLevel->get($level->mode.':'.($level->level_number - 1))
                    : null,
            ])->values()->all());

        return Inertia::render('Games', [
            'levels' => $levels,
        ]);
    }

    public function storeAttempt(Request $request, CrosswordGenerator $crosswordGenerator): RedirectResponse
    {
        $user = $request->user('web');
        abort_unless($user instanceof User, 403);

        $validated = $request->validate([
            'game_level_id' => ['required', 'integer', 'exists:game_levels,id'],
        ]);

        $gameLevel = GameLevel::query()->findOrFail($validated['game_level_id']);
        $questions = $gameLevel->questions;

        if ($questions->isEmpty()) {
            return back()
                ->withErrors(['game_level_id' => 'Level ini belum memiliki soal. Minta admin menambahkan soal terlebih dahulu.'])
                ->withInput();
        }

        if ($gameLevel->mode === 'tts') {
            try {
                $crosswordGenerator->generate($questions->map(fn (GameQuestion $question): array => [
                    'position' => $question->position,
                    'prompt' => $question->prompt,
                    'answer' => $question->answer,
                    'crossword_direction' => $question->crossword_direction,
                    'crossword_row' => $question->crossword_row,
                    'crossword_column' => $question->crossword_column,
                ])->all());
            } catch (\InvalidArgumentException $exception) {
                return back()
                    ->withErrors(['game_level_id' => $exception->getMessage()])
                    ->withInput();
            }
        }

        if ($gameLevel->level_number > 1) {
            $previousLevelQualified = GameAttempt::query()
                ->whereBelongsTo($user)
                ->whereNotNull('completed_at')
                ->where('points', '>=', $gameLevel->minimum_points_to_unlock)
                ->whereHas('gameLevel', function (Builder $query) use ($gameLevel): void {
                    $query->where('mode', $gameLevel->mode)
                        ->where('level_number', $gameLevel->level_number - 1);
                })
                ->exists();

            if (! $previousLevelQualified) {
                return back()
                    ->withErrors([
                        'game_level_id' => 'Selesaikan level '.($gameLevel->level_number - 1).' dengan minimal '.$gameLevel->minimum_points_to_unlock.' PTS untuk membuka level ini.',
                    ])
                    ->withInput();
            }
        }

        $attempt = GameAttempt::query()->create([
            'user_id' => $user->id,
            'username' => $user->username,
            'avatar' => 'avatar_1',
            'game_level_id' => $gameLevel->id,
            'time_limit_seconds' => $gameLevel->time_limit_seconds,
            'questions_snapshot' => $questions->map(fn (GameQuestion $question): array => [
                'id' => $question->id,
                'position' => $question->position,
                'prompt' => $question->prompt,
                'crossword_direction' => $question->crossword_direction,
                'crossword_row' => $question->crossword_row,
                'crossword_column' => $question->crossword_column,
                'options' => array_filter([
                    'a' => $question->option_a,
                    'b' => $question->option_b,
                    'c' => $question->option_c,
                    'd' => $question->option_d,
                ], fn (?string $option): bool => $option !== null),
                'answer' => $question->answer,
            ])->all(),
            'started_at' => now(),
        ]);

        return redirect()->route('games.attempts.show', $attempt);
    }

    public function showAttempt(
        Request $request,
        GameAttempt $attempt,
        CrosswordGenerator $crosswordGenerator,
    ): Response|RedirectResponse {
        $this->ensureAttemptBelongsToPlayer($request, $attempt);

        if ($attempt->completed_at !== null) {
            return redirect()->route('games.attempts.result', $attempt);
        }

        $attempt->load('gameLevel', 'user');

        return Inertia::render('Games/Play', [
            'player' => [
                'username' => $attempt->user->username,
                'profile_picture_url' => $attempt->user->profile_picture_path
                    ? Storage::disk('public')->url($attempt->user->profile_picture_path)
                    : null,
            ],
            'attempt' => [
                'id' => $attempt->id,
                'mode' => $attempt->gameLevel->mode,
                'level' => $attempt->gameLevel->level_number,
                'time_limit_seconds' => $attempt->time_limit_seconds,
                'remaining_seconds' => max(
                    0,
                    $attempt->time_limit_seconds - (now()->timestamp - $attempt->started_at->timestamp),
                ),
            ],
            'crossword' => $attempt->gameLevel->mode === 'tts'
                ? $crosswordGenerator->generate($attempt->questions_snapshot)
                : null,
            'questions' => collect($attempt->questions_snapshot)->map(function (array $question) use ($attempt): array {
                $questionProps = [
                    'id' => $question['id'],
                    'position' => $question['position'],
                    'prompt' => $question['prompt'],
                    'options' => $attempt->gameLevel->mode === 'kuis' ? $question['options'] : [],
                ];

                if ($attempt->gameLevel->mode === 'memory') {
                    $questionProps['answer'] = $question['answer'];
                }

                return $questionProps;
            })->values(),
        ]);
    }

    public function checkAnswer(Request $request, GameAttempt $attempt): JsonResponse
    {
        $this->ensureAttemptBelongsToPlayer($request, $attempt);
        $attempt->loadMissing('gameLevel');

        abort_unless(in_array($attempt->gameLevel->mode, ['kuis', 'tts'], true) && $attempt->completed_at === null, 404);

        $validated = $request->validate([
            'position' => ['required', 'integer'],
            'answer' => ['required', 'string', 'max:255'],
        ]);

        $question = collect($attempt->questions_snapshot)
            ->first(fn (array $question): bool => (int) $question['position'] === (int) $validated['position']);

        abort_if($question === null, 404);

        if (
            $attempt->gameLevel->mode === 'kuis'
            && (! in_array($validated['answer'], ['a', 'b', 'c', 'd'], true)
                || ! array_key_exists($validated['answer'], $question['options']))
        ) {
            return response()->json(['message' => 'Pilihan jawaban tidak valid.'], 422);
        }

        if (now()->timestamp - $attempt->started_at->timestamp > $attempt->time_limit_seconds + 2) {
            return response()->json(['message' => 'Waktu pengerjaan level telah habis.'], 422);
        }

        $isCorrect = $attempt->gameLevel->mode === 'tts'
            ? $this->normalizeCrosswordAnswer($validated['answer']) !== ''
                && $this->normalizeCrosswordAnswer($validated['answer']) === $this->normalizeCrosswordAnswer($question['answer'])
            : Str::lower(Str::squish($validated['answer'])) === Str::lower(Str::squish($question['answer']));

        return response()->json([
            'is_correct' => $isCorrect,
            'correct_answer' => $question['answer'],
        ]);
    }

    public function finishAttempt(Request $request, GameAttempt $attempt): RedirectResponse
    {
        $this->ensureAttemptBelongsToPlayer($request, $attempt);

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($attempt, $validated): void {
            $lockedAttempt = GameAttempt::query()
                ->with('gameLevel')
                ->lockForUpdate()
                ->findOrFail($attempt->id);

            if ($lockedAttempt->completed_at !== null) {
                return;
            }

            $timeLimit = $lockedAttempt->time_limit_seconds;
            $elapsedSeconds = max(0, now()->timestamp - $lockedAttempt->started_at->timestamp);
            $answers = $elapsedSeconds > $timeLimit + 2 ? [] : ($validated['answers'] ?? []);
            $results = [];
            $correctCount = 0;
            $wrongCount = 0;
            $unansweredCount = 0;

            foreach ($lockedAttempt->questions_snapshot as $question) {
                $position = (string) $question['position'];
                $answer = trim((string) ($answers[$position] ?? ''));
                $correctAnswer = trim((string) $question['answer']);
                $isCorrect = $answer !== ''
                    && ($lockedAttempt->gameLevel->mode === 'tts'
                        ? $this->normalizeCrosswordAnswer($answer) !== ''
                            && $this->normalizeCrosswordAnswer($answer) === $this->normalizeCrosswordAnswer($correctAnswer)
                        : Str::lower(Str::squish($answer)) === Str::lower(Str::squish($correctAnswer)));

                if ($answer === '') {
                    $unansweredCount++;
                    $status = 'kosong';
                } elseif ($isCorrect) {
                    $correctCount++;
                    $status = 'benar';
                } else {
                    $wrongCount++;
                    $status = 'salah';
                }

                $results[] = [
                    'position' => $question['position'],
                    'prompt' => $question['prompt'],
                    'answer' => $answer,
                    'correct_answer' => $correctAnswer,
                    'status' => $status,
                ];
            }

            $lockedAttempt->update([
                'answers' => $answers,
                'results' => $results,
                'completed_at' => now(),
                'duration_seconds' => min($elapsedSeconds, $timeLimit),
                'points' => ($correctCount * 10) - ($unansweredCount * 2),
                'correct_count' => $correctCount,
                'wrong_count' => $wrongCount,
                'unanswered_count' => $unansweredCount,
            ]);
        });

        return redirect()->route('games.attempts.result', $attempt);
    }

    public function showResult(Request $request, GameAttempt $attempt): Response|RedirectResponse
    {
        $this->ensureAttemptBelongsToPlayer($request, $attempt);

        if ($attempt->completed_at === null) {
            return redirect()->route('games.attempts.show', $attempt);
        }

        $attempt->load('gameLevel', 'user');

        return Inertia::render('Games/Result', [
            'result' => [
                'username' => $attempt->user?->username ?? $attempt->username,
                'profile_picture_url' => $attempt->user?->profile_picture_path
                    ? Storage::disk('public')->url($attempt->user->profile_picture_path)
                    : null,
                'mode' => $attempt->gameLevel->mode,
                'level' => $attempt->gameLevel->level_number,
                'points' => $attempt->points,
                'rating' => $attempt->rating(),
                'duration_seconds' => $attempt->duration_seconds,
                'correct_count' => $attempt->correct_count,
                'wrong_count' => $attempt->wrong_count,
                'unanswered_count' => $attempt->unanswered_count,
                'questions' => $attempt->results,
            ],
        ]);
    }

    public function leaderboard(Request $request): Response
    {
        $validated = $request->validate([
            'mode' => ['nullable', 'string', 'in:'.implode(',', self::MODES)],
            'level' => ['nullable', 'integer', 'between:1,6'],
        ]);
        $mode = $validated['mode'] ?? 'kuis';
        $levelNumber = isset($validated['level']) ? (int) $validated['level'] : null;
        $weekStartedAt = now()->startOfWeek(Carbon::MONDAY);

        $attempts = GameAttempt::query()
            ->with('gameLevel', 'user')
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', $weekStartedAt)
            ->whereHas('gameLevel', function (Builder $query) use ($mode, $levelNumber): void {
                $query->where('mode', $mode);

                if ($levelNumber !== null) {
                    $query->where('level_number', $levelNumber);
                }
            })
            ->orderByDesc('points')
            ->orderBy('duration_seconds')
            ->orderBy('completed_at')
            ->limit(50)
            ->get()
            ->map(fn (GameAttempt $attempt): array => [
                'username' => $attempt->user?->username ?? $attempt->username,
                'profile_picture_url' => $attempt->user?->profile_picture_path
                    ? Storage::disk('public')->url($attempt->user->profile_picture_path)
                    : null,
                'level' => $attempt->gameLevel->level_number,
                'points' => $attempt->points,
                'rating' => $attempt->rating(),
                'duration_seconds' => $attempt->duration_seconds,
                'completed_at' => $attempt->completed_at->format('d M Y H:i'),
            ]);

        return Inertia::render('Leaderboard', [
            'mode' => $mode,
            'level' => $levelNumber,
            'leaderboard' => $attempts,
        ]);
    }

    private function ensureAttemptBelongsToPlayer(Request $request, GameAttempt $attempt): void
    {
        $user = $request->user('web');

        abort_unless(
            $user instanceof User && $attempt->user_id === $user->id,
            404,
        );
    }

    private function normalizeCrosswordAnswer(string $answer): string
    {
        return mb_strtolower(preg_replace('/[^\p{L}\p{N}]/u', '', $answer) ?? '');
    }
}
