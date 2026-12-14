<?php

namespace App\Filament\Resources\GameLevelResource\Pages;

use App\Filament\Resources\GameLevelResource;
use App\Support\CrosswordGenerator;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\View\View;

class EditGameLevel extends EditRecord
{
    protected static string $resource = GameLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('preview_crossword')
                ->label('Pratinjau papan TTS')
                ->icon('heroicon-o-eye')
                ->color('gray')
                ->visible(fn (): bool => $this->getRecord()->mode === 'tts')
                ->modalHeading('Pratinjau papan TTS')
                ->modalWidth('5xl')
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Tutup')
                ->modalContent(function (): View {
                    $questions = $this->getRecord()->questions->map(fn ($question): array => [
                        'position' => $question->position,
                        'prompt' => $question->prompt,
                        'answer' => $question->answer,
                        'crossword_direction' => $question->crossword_direction,
                        'crossword_row' => $question->crossword_row,
                        'crossword_column' => $question->crossword_column,
                    ])->all();

                    return view('filament.game-level-crossword-preview', [
                        'preview' => (new CrosswordGenerator)->generatePreview($questions),
                        'level' => $this->getRecord(),
                    ]);
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
