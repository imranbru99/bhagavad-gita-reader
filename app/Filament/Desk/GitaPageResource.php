<?php

namespace App\Filament\Desk;

use App\Filament\Desk\GitaPageResource\Pages;
use App\Models\GitaPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GitaPageResource extends Resource
{
    protected static ?string $model = GitaPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Gita';

    protected static ?string $modelLabel = 'Bhagavad Gita Reader';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('verse_ref')->label('Chapter and verse')->required()->maxLength(180),
                Forms\Components\DatePicker::make('read_on')->label('Read'),
                Forms\Components\TextInput::make('commentary')->label('Commentary')->required()->maxLength(180),
                Forms\Components\TextInput::make('kept_line')->label('Line to keep')->required()->maxLength(180),
                Forms\Components\Select::make('language')->label('Language')->options(['sanskrit' => 'Sanskrit', 'hindi' => 'Hindi', 'english' => 'English', 'tamil' => 'Tamil'])->required(),
                Forms\Components\Toggle::make('taught')->label('Will teach'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('verse_ref')->label('Chapter and verse')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('read_on')->label('Read')->date()->sortable(),
                Tables\Columns\TextColumn::make('commentary')->label('Commentary')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kept_line')->label('Line to keep')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('language')->label('Language')->badge()->searchable(),
                Tables\Columns\IconColumn::make('taught')->label('Will teach')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
