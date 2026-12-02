<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FranchiseUnitResource\Pages;
use App\Models\FranchiseUnit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FranchiseUnitResource extends Resource
{
    protected static ?string $model = FranchiseUnit::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationLabel = 'Franchise';

    protected static ?string $modelLabel = 'Franchise Tools';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('unit')->label('Unit')->required()->maxLength(180),
                Forms\Components\TextInput::make('owner')->label('Owner')->required()->maxLength(180),
                Forms\Components\TextInput::make('fee')->label('Fee')->numeric(),
                Forms\Components\DatePicker::make('last_audit')->label('Last audit'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('unit')->label('Unit')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('owner')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fee')->label('Fee')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_audit')->label('Last audit')->date()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
