<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PagesResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use App\Filament\Resources\PagesResource\RelationManagers;
use Filament\Tables\Table;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\Concerns\Translatable;

class PagesResource extends Resource
{
    
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                ->required()
                ->maxLength(180),
                TextInput::make('slug')
                ->required()
                ->maxLength(200)
                ->unique(ignoreRecord:true),
                TextArea::make('content')
                ->nullable(),
                TextInput::make('meta_seo_title')
                ->nullable()
                ->maxLength(180),
                Toggle::make('is_published')
                 ->default(false),
                Select::make('parent_id')
                ->label('Page parente')
                ->relationship('parent', 'title')
                ->searchable()
                ->preload()
                ->nullable(),
                TextInput::make('order')
                ->numeric(),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable(),
                TextColumn::make('slug'),
                TextColumn::make('is_published'),
                TextColumn::make('order')->sortable()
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
        RelationManagers\SectionsRelationManager::class,
    ];
}

    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePages::route('/create'),
            'edit' => Pages\EditPages::route('/{record}/edit'),
        ];
    } 
      
}
