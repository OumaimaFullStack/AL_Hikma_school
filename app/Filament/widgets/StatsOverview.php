<?php

namespace App\Filament\Widgets;

use App\Models\Actualite;
use App\Models\Galerie;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        //Total des actualités et des galeries par mois
        return [
            Stat::make("Total  Actualites",Actualite::count()),
            Stat::make("total Galeries",Galerie::count())
        ];
    }
}
