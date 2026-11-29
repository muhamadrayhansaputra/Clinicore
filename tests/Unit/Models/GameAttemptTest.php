<?php

namespace Tests\Unit\Models;

use App\Models\GameAttempt;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class GameAttemptTest extends TestCase
{
    #[DataProvider('ratingThresholds')]
    public function test_rating_matches_the_correct_answer_percentage(
        int $questionCount,
        int $correctCount,
        string $expectedRating,
    ): void {
        $attempt = new GameAttempt([
            'questions_snapshot' => array_fill(0, $questionCount, []),
            'correct_count' => $correctCount,
        ]);

        $this->assertSame($expectedRating, $attempt->rating());
    }

    public static function ratingThresholds(): array
    {
        return [
            'empty level' => [0, 0, 'D'],
            'below sixty percent' => [100, 59, 'D'],
            'sixty percent' => [100, 60, 'C'],
            'below seventy percent' => [100, 69, 'C'],
            'seventy percent' => [100, 70, 'B'],
            'below eighty percent' => [100, 79, 'B'],
            'eighty percent' => [100, 80, 'A'],
            'below ninety percent' => [100, 89, 'A'],
            'ninety percent' => [100, 90, 'S'],
        ];
    }
}
