<?php

namespace App\Filament\Books;

use App\Filament\Books\RoomInventoryCashResource\Pages;
use App\Models\RoomInventoryCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RoomInventoryCashResource extends Resource
{
    protected static ?string $model = RoomInventoryCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Harbormill';

    protected static ?string $modelLabel = 'Money · Harbormill';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('money_title')->label('Money record')->required()->maxLength(180),
                Forms\Components\DatePicker::make('issued_on')->label('Issued'),
                Forms\Components\Select::make('method_name')->label('Method')->options(['cash' => 'Cash', 'card' => 'Card', 'transfer' => 'Transfer', 'credit' => 'Credit'])->required(),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
                Forms\Components\Toggle::make('approved_flag')->label('Approved'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('money_title')->label('Money record')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('issued_on')->label('Issued')->date()->sortable(),
                Tables\Columns\TextColumn::make('method_name')->label('Method')->badge()->searchable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('approved_flag')->label('Approved')->boolean(),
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
