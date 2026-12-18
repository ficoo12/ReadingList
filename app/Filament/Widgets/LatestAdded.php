<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestAdded extends TableWidget
{
    protected static ?string $heading = 'Latest added books';
    protected int | string | array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Book::query()->latest()->limit(3))->paginated(false)
            ->columns([
               TextColumn::make('title'),
               TextColumn::make('author'),
               TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                'want_to_read' => 'gray',
                'reading' => 'warning',
                'read' => 'success',
            }),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
