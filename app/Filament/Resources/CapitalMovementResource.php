<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CapitalMovementResource\Pages;
use App\Filament\Resources\CapitalMovementResource\RelationManagers;
use App\Models\CapitalMovement;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CapitalMovementResource extends Resource
{
    protected static ?string $model = CapitalMovement::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('tipo')
                ->options([
                    'ingreso' => 'Ingreso',
                    'egreso' => 'Egreso',
                ])
                ->required(),

            TextInput::make('monto')->numeric()->required(),
            Textarea::make('descripcion'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCapitalMovements::route('/'),
            'create' => Pages\CreateCapitalMovement::route('/create'),
            'edit' => Pages\EditCapitalMovement::route('/{record}/edit'),
        ];
    }
}