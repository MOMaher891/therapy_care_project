<?php

namespace App\Filament\Resources\SessionPlanResource\Pages;

use App\Filament\Resources\SessionPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSessionPlan extends EditRecord
{
    protected static string $resource = SessionPlanResource::class;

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
