<?php

namespace App\Filament\Resources\AcademiqueResource\Pages;

use App\Filament\Resources\AcademiqueResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Concerns\Translatable;
use Filament\Actions\LocaleSwitcher;
class CreateAcademique extends CreateRecord
{
    protected static string $resource = AcademiqueResource::class;
     
}
