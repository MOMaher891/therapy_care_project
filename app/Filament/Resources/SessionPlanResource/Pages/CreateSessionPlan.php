<?php

namespace App\Filament\Resources\SessionPlanResource\Pages;

use App\Filament\Resources\SessionPlanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSessionPlan extends CreateRecord
{
    protected static string $resource = SessionPlanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
