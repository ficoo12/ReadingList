<?php

namespace App\Filament\Widgets;

use App\Enums\BookStatus;
use App\Models\Book;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ListStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total books 📚', Book::count())
            ->description('All books on your list')
            ->color('gray'),
            Stat::make('Reading 📖', Book::where('status', BookStatus::Reading->value)->count())
            ->description('Currently reading')
            ->color('info')->extraAttributes(['class' => 'stat-reading']),
            Stat::make('Want to read 📋', Book::where('status', BookStatus::WantToRead->value)->count())->description('Books that you are planning on reading')->color('primary')->extraAttributes(['class' => 'stat-want-to-read']),
            Stat::make('Read ✅', Book::where('status', BookStatus::Read->value)->count())->description('Books that you read!')->color('success')->extraAttributes(['class' => 'stat-read']),
        ];
    }
}
