<?php

namespace App\Filament\Widgets;

use App\Models\GameAttempt;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TrafficOverview extends BaseWidget
{
    protected ?string $heading = 'Ringkasan trafik';

    protected function getStats(): array
    {
        return [
            Stat::make('Total akun', User::query()->count())
                ->description('Akun pemain terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
            Stat::make('Permainan hari ini', GameAttempt::query()->whereDate('started_at', today())->count())
                ->description('Sesi permainan dimulai')
                ->descriptionIcon('heroicon-m-play')
                ->color('success'),
            Stat::make('Pemain aktif 7 hari', GameAttempt::query()
                ->whereNotNull('user_id')
                ->where('started_at', '>=', now()->subDays(7))
                ->distinct('user_id')
                ->count('user_id'))
                ->description('Pemain unik')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
        ];
    }
}
