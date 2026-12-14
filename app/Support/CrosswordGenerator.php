<?php

namespace App\Support;

use InvalidArgumentException;

class CrosswordGenerator
{
    private const MAX_BOARD_DIMENSION = 40;

    /**
     * @param  array<int, array{position: int, prompt: string, answer: string, crossword_direction?: string|null, crossword_row?: int|null, crossword_column?: int|null}>  $questions
     * @return array{
     *     rows: int,
     *     columns: int,
     *     entries: array<int, array{position: int, direction: string, row: int, column: int, prompt: string, number: int, cells: array<int, string>}>,
     *     cells: array<int, array{key: string, row: int, column: int, numbers: array<int, int>, across_position: int|null, down_position: int|null}>
     * }
     */
    public function generate(array $questions): array
    {
        if ($questions === []) {
            throw new InvalidArgumentException('Level TTS ini belum memiliki soal.');
        }

        usort($questions, fn (array $first, array $second): int => $first['position'] <=> $second['position']);

        $entries = [];
        $occupiedCells = [];

        foreach ($questions as $question) {
            $position = (int) $question['position'];
            $direction = $question['crossword_direction'] ?? null;
            $row = $question['crossword_row'] ?? null;
            $column = $question['crossword_column'] ?? null;

            if (
                ! in_array($direction, ['across', 'down'], true)
                || ! is_numeric($row)
                || ! is_numeric($column)
                || (int) $row < 1
                || (int) $row > self::MAX_BOARD_DIMENSION
                || (int) $column < 1
                || (int) $column > self::MAX_BOARD_DIMENSION
            ) {
                throw new InvalidArgumentException("Pengaturan arah, baris, dan kolom untuk soal TTS nomor {$position} belum lengkap atau tidak valid.");
            }

            $letters = $this->answerLetters((string) $question['answer'], $position);
            $row = (int) $row - 1;
            $column = (int) $column - 1;
            $entryCells = [];

            foreach ($letters as $index => $letter) {
                $cellRow = $row + ($direction === 'down' ? $index : 0);
                $cellColumn = $column + ($direction === 'across' ? $index : 0);

                if ($cellRow >= self::MAX_BOARD_DIMENSION || $cellColumn >= self::MAX_BOARD_DIMENSION) {
                    throw new InvalidArgumentException("Jawaban soal TTS nomor {$position} melebihi ukuran papan 40 × 40.");
                }

                $key = $cellRow.':'.$cellColumn;

                if (isset($occupiedCells[$key])) {
                    $existingCell = $occupiedCells[$key];

                    if ($existingCell['letter'] !== $letter) {
                        throw new InvalidArgumentException("Persilangan soal nomor {$position} dan {$existingCell['positions'][0]} tidak cocok. Periksa huruf jawaban serta koordinat di admin.");
                    }

                    if (isset($existingCell['directions'][$direction])) {
                        throw new InvalidArgumentException("Soal TTS nomor {$position} bertumpuk searah dengan soal nomor {$existingCell['positions'][0]}.");
                    }

                    $occupiedCells[$key]['directions'][$direction] = $position;
                    $occupiedCells[$key]['positions'][] = $position;
                } else {
                    $occupiedCells[$key] = [
                        'letter' => $letter,
                        'directions' => [$direction => $position],
                        'positions' => [$position],
                    ];
                }

                $entryCells[] = $key;
            }

            $entries[] = [
                'position' => $position,
                'direction' => $direction,
                'row' => $row,
                'column' => $column,
                'prompt' => (string) $question['prompt'],
                'letters' => $letters,
                'cells' => $entryCells,
            ];
        }

        return $this->buildBoard($entries);
    }

