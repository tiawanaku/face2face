<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LoanHistoryResource\Pages;
use App\Models\Loan;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class LoanHistoryResource extends Resource
{
    protected static ?string $model = Loan::class;

    protected static ?string $navigationLabel = 'Créditos Finalizados';
    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
    protected static ?string $navigationGroup = 'Reportes';

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                Loan::query()->where('estado', 'finalizado')
            )
            ->columns([
                TextColumn::make('client.nombre')
                    ->label('Cliente'),

                TextColumn::make('client.ci')
                    ->label('CI'),

                TextColumn::make('total_pagar')
                    ->label('Total Pagado')
                    ->money('BOB'),

                TextColumn::make('updated_at')
                    ->label('Fecha cierre')
                    ->date(),
            ])
            ->actions([])      // solo lectura
            ->bulkActions([]); // sin acciones masivas
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLoanHistories::route('/'),
        ];
    }
}
