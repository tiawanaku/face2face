<?php

namespace App\Filament\Resources\RecaudoResource\Pages;

use App\Filament\Resources\RecaudoResource;
use Filament\Resources\Pages\ListRecords;

class ListRecaudos extends ListRecords
{
    protected static string $resource = RecaudoResource::class;

    /**
     * 🔑 Clave única por fila (fecha del recaudo)
     */
    public function getTableRecordKey($record)
    {
        return (string) $record->fecha;
    }
}
