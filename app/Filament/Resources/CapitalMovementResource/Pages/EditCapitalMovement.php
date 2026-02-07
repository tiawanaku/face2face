<?php

namespace App\Filament\Resources\CapitalMovementResource\Pages;

use App\Filament\Resources\CapitalMovementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCapitalMovement extends EditRecord
{
    protected static string $resource = CapitalMovementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
