<?php

namespace App\Filament\Resources\DoctorTimeOffResource\Pages;

use App\Filament\Resources\DoctorTimeOffResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDoctorTimeOff extends EditRecord
{
    protected static string $resource = DoctorTimeOffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
