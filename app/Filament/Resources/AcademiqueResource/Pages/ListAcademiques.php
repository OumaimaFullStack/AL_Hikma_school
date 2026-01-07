<?php

namespace App\Filament\Resources\AcademiqueResource\Pages;

use App\Filament\Resources\AcademiqueResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
class ListAcademiques extends ListRecords
{
    
    protected static string $resource = AcademiqueResource::class;

    protected function getHeaderActions(): array
    {
       
        return [
           
            Actions\CreateAction::make(),
            
        ];
    }
}
