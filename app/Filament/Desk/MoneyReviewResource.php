<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MoneyReviewResource\Pages;
use App\Models\MoneyReview;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MoneyReviewResource extends Resource
{
    protected static ?string $model = MoneyReview::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Friday';

    protected static ?string $modelLabel = 'Weekly Money Review';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('week_of')->label('Week of'),
                Forms\Components\Textarea::make('surprised')->label('Surprised by')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('cut_next')->label('Cut next')->required()->maxLength(180),
                Forms\Components\TextInput::make('week_total')->label('Week total')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_of')->label('Week of')->date()->sortable(),
                Tables\Columns\TextColumn::make('surprised')->label('Surprised by')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('cut_next')->label('Cut next')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('week_total')->label('Week total')->searchable()->sortable(),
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
