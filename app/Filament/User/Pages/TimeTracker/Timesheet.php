<?php

declare(strict_types=1);

namespace App\Filament\User\Pages\TimeTracker;

use App\Filament\Admin\Pages\TimeTracker\Timesheet as AdminTimesheet;
use App\Models\User;

class Timesheet extends AdminTimesheet
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'time-tracker/timesheet';

    protected static ?string $title = 'Timesheet';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && ($user->isAdmin() || $user->isUser());
    }
}