    /**
     * @param  array<int, array{position: int, prompt: string, answer: string}>  $questions
     * @return array{
     *     rows: int,
     *     columns: int,
     *     entries: array<int, array{position: int, direction: string, row: int, column: int, prompt: string, number: int, cells: array<int, string>}>,
     *     cells: array<int, array{key: string, row: int, column: int, numbers: array<int, int>, across_position: int|null, down_position: int|null}>
     * }
     */
    public function generateAutomatic(array $questions): array
    {
        $entries = array_map(function (array $question): array {
            return [
                'position' => (int) $question['position'],
                'prompt' => (string) $question['prompt'],
                'letters' => $this->answerLetters((string) $question['answer'], (int) $question['position']),
                'direction' => 'across',
                'row' => 0,
                'column' => 0,
            ];
        }, $questions);

        usort($entries, fn (array $first, array $second): int => count($second['letters']) <=> count($first['letters'])
            ?: $first['position'] <=> $second['position']);

        $firstEntry = array_shift($entries);

        if ($firstEntry === null) {
            throw new InvalidArgumentException('Level TTS ini belum memiliki soal.');
        }

        $placedEntries = [$firstEntry];

        foreach ($entries as $entry) {
            $candidates = $this->findAutomaticCandidates($entry, $placedEntries);

            if ($candidates !== []) {
                usort($candidates, fn (array $first, array $second): int => $second['intersections'] <=> $first['intersections']
                    ?: $first['row'] <=> $second['row']
                    ?: $first['column'] <=> $second['column']);
                $entry = $candidates[0];
                unset($entry['intersections']);
            } else {
                $entry['direction'] = 'across';
                $entry['row'] = max(array_map(
                    fn (array $placedEntry): int => $placedEntry['row'] + ($placedEntry['direction'] === 'down' ? count($placedEntry['letters']) - 1 : 0),
                    $placedEntries,
                )) + 2;
                $entry['column'] = 0;
            }

            $placedEntries[] = $entry;
        }

        return $this->buildBoard($placedEntries);
    }

