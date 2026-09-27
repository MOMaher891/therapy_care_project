<?php

namespace App\Filament\Resources\DoctorTimeOffResource\Pages;

use App\Filament\Resources\DoctorTimeOffResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDoctorTimeOff extends CreateRecord
{
    protected static string $resource = DoctorTimeOffResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
