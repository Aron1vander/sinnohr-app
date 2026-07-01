<?php

declare(strict_types=1);

namespace App\Filament\Admin\Concerns;

use App\Models\User;

trait OnlyAdminCanViewWidget
{
    public static function canView(): bool
    {
        $user = auth()->user();

<<<<<<< HEAD
        return $user instanceof User && $user->isAdmin();
=======
        return $user instanceof User && ($user->isAdmin() || $user->isUser());
>>>>>>> main
    }
}
