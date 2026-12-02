<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PackItemResource\Pages;
use App\Models\PackItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PackItemResource extends Resource
{
    protected static ?string $model = PackItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'Pack';

    protected static ?string $modelLabel = 'Packing List';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('trip')->label('Trip')->required()->maxLength(180),
                Forms\Components\TextInput::make('item')->label('Item')->required()->maxLength(180),
                Forms\Components\Select::make('bag')->label('Bag')->options(['cabin' => 'Cabin', 'checked' => 'Checked', 'day' => 'Day'])->required(),
                Forms\Components\Toggle::make('packed')->label('Packed'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('trip')->label('Trip')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('item')->label('Item')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bag')->label('Bag')->badge()->searchable(),
                Tables\Columns\IconColumn::make('packed')->label('Packed')->boolean(),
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
