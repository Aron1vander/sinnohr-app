<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets\Worklog;

use App\Enums\WorklogStatus;
use App\Models\WorklogEntry;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RecentWorklogTableWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    
    // Listen event dari Header Widget agar tabel otomatis refresh saat STOP timer ditekan
    protected $listeners = ['worklog-saved' => '$refresh'];

    public function table(Table $table): Table
    {
        return $table
            ->heading('Timesheet & Aktivitas')
            ->query(
                WorklogEntry::query()
                    // ⬇️ LOGIKA VISIBILITAS BRD / FSD ⬇️
                    ->where(function (Builder $query) {
                        $userId = auth()->id();

                        // 1. Selalu tampilkan worklog milik diri sendiri
                        $query->where('employee_id', $userId)

                              // 2. ATAU tampilkan worklog orang lain JIKA user ini adalah 'Admin' di proyek tersebut
                              ->orWhere(function (Builder $subQuery) use ($userId) {
                                  $subQuery->whereNotNull('project_id')
                                      ->whereExists(function ($existsQuery) use ($userId) {
                                          $existsQuery->select(DB::raw(1))
                                              ->from('employee_project_member')
                                              ->join('employee_project', 'employee_project_member.employee_project_id', '=', 'employee_project.id')
                                              ->whereColumn('employee_project.id', 'worklog_entries.project_id')
                                              ->where('employee_project_member.employee_information_id', $userId)
                                              ->where('employee_project_member.role', 'admin');
                                      });
                              });
                    })
                    ->latest('work_date')
                    ->latest('start_time')
            )
            ->columns([
                Tables\Columns\TextColumn::make('description')->label('Activity'),
                Tables\Columns\TextColumn::make('employee.name')
                    ->label('Team Member')
                    // Hanya tampilkan nama member jika yang melihat adalah Admin (bukan data miliknya sendiri)
                    ->visible(fn () => true), // Sesuaikan jika ingin di-hide untuk user biasa
                Tables\Columns\TextColumn::make('project.name')->label('Project')->badge(),
                Tables\Columns\TextColumn::make('duration_minutes')
                    ->label('Duration')
                    ->formatStateUsing(fn ($state) => floor($state / 60) . 'h ' . ($state % 60) . 'm'),
                Tables\Columns\TextColumn::make('status')
                    ->badge(),
            ])
            ->actions([
                // (Action Submit & Edit tetap sama seperti sebelumnya)
                Action::make('submit')
                    ->label('Submit')
                    ->button()
                    ->visible(fn (WorklogEntry $record) => $record->status === WorklogStatus::Draft && $record->employee_id === auth()->id())
                    ->action(fn (WorklogEntry $record) => $record->update(['status' => WorklogStatus::Submitted])),
            ]);
    }
}