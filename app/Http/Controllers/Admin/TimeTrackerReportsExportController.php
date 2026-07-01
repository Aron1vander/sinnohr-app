<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\TimeTrackerReportsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class TimeTrackerReportsExportController extends Controller
{
    public function export()
    {
        $filters = [
            'type' => request()->query('type'),
            'selected_team_id' => request()->query('selected_team_id'),
            'selected_user_id' => request()->query('selected_user_id'),
            'selected_department_id' => request()->query('selected_department_id'),
            'search' => request()->query('search'),
            'show_all_users' => request()->query('show_all_users'),
        ];

        $type = $filters['type'] ?? 'export';
        $filename = match ($type) {
            'activity_team' => 'activity-team.xlsx',
            'activity_monitor' => 'activity-monitor.xlsx',
            default => 'time-entries.xlsx',
        };

        return Excel::download(new TimeTrackerReportsExport($filters), $filename, \Maatwebsite\Excel\Excel::XLSX);
    }
}
