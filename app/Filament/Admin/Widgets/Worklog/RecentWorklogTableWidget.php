<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets\Worklog;

use App\Enums\WorklogStatus;
use App\Models\WorklogEntry;
use App\Filament\Admin\Concerns\OnlyAdminCanViewWidget;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentWorklogTableWidget extends BaseWidget
{
    use OnlyAdminCanViewWidget;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Recent Worklogs')
            ->query(
                WorklogEntry::query()
                    ->with('employee')
                    ->orderByDesc('work_date')
            )
            ->columns([
                Tables\Columns\TextColumn::make('employee.name')
                    ->label('Employee')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Activity')
                    ->limit(40)
                    ->searchable(),
                Tables\Columns\TextColumn::make('activity_type')
                    ->badge()
                    ->formatStateUsing(fn ($state) => filled($state) ? str($state->value)->headline() : null),
                Tables\Columns\TextColumn::make('duration_minutes')
                    ->label('Duration')
                    ->formatStateUsing(fn ($state) => filled($state) ? "{$state} mnt" : '-'),
                Tables\Columns\TextColumn::make('status')
                    ->badge(),
                Tables\Columns\TextColumn::make('work_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
            ])
            ->defaultSort('work_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(
                        collect(WorklogStatus::cases())->mapWithKeys(fn (WorklogStatus $status) => [$status->value => $status->getLabel()])->toArray()
                    )
                    ->label('Status'),
            ])
            ->emptyStateHeading('No worklog entries found');
    }
}