    /**
     * Build a visual preview even when the manual crossword layout contains conflicts.
     *
     * @param  array<int, array{position: int, prompt: string, answer: string, crossword_direction?: string|null, crossword_row?: int|null, crossword_column?: int|null}>  $questions
     * @return array{
     *     rows: int,
     *     columns: int,
     *     entries: array<int, array{position: int, direction: string, row: int, column: int, prompt: string, number: int, cells: array<int, string>}>,
     *     cells: array<int, array{key: string, row: int, column: int, numbers: array<int, int>, across_position: int|null, down_position: int|null, preview_letters: array<int, string>, has_conflict: bool}>,
     *     issues: array<int, string>
     * }
     */
    public function generatePreview(array $questions): array
    {
        if ($questions === []) {
            return [
                'rows' => 1,
                'columns' => 1,
                'entries' => [],
                'cells' => [],
                'issues' => ['Level TTS ini belum memiliki soal.'],
            ];
        }

        usort($questions, fn (array $first, array $second): int => (int) $first['position'] <=> (int) $second['position']);

        $entries = [];
        $issues = [];
        $occupiedCells = [];

        foreach ($questions as $question) {
            $position = (int) $question['position'];
            $direction = $question['crossword_direction'] ?? null;
            $row = $question['crossword_row'] ?? null;
            $column = $question['crossword_column'] ?? null;

            if (
                ! in_array($direction, ['across', 'down'], true)
                || ! is_numeric($row)
                || ! is_numeric($column)
                || (int) $row < 1
                || (int) $row > self::MAX_BOARD_DIMENSION
                || (int) $column < 1
                || (int) $column > self::MAX_BOARD_DIMENSION
            ) {
                $issues[] = "Soal nomor {$position}: arah, baris, atau kolom belum lengkap atau tidak valid.";

                continue;
            }

            try {
                $letters = $this->answerLetters((string) $question['answer'], $position);
            } catch (InvalidArgumentException $exception) {
                $issues[] = $exception->getMessage();

                continue;
            }

            $rawRow = (int) $row - 1;
            $rawColumn = (int) $column - 1;
            $entryCells = [];

            foreach ($letters as $index => $letter) {
                $cellRow = $rawRow + ($direction === 'down' ? $index : 0);
                $cellColumn = $rawColumn + ($direction === 'across' ? $index : 0);

                if ($cellRow >= self::MAX_BOARD_DIMENSION || $cellColumn >= self::MAX_BOARD_DIMENSION) {
                    $issues[] = "Jawaban soal nomor {$position} melebihi ukuran papan 40 × 40.";

                    continue;
                }

                $key = $cellRow.':'.$cellColumn;
                $entryCells[] = $key;

                if (! isset($occupiedCells[$key])) {
                    $occupiedCells[$key] = [
                        'letters' => [],
                        'directions' => [],
                        'positions' => [],
                        'has_conflict' => false,
                    ];
                }

                if (! in_array($letter, $occupiedCells[$key]['letters'], true)) {
                    $occupiedCells[$key]['letters'][] = $letter;
                }

                if (isset($occupiedCells[$key]['directions'][$direction])) {
                    $issues[] = "Soal nomor {$position} bertumpuk searah dengan soal nomor {$occupiedCells[$key]['directions'][$direction]}.";
                    $occupiedCells[$key]['has_conflict'] = true;
                } else {
                    $occupiedCells[$key]['directions'][$direction] = $position;
                }

                if (! in_array($position, $occupiedCells[$key]['positions'], true)) {
                    $occupiedCells[$key]['positions'][] = $position;
                }
            }

            if ($entryCells === []) {
                continue;
            }

            $entries[] = [
                'position' => $position,
                'direction' => $direction,
                'row' => $rawRow,
                'column' => $rawColumn,
                'prompt' => (string) $question['prompt'],
                'letters' => $letters,
                'cells' => $entryCells,
            ];
        }

        foreach ($occupiedCells as $key => $occupiedCell) {
            if (count($occupiedCell['letters']) > 1) {
                $positions = implode(' dan ', array_map('strval', $occupiedCell['positions']));
                $issues[] = "Persilangan soal nomor {$positions} memiliki huruf yang tidak cocok.";
                $occupiedCells[$key]['has_conflict'] = true;
            }
        }

        $issues = array_values(array_unique($issues));

        if ($entries === []) {
            return [
                'rows' => 1,
                'columns' => 1,
                'entries' => [],
                'cells' => [],
                'issues' => $issues,
            ];
        }

        $rows = [];
        $columns = [];

        foreach ($entries as $entry) {
            foreach ($entry['cells'] as $rawKey) {
                [$row, $column] = array_map('intval', explode(':', $rawKey));
                $rows[] = $row;
                $columns[] = $column;
            }
        }

        $rowOffset = min($rows);
        $columnOffset = min($columns);
        $boardCells = [];
        $boardEntries = [];

        foreach ($entries as $entry) {
            $row = $entry['row'] - $rowOffset;
            $column = $entry['column'] - $columnOffset;
            $entryCells = [];

            foreach ($entry['letters'] as $index => $letter) {
                $cellRow = $row + ($entry['direction'] === 'down' ? $index : 0);
                $cellColumn = $column + ($entry['direction'] === 'across' ? $index : 0);
                $key = $cellRow.':'.$cellColumn;

                if (! in_array($key, $entryCells, true)) {
                    $entryCells[] = $key;
                }

                $cell = $boardCells[$key] ?? [
                    'key' => $key,
                    'row' => $cellRow,
                    'column' => $cellColumn,
                    'numbers' => [],
                    'across_position' => null,
                    'down_position' => null,
                    'preview_letters' => [],
                    'has_conflict' => false,
                ];
                $cell[$entry['direction'].'_position'] = $entry['position'];

                if ($index === 0) {
                    $cell['numbers'][] = $entry['position'];
                }

                $boardCells[$key] = $cell;
            }

            $boardEntries[] = [
                'position' => $entry['position'],
                'direction' => $entry['direction'],
                'row' => $row,
                'column' => $column,
                'prompt' => $entry['prompt'],
                'number' => $entry['position'],
                'cells' => $entryCells,
            ];
        }

        foreach ($boardCells as $key => &$cell) {
            $rawKey = null;

            foreach ($occupiedCells as $occupiedKey => $occupiedCell) {
                [$rawRow, $rawColumn] = array_map('intval', explode(':', $occupiedKey));
                if ($rawRow - $rowOffset === $cell['row'] && $rawColumn - $columnOffset === $cell['column']) {
                    $rawKey = $occupiedKey;
                    break;
                }
            }

            $letters = $rawKey !== null ? $occupiedCells[$rawKey]['letters'] : [];
            sort($letters);
            sort($cell['numbers']);
            $cell['preview_letters'] = array_values($letters);
            $cell['has_conflict'] = count($letters) > 1
                || ($rawKey !== null && $occupiedCells[$rawKey]['has_conflict']);
        }

        unset($cell);

        usort($boardCells, fn (array $first, array $second): int => $first['row'] <=> $second['row']
            ?: $first['column'] <=> $second['column']);
        usort($boardEntries, fn (array $first, array $second): int => $first['number'] <=> $second['number']);

        return [
            'rows' => max($rows) - $rowOffset + 1,
            'columns' => max($columns) - $columnOffset + 1,
            'entries' => array_values($boardEntries),
            'cells' => array_values($boardCells),
            'issues' => $issues,
        ];
    }

