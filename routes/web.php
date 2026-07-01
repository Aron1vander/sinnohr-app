<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/login');
<<<<<<< HEAD
=======

Route::get('/admin/time-tracker/reports/export', [\App\Http\Controllers\Admin\TimeTrackerReportsExportController::class, 'export'])
	->name('admin.time-tracker.reports.export');
>>>>>>> main
