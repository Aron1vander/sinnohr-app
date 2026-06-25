<?php

namespace App\Enums;

enum ActivityType: string
{
    case Project = 'project';
    case Support = 'support';
    case Learning = 'learning';
    case Assessment = 'assessment';
    case Enhancement = 'enhancement';
    case InternalAdmin = 'internal_admin';
}