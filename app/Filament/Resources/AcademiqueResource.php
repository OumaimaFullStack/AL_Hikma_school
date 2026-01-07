<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AcademiqueResource\Pages;
use App\Filament\Resources\AcademiqueResource\RelationManagers;
use App\Models\Academique;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;


class AcademiqueResource extends Resource
{
   
    protected static ?string $model = Academique::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('titre')
                ->required()
                ->maxLength(180),
                Select::make('niveau')
                ->required()
                ->options([
                    'maternelle'=>'Maternelle',
                    'primaire'=>'Primaire',
                    'college'=>'Collège',
                    'lycee'=>'Lycée'
                ])
                ->searchable(),
                FileUpload::make('images')
                ->disk('public')
                ->directory('academiques')
                ->image()
                ->multiple(),
                RichEditor::make('description'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('titre')->searchable(),
                TextColumn::make('niveau')
                ->formatStateUsing(fn ($state) => ucfirst($state)),
                ImageColumn::make('images')
                ->disk('public')
                ->stacked(),
                TextColumn::make('description')
                ->limit(50)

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
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(),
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
            'index' => Pages\ListAcademiques::route('/'),
            'create' => Pages\CreateAcademique::route('/create'),
            'edit' => Pages\EditAcademique::route('/{record}/edit'),
        ];
    }   
}
