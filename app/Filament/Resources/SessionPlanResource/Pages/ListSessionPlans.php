<?php

namespace App\Filament\Resources\SessionPlanResource\Pages;

use App\Filament\Resources\SessionPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSessionPlans extends ListRecords
{
    protected static string $resource = SessionPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('إضافة خطة / سعر جديد')
                ->icon('heroicon-m-plus-circle'),
        ];
    }
}