    /**
     * @param  array{position: int, prompt: string, letters: array<int, string>, direction: string, row: int, column: int}  $entry
     * @param  array<int, array{position: int, prompt: string, letters: array<int, string>, direction: string, row: int, column: int}>  $placedEntries
     * @return array<int, array{position: int, prompt: string, letters: array<int, string>, direction: string, row: int, column: int, intersections: int}>
     */
    private function findAutomaticCandidates(array $entry, array $placedEntries): array
    {
        $candidates = [];
        $occupiedCells = [];
        foreach ($placedEntries as $placedEntry) {
            foreach ($placedEntry['letters'] as $index => $letter) {
                $row = $placedEntry['row'] + ($placedEntry['direction'] === 'down' ? $index : 0);
                $column = $placedEntry['column'] + ($placedEntry['direction'] === 'across' ? $index : 0);
                $key = $row.':'.$column;

                if (! isset($occupiedCells[$key])) {
                    $occupiedCells[$key] = [
                        'letter' => $letter,
                        'directions' => [$placedEntry['direction']],
                    ];

                    continue;
                }

                if (! in_array($placedEntry['direction'], $occupiedCells[$key]['directions'], true)) {
                    $occupiedCells[$key]['directions'][] = $placedEntry['direction'];
                }
            }
        }

        foreach ($placedEntries as $placedEntry) {
            $direction = $placedEntry['direction'] === 'across' ? 'down' : 'across';

            foreach ($placedEntry['letters'] as $placedIndex => $placedLetter) {
                foreach ($entry['letters'] as $entryIndex => $entryLetter) {
                    if ($placedLetter !== $entryLetter) {
                        continue;
                    }

                    $candidate = $entry;
                    $candidate['direction'] = $direction;
                    $candidate['row'] = $direction === 'down'
                        ? $placedEntry['row'] - $entryIndex
                        : $placedEntry['row'] + $placedIndex;
                    $candidate['column'] = $direction === 'down'
                        ? $placedEntry['column'] + $placedIndex
                        : $placedEntry['column'] - $entryIndex;
                    $intersections = 0;
                    $isValid = true;

                    foreach ($candidate['letters'] as $index => $letter) {
                        $row = $candidate['row'] + ($direction === 'down' ? $index : 0);
                        $column = $candidate['column'] + ($direction === 'across' ? $index : 0);
                        $key = $row.':'.$column;

                        if (isset($occupiedCells[$key])) {
                            if (
                                $occupiedCells[$key]['letter'] !== $letter
                                || in_array($direction, $occupiedCells[$key]['directions'], true)
                            ) {
                                $isValid = false;
                                break;
                            }

                            $intersections++;

                            continue;
                        }

                        $adjacentCells = $direction === 'across'
                            ? [($row - 1).':'.$column, ($row + 1).':'.$column]
                            : [$row.':'.($column - 1), $row.':'.($column + 1)];

                        foreach ($adjacentCells as $adjacentCell) {
                            if (isset($occupiedCells[$adjacentCell])) {
                                $isValid = false;
                                break 2;
                            }
                        }
                    }

                    $startCell = $direction === 'across'
                        ? $candidate['row'].':'.($candidate['column'] - 1)
                        : ($candidate['row'] - 1).':'.$candidate['column'];
                    $endIndex = count($candidate['letters']);
                    $endCell = $direction === 'across'
                        ? $candidate['row'].':'.($candidate['column'] + $endIndex)
                        : ($candidate['row'] + $endIndex).':'.$candidate['column'];

                    if (
                        ! $isValid
                        || $intersections === 0
                        || isset($occupiedCells[$startCell])
                        || isset($occupiedCells[$endCell])
                    ) {
                        continue;
                    }

                    $candidate['intersections'] = $intersections;
                    $candidates[] = $candidate;
                }
            }
        }

        return $candidates;
    }

