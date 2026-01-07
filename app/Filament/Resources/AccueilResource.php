<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccueilResource\Pages;
use App\Models\Accueil;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\Concerns\Translatable;

class AccueilResource extends Resource
{
    
    protected static ?string $model = Accueil::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Accueil';
    protected static ?string $pluralLabel = 'Accueil';
    protected static ?string $navigationGroup = 'Pages du site';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Slider de la page d’accueil')
                    ->description('Images avec texte superposé (overlay)')
                    ->schema([

                Forms\Components\Repeater::make('slides')
                    ->label('Slides')
                    ->reorderable()
                    ->collapsible()
                    ->columnSpanFull()
                     ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Image')
                            ->image()
                            ->directory('home/slides')
                             ->required(),
                        Forms\Components\TextInput::make('title')
                            ->label('Titre')
                            ->maxLength(150)
                            ->required(),
                        Forms\Components\Textarea::make('subtitle')
                            ->label('Sous-titre')
                            ->rows(3)
                            ->maxLength(300),
                        Forms\Components\TextInput::make('button_text')
                            ->label('Texte du bouton')
                            ->maxLength(50),
                        Forms\Components\TextInput::make('button_link')
                            ->label('Lien du bouton')
                            ->url()
                            ->placeholder('/a-propos'),
                            ])
                            ->addActionLabel('Ajouter un slide')
                            ->minItems(1)
                            ->maxItems(6),
                    ]),
            ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
               ImageColumn::make('slides')
                ->label('Aperçu')
                ->disk('public')
                ->getStateUsing(fn ($record) => $record->slides[0]['image'] ?? null),
            TextColumn::make('slides_count')
                ->label('Nombre de slides')
                ->getStateUsing(fn ($record) => is_array($record->slides) ? count($record->slides) : 0)
                ->badge(),
            TextColumn::make('updated_at')
                ->label('Dernière mise à jour')
                ->dateTime(),
                
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]); 
    }
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAccueils::route('/'),
            'edit' => Pages\EditAccueil::route('/{record}/edit'),
        ];
    }
    
}
