<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalerieResource\Pages;
use App\Models\Galerie;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;


class GalerieResource extends Resource
{
    
    protected static ?string $model = Galerie::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
     
    return $form->schema([
        TextInput::make('titre')
            ->required()
            ->maxLength(150),

        Select::make('type')
            ->required()
            ->options([
                'image' => 'Image',
                'video' => 'Video',
            ])
            ->live(), 

        FileUpload::make('images')
            ->visible(fn ($get) => $get('type') === 'image')
            ->multiple()
            ->disk('public')
            ->directory('galeries')
            ->image()
            ->nullable(),

        TextInput::make('video_url')
            ->label('URL Vidéo')
            ->url()
            ->visible(fn ($get) => $get('type') === 'video')
            ->nullable(),

        RichEditor::make('description')
            ->nullable()
            ->columnSpanFull(),
    ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('titre')
                ->searchable(),
               ImageColumn::make('images')
    ->disk('public')
    ->getStateUsing(fn ($record) => $record->type === 'image'
        ? ($record->images[0] ?? null)
        : null
    ),

TextColumn::make('video_url')
    ->label('Vidéo')
    ->getStateUsing(fn ($record) => $record->type === 'video'
        ? $record->video_url
        : null
    )
    ->url(fn ($state) => $state)
    ->openUrlInNewTab()
    ->limit(30),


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
            'index' => Pages\ListGaleries::route('/'),
            'create' => Pages\CreateGalerie::route('/create'),
            'edit' => Pages\EditGalerie::route('/{record}/edit'),
        ];
    }  
     
}
