<?php
namespace App\Models;

use App\Enums\ActivityType;
use App\Enums\WorklogStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorklogEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'work_date', 'start_time', 'end_time', 
        'duration_minutes', 'activity_type', 'project_id', 
        'description', 'status'
    ];

    protected $casts = [
        'work_date' => 'date',
        'start_time' => 'datetime:H:i:s',
        'end_time' => 'datetime:H:i:s',
        'status' => WorklogStatus::class,
        'activity_type' => ActivityType::class,
    ];
}