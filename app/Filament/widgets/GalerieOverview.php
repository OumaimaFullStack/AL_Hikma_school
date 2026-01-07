<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Galerie;
use Illuminate\Support\Facades\DB;

class GalerieOverview extends ChartWidget
{
    protected static ?string $heading = 'Chart';
    protected static ?int $sort = 3;


    protected function getData(): array
    {
        $galeriepermonth=Galerie::select(
            DB::raw('MONTH(created_at)as mois'),
            DB::raw('COUNT(*) as Total')
        )
            ->groupBy('mois')
            ->orderBy('mois')
            ->pluck('Total','mois');
        $labels = ['Jan', 'Fév', 'Mars', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
        $data=[];
        foreach(range (1,12)as $m){
            $data[]=$galeriepermonth[$m] ?? 0;
        }
        return [
            'datasets'=>[
                [
                'label'=>'Galerie ajouté par mois ',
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
