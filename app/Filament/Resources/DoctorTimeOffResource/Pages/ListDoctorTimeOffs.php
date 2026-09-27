<?php

namespace App\Filament\Resources\DoctorTimeOffResource\Pages;

use App\Filament\Resources\DoctorTimeOffResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDoctorTimeOffs extends ListRecords
{
    protected static string $resource = DoctorTimeOffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة إجازة / استثناء جديد'),
        ];
    }
}
