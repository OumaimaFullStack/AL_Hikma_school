<?php

namespace App\Filament\Widgets;

use App\Models\Actualite;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;



class ChartsOverview extends ChartWidget
{
    protected static ?string $heading = 'Actualites crées par mois';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        //Actualités crées par mois
            $ActualiteperMonth=Actualite::select(
                DB::raw('MONTH(created_at)as mois'),
                DB::raw('COUNT(*)as total')
            )
                ->groupBy('mois')
                ->orderBy('mois')
                ->pluck('total','mois');
            $labels = ['Jan', 'Fév', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
             $data = [];
            foreach (range(1, 12) as $m) {
               $data[] = $ActualiteperMonth[$m] ?? 0;
            }
            return[
            'datasets'=>[
                [
                    'label'=>'Actualités crées',
                    'data'=>$data,
                    'backgroundColor' => '#e29609ff',
                ],
              
            ],
              'labels'=>$labels
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
