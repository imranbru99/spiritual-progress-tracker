<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PathWeekResource\Pages;
use App\Models\PathWeek;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PathWeekResource extends Resource
{
    protected static ?string $model = PathWeek::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Progress';

    protected static ?string $modelLabel = 'Spiritual Progress Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('week_label')->label('Week')->required()->maxLength(180),
                Forms\Components\DatePicker::make('week_of')->label('Week of'),
                Forms\Components\TextInput::make('tradition')->label('Tradition')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\TextInput::make('obstacle')->label('Obstacle')->required()->maxLength(180),
                Forms\Components\Toggle::make('kept')->label('Kept the aim'),
                Forms\Components\Textarea::make('review')->label('Review')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_label')->label('Week')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('week_of')->label('Week of')->date()->sortable(),
                Tables\Columns\TextColumn::make('tradition')->label('Tradition')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('obstacle')->label('Obstacle')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('kept')->label('Kept the aim')->boolean(),
                Tables\Columns\TextColumn::make('review')->label('Review')->limit(40)->toggleable(),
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
