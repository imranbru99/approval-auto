<?php

namespace App\Filament\Books;

use App\Filament\Books\ApprovalAutoCrewResource\Pages;
use App\Models\ApprovalAutoCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ApprovalAutoCrewResource extends Resource
{
    protected static ?string $model = ApprovalAutoCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Amsterdam';

    protected static ?string $modelLabel = 'Crew · Amsterdam';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('badge_code')->label('Badge')->required()->maxLength(180),
                Forms\Components\Select::make('shift_name')->label('Shift')->options(['open' => 'Open', 'mid' => 'Mid', 'close' => 'Close', 'night' => 'Night'])->required(),
                Forms\Components\TextInput::make('hourly_rate')->label('Hourly rate')->numeric(),
                Forms\Components\DatePicker::make('hired_on')->label('Hired'),
                Forms\Components\Toggle::make('active_crew')->label('Active'),
                Forms\Components\DatePicker::make('review_on')->label('Review'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('badge_code')->label('Badge')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shift_name')->label('Shift')->badge()->searchable(),
                Tables\Columns\TextColumn::make('hourly_rate')->label('Hourly rate')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hired_on')->label('Hired')->date()->sortable(),
                Tables\Columns\IconColumn::make('active_crew')->label('Active')->boolean(),
                Tables\Columns\TextColumn::make('review_on')->label('Review')->date()->sortable(),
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
