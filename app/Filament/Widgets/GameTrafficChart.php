<?php

namespace App\Filament\Widgets;

use App\Models\GameAttempt;
use Filament\Widgets\ChartWidget;

class GameTrafficChart extends ChartWidget
{
    protected static ?string $heading = 'Aktivitas permainan (7 hari)';

    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $startDate = now()->subDays(6)->startOfDay();
        $dailyAttempts = GameAttempt::query()
            ->where('started_at', '>=', $startDate)
            ->selectRaw('DATE(started_at) as activity_date, COUNT(*) as total')
            ->groupBy('activity_date')
            ->pluck('total', 'activity_date');
        $dates = collect(range(0, 6))
            ->map(fn (int $daysAgo) => $startDate->copy()->addDays($daysAgo));

        return [
            'datasets' => [
                [
                    'label' => 'Permainan dimulai',
                    'data' => $dates->map(fn ($date): int => (int) $dailyAttempts->get($date->toDateString(), 0))->all(),
                ],
            ],
            'labels' => $dates->map(fn ($date): string => $date->format('d M'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
