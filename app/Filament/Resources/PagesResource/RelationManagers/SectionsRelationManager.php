<?php

namespace App\Filament\Resources\PagesResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class SectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sections';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->maxLength(150)
                    ->nullable(),
                 RichEditor::make('content')
                 ->nullable()
                ->columnSpanFull(),
                Select::make('type')
                ->required()
                ->options([
                  'image' => 'Image',
                 'video' => 'Video',
                ])
                ->live()
                ->nullable(), 
                Select::make('layout_type')
                ->label('Disposition')
                ->options([
                    'image_left' => 'Image à gauche / Texte à droite',
                    'image_right' => 'Image à droite / Texte à gauche',
                    ])
                    ->default('image_left')
                    ->required(),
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
                TextInput::make('sort_order')
                ->numeric(),
            ]);

    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('sections')
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('content')
                ->limit(50),
                TextColumn::make('layout_type')
                ->label('Disposition')
                ->badge()
                ->formatStateUsing(fn ($state) => match ($state) {
                    'image_left' => 'Image gauche',
                    'image_right' => 'Image droite',
                    default => $state,
                })
                ->sortable(),
                ImageColumn::make('images')
                ->disk('public')
                ->getStateUsing(fn ($record) => $record->type === 'image'? ($record->images[0] ?? null): null
            ),
            TextColumn::make('video_url')
            ->label('Vidéo')
            ->getStateUsing(fn ($record) => $record->type === 'video'? $record->video_url: null
            )
            ->url(fn ($state) => $state)
            ->openUrlInNewTab()
            ->limit(30),
            TextColumn::make('sort_order')->sortable()     
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\LocaleSwitcher::make(),
                Tables\Actions\CreateAction::make(),   
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
}