    /**
     * @param  array<int, array{position: int, prompt: string, letters: array<int, string>, direction: string, row: int, column: int, cells?: array<int, string>}>  $entries
     * @return array{
     *     rows: int,
     *     columns: int,
     *     entries: array<int, array{position: int, direction: string, row: int, column: int, prompt: string, number: int, cells: array<int, string>}>,
     *     cells: array<int, array{key: string, row: int, column: int, numbers: array<int, int>, across_position: int|null, down_position: int|null}>
     * }
     */
    private function buildBoard(array $entries): array
    {
        $rows = [];
        $columns = [];

        foreach ($entries as $entry) {
            $lastIndex = count($entry['letters']) - 1;
            $rows[] = $entry['row'];
            $rows[] = $entry['row'] + ($entry['direction'] === 'down' ? $lastIndex : 0);
            $columns[] = $entry['column'];
            $columns[] = $entry['column'] + ($entry['direction'] === 'across' ? $lastIndex : 0);
        }

        $rowOffset = min($rows);
        $columnOffset = min($columns);
        $boardCells = [];
        $boardEntries = [];

        foreach ($entries as $entry) {
            $row = $entry['row'] - $rowOffset;
            $column = $entry['column'] - $columnOffset;
            $entryCells = [];

            foreach ($entry['letters'] as $index => $letter) {
                $cellRow = $row + ($entry['direction'] === 'down' ? $index : 0);
                $cellColumn = $column + ($entry['direction'] === 'across' ? $index : 0);
                $key = $cellRow.':'.$cellColumn;
                $cell = $boardCells[$key] ?? [
                    'key' => $key,
                    'row' => $cellRow,
                    'column' => $cellColumn,
                    'numbers' => [],
                    'across_position' => null,
                    'down_position' => null,
                ];
                $cell[$entry['direction'].'_position'] = $entry['position'];

                if ($index === 0) {
                    $cell['numbers'][] = $entry['position'];
                }

                $boardCells[$key] = $cell;
                $entryCells[] = $key;
            }

            $boardEntries[] = [
                'position' => $entry['position'],
                'direction' => $entry['direction'],
                'row' => $row,
                'column' => $column,
                'prompt' => $entry['prompt'],
                'number' => $entry['position'],
                'cells' => $entryCells,
            ];
        }

        foreach ($boardCells as &$cell) {
            sort($cell['numbers']);
        }

        unset($cell);

        usort($boardCells, fn (array $first, array $second): int => $first['row'] <=> $second['row']
            ?: $first['column'] <=> $second['column']);
        usort($boardEntries, fn (array $first, array $second): int => $first['number'] <=> $second['number']);

        return [
            'rows' => max($rows) - $rowOffset + 1,
            'columns' => max($columns) - $columnOffset + 1,
            'entries' => array_values($boardEntries),
            'cells' => array_values($boardCells),
        ];
    }

    /**
     * @return array<int, string>
     */
    private function answerLetters(string $answer, int $position): array
    {
        $normalizedAnswer = preg_replace('/[^\p{L}\p{N}]/u', '', mb_strtoupper($answer)) ?? '';
        $letters = preg_split('//u', $normalizedAnswer, -1, PREG_SPLIT_NO_EMPTY);

        if ($letters === false || $letters === []) {
            throw new InvalidArgumentException("Jawaban soal TTS nomor {$position} harus memiliki minimal satu huruf atau angka.");
        }

        return $letters;
    }
}
