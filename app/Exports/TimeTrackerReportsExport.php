<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\TimeEntry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TimeTrackerReportsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    use Exportable;

    protected array $filters = [];

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection(): Collection
    {
        $rows = [];

        foreach ($this->buildQuery()->get() as $entry) {
            $rows[] = $this->map($entry);
        }

        return collect($rows);
    }

    public function buildQuery(): Builder
    {
        $type = $this->filters['type'] ?? null;

        $query = TimeEntry::with(['user', 'project.team']);

        if ($type === 'activity_team') {
            if (! empty($this->filters['selected_team_id'])) {
                $teamId = (int) $this->filters['selected_team_id'];
                $userIds = \DB::table('team_user')->where('team_id', $teamId)->pluck('user_id')->toArray();
                $query->whereIn('user_id', $userIds);
            }

            if (! empty($this->filters['selected_user_id'])) {
                $query->where('user_id', (int) $this->filters['selected_user_id']);
            }

            if (! empty($this->filters['search'])) {
                $search = $this->filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', '%'.$search.'%')
                        ->orWhereHas('project', fn ($pq) => $pq->where('name', 'like', '%'.$search.'%'))
                        ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', '%'.$search.'%'));
                });
            }
        } elseif ($type === 'activity_monitor') {
            $query->where('approval_status', 'approved');

            if (! empty($this->filters['selected_user_id'])) {
                $query->where('user_id', (int) $this->filters['selected_user_id']);
            }

            if (! empty($this->filters['selected_department_id'])) {
                $dept = (int) $this->filters['selected_department_id'];
                $query->whereHas('user', fn ($q) => $q->where('master_department_id', $dept));
            }

            if (! empty($this->filters['search'])) {
                $search = $this->filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', '%'.$search.'%')
                        ->orWhereHas('project', fn ($pq) => $pq->where('name', 'like', '%'.$search.'%'));
                });
            }
        }

        return $query->orderBy('date', 'desc');
    }

    public function map($entry): array
    {
        $startDate = optional($entry->start_time)?->toDateString() ?? '—';
        $startTime = optional($entry->start_time)?->format('H:i:s') ?? '—';
        $endDate = optional($entry->end_time)?->toDateString() ?? '—';
        $endTime = optional($entry->end_time)?->format('H:i:s') ?? '—';

        return [
            $entry->id,
            $entry->project?->team?->name ?? '—',
            $entry->user?->name ?? '—',
            $entry->project?->name ?? '—',
            $entry->description ?? '—',
            $startDate,
            $startTime,
            $endDate,
            $endTime,
            $this->formatDuration($entry->duration ?? 0),
            $entry->is_billable ? 'yes' : 'no',
            $entry->is_overtime ? 'yes' : 'no',
            $entry->approval_status ?? '—',
            optional($entry->date)?->toDateString() ?? '—',
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Team',
            'User',
            'Project',
            'Description',
            'Start Date',
            'Start Time',
            'End Date',
            'End Time',
            'Duration (HH:MM:SS)',
            'Billable',
            'Overtime',
            'Approval Status',
            'Entry Date',
        ];
    }

    private function formatDuration(int $seconds): string
    {
        $seconds = max(0, $seconds);
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
    }
}
