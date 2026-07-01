<?php

declare(strict_types=1);

namespace App\Filament\User\Pages\TimeTracker;

use App\Filament\Admin\Pages\TimeTracker\ActivityTeam as AdminActivityTeam;
use App\Models\Project;
use App\Models\Team;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ActivityTeam extends AdminActivityTeam
{
    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'time-tracker/activity-team';

    protected static ?string $title = 'Activity Team';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && (
            $user->isAdmin() ||
            $user->isUser() ||
            Team::where('leader_id', $user->id)
                ->where('leader_status', 'accepted')
                ->exists()
        );
    }

    /**
     * Override for portal: team leaders see their team members.
     */
    private function getScopeUserIds(): array
    {
        $user = auth()->user();

        $teamIds = Team::where('leader_id', $user->id)
            ->where('leader_status', 'accepted')
            ->pluck('id');

        if ($teamIds->isNotEmpty()) {
            $memberIds = DB::table('team_user')
                ->whereIn('team_id', $teamIds)
                ->pluck('user_id')
                ->unique()
                ->push($user->id)
                ->unique()
                ->values()
                ->toArray();

            return $memberIds;
        }

        if ($user->isAdmin()) {
            return User::pluck('id')->toArray();
        }

        return [$user->id];
    }

    /**
     * Override for portal: regular users see only their own entries.
     */
    private function getScopeProjectIds(): array
    {
        $user = auth()->user();

        // Admins see all projects
        if ($user->isAdmin()) {
            return Project::pluck('id')->toArray();
        }

        // Regular users and team leaders see all available projects
        return Project::pluck('id')->toArray();
    }

    /**
     * Override for portal: regular users see all their own time entries.
     */
    public function getEntries()
    {
        $user = auth()->user();
        $memberIds = $this->getScopeUserIds();

        // For regular users, show all their entries regardless of project
        if ($user->isUser() && ! $user->isAdmin() && count($memberIds) === 1 && in_array($user->id, $memberIds)) {
            $query = TimeEntry::with(['user', 'project'])
                ->where('user_id', $user->id);
        } else {
            // For admins and team leaders, use standard filtering
            $projectIds = $this->getScopeProjectIds();

            $query = TimeEntry::with(['user', 'project'])
                ->whereIn('user_id', $memberIds)
                ->whereIn('project_id', $projectIds);
        }

        if ($this->selectedUserId !== null && $this->selectedUserId !== 0 && $this->selectedUserId !== '') {
            $query->where('user_id', $this->selectedUserId);
        }

        if ($this->selectedTeamId !== null && $this->selectedTeamId !== 0 && $this->selectedTeamId !== '') {
            $teamMemberIds = DB::table('team_user')
                ->where('team_id', $this->selectedTeamId)
                ->pluck('user_id');

            $query->whereIn('user_id', $teamMemberIds);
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
}
