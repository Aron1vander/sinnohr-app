<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages\TimeTracker;

use App\Filament\Admin\Concerns\RegistersAdminNavigation;
use App\Filament\Admin\Navigation\AdminNavigation;
use App\Livewire\LiveTimeTracker;
use App\Models\MasterDepartment;
use App\Models\TimeEntry;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;
use Livewire\WithPagination;
use BackedEnum;
use UnitEnum;

class DepartmentMonitor extends Page
{
    use RegistersAdminNavigation, WithPagination;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static string|UnitEnum|null $navigationGroup = AdminNavigation::GROUP_TIME_TRACKER;

    protected static ?string $slug = 'time-tracker/department-monitor';

    protected static ?string $title = 'Department Monitor';

    protected string $view = 'filament.admin.pages.time-tracker.department-monitor';

    public ?int $selectedDepartmentId = null;

    public string $search = '';

    public string $sortColumn = 'start_time';

    public string $sortDirection = 'desc';

    public int $perPage = 10;

    public const DEPARTMENTS = [
        'Application Development',
        'Application Innovation',
        'Cloud & DevOps Services',
        'Commercial',
        'DCS',
        'Finance & Accounting',
        'General',
        'Human Capital',
        'Human Capital Management',
        'Infrastructure',
        'IT Managed Services',
        'Marketing',
        'Operations',
        'Pronto',
        'Pronto Xi',
        'Solution Architect',
    ];

    public function mount(): void
    {
        $deptId = request()->query('department');

        if ($deptId !== null && $deptId !== '' && $deptId !== '0') {
            $this->selectedDepartmentId = (int) $deptId;
        }

        if ($this->selectedDepartmentId === null && ! auth()->user()?->isAdmin()) {
            $managed = $this->getManagedDepartmentIds();
            if (count($managed) === 1) {
                $this->selectedDepartmentId = $managed[0];
            }
        }
    }

    public function getTitle(): string|Htmlable
    {
        return 'Department Monitor';
    }

    public function getBreadcrumb(): string
    {
        return 'Department Monitor';
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedDepartmentId(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['start_time', 'end_time'], true)) {
            return;
        }

        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    public function getListeners(): array
    {
        return [
            'sortBy' => 'sortBy',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_excel')
                ->label('Export Excel')
                ->url(route('admin.time-tracker.reports.export', [
                    'type' => 'activity_monitor',
                    'selected_department_id' => $this->selectedDepartmentId,
                    'search' => $this->search,
                ]))
                ->openUrlInNewTab(),
        ];
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && MasterDepartment::where('manager_id', $user->id)->exists();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function getManagedDepartmentIds(): array
    {
        return MasterDepartment::query()
            ->where('manager_id', auth()->id())
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();
    }

    public function getDepartments(): Collection
    {
        $ids = $this->getManagedDepartmentIds();

        return MasterDepartment::with('manager')
            ->whereIn('id', $ids ?: [0])
            ->orderBy('name')
            ->get();
    }

    public function getAvailableDepartmentIds(): array
    {
        return User::query()
            ->whereNotNull('master_department_id')
            ->pluck('master_department_id')
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->toArray();
    }

    public function getEntries()
    {
        $query = TimeEntry::with(['user.department.manager', 'project'])
            ->where('approval_status', 'approved');

        if ($this->selectedDepartmentId !== null && $this->selectedDepartmentId !== 0 && $this->selectedDepartmentId !== '') {
            $query->whereHas('user', function ($q) {
                $q->where('master_department_id', $this->selectedDepartmentId);
            });
        } else {
            $deptIds = $this->getManagedDepartmentIds();
            if (! empty($deptIds)) {
                $query->whereHas('user', function ($q) use ($deptIds) {
                    $q->whereIn('master_department_id', $deptIds);
                });
            }
        }

        if (! empty($this->search)) {
            $query->where(function ($q) {
                $q->where('description', 'like', '%'.$this->search.'%')
                    ->orWhereHas('project', function ($pq) {
                        $pq->where('name', 'like', '%'.$this->search.'%');
                    })
                    ->orWhereHas('user', function ($uq) {
                        $uq->where('name', 'like', '%'.$this->search.'%');
                    });
            });
        }

        return $query->orderBy($this->sortColumn, $this->sortDirection)
            ->paginate($this->perPage);
    }

    public function canReviewOvertime(?TimeEntry $entry): bool
    {
        if ($entry === null || ! $entry->is_overtime || ($entry->approval_status ?? 'approved') !== 'pending') {
            return false;
        }

        $user = auth()->user();

        if (! $user instanceof User || $entry->user_id === $user->id) {
            return false;
        }

        $deptId = $entry->user?->master_department_id ?? null;

        if ($deptId === null) {
            return false;
        }

        return MasterDepartment::whereKey($deptId)
            ->where('manager_id', $user->id)
            ->exists();
    }

    public function approveOvertime(int $entryId): void
    {
        $entry = TimeEntry::with('user', 'project')->find($entryId);

        if (! $this->canReviewOvertime($entry)) {
            return;
        }

        $entry->update(['approval_status' => 'approved']);
        $this->sendOvertimeStatusNotification($entry, 'approved');

        \Filament\Notifications\Notification::make()
            ->success()
            ->title('Overtime Approved')
            ->send();
    }

    public function rejectOvertime(int $entryId): void
    {
        $entry = TimeEntry::with('user', 'project')->find($entryId);

        if (! $this->canReviewOvertime($entry)) {
            return;
        }

        $entry->update(['approval_status' => 'rejected']);
        $this->sendOvertimeStatusNotification($entry, 'rejected');

        \Filament\Notifications\Notification::make()
            ->success()
            ->title('Overtime Rejected')
            ->send();
    }

    private function sendOvertimeStatusNotification(TimeEntry $entry, string $status): void
    {
        if ($entry->user === null) {
            return;
        }

        $entry->user->notify(new \App\Notifications\OvertimeApprovalStatusNotification($entry, $status));

        \Filament\Notifications\Events\DatabaseNotificationsSent::dispatch($entry->user);
    }

    public static function formatDuration(int $seconds): string
    {
        return LiveTimeTracker::formatDuration($seconds);
    }
}
