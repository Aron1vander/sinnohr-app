<?php

declare(strict_types=1);

namespace App\Filament\User\Widgets\Worklog;

use App\Enums\ActivityType;
use App\Enums\WorklogStatus;
use App\Models\WorklogEntry;
use Filament\Widgets\Widget;
use Filament\Notifications\Notification;
use Illuminate\Support\Carbon;

class WorklogHeaderWidget extends Widget
{
    protected string $view = 'filament.user.widgets.worklog-header-widget'; 
    protected int | string | array $columnSpan = 'full';

    // Properti Form Inline (Clockify Style)
    public ?string $description = null;
    public ?string $project_id = null;
    public ?string $activity_type = 'project';
    public bool $is_billable = false;

    public function getActiveTimerProperty(): ?WorklogEntry
    {
        return WorklogEntry::query()
            ->where('employee_id', auth()->id())
            ->whereNotNull('start_time')
            ->whereNull('end_time')
            ->first();
    }

    public function startTimer(): void
    {
        // Validasi wajib isi project jika tipe aktivitas adalah Project (Sesuai FSD/PRD)
        if ($this->activity_type === ActivityType::Project->value && empty($this->project_id)) {
            Notification::make()->title('Project harus diisi!')->danger()->send();
            return;
        }

        if (empty($this->description)) {
            Notification::make()->title('Deskripsi aktivitas tidak boleh kosong!')->warning()->send();
            return;
        }

      WorklogEntry::create([
            'employee_id' => auth()->id(),
            'work_date' => today(),
            'start_time' => now(),
            'description' => $this->description,
            'project_id' => $this->project_id,
            'activity_type' => $this->activity_type,
            'status' => WorklogStatus::Draft, 
        ]);

        Notification::make()->title('Timer dimulai')->success()->send();
    }

   public function stopTimer(): void
    {
        $timer = $this->activeTimer;
        
        if ($timer) {
            $endTime = now();
            $duration = Carbon::parse($timer->start_time)->diffInMinutes($endTime);

            $duration = max(1, $duration); 

            $timer->update([
                'end_time' => $endTime,
                'duration_minutes' => $duration,
            ]);

            // Hapus is_billable dari reset form
            $this->reset(['description', 'project_id']);
            Notification::make()->title('Worklog tersimpan! ('.$duration.' menit)')->success()->send();
            
            $this->dispatch('worklog-saved'); 
        }
    }
}