<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Recruitments\Configuration\Pages;

use App\Filament\Admin\Resources\ConfigurationEntries\Pages\EditConfigurationEntry;
<<<<<<< HEAD

class EditRecruitmentEmploymentType extends EditConfigurationEntry
{
    protected static string $resource = \App\Filament\Admin\Resources\Recruitments\Configuration\RecruitmentEmploymentTypeResource::class;
=======
use App\Filament\Admin\Resources\Recruitments\Configuration\RecruitmentEmploymentTypeResource;

class EditRecruitmentEmploymentType extends EditConfigurationEntry
{
    protected static string $resource = RecruitmentEmploymentTypeResource::class;
>>>>>>> main
}
