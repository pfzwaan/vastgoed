<?php

namespace App\Filament\Widgets;

use App\Models\Location;
use Filament\Widgets\Widget;

class PropertiesPerLocationWidget extends Widget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 1;

    protected string $view = 'filament.widgets.properties-per-location';

    protected function getViewData(): array
    {
        $locations = Location::withCount([
            'properties',
            'properties as in_beheer_count' => function ($query) {
                $query->where('status', 'in_beheer');
            },
            'properties as uit_beheer_count' => function ($query) {
                $query->where('status', 'uit_beheer');
            },
        ])->orderByDesc('properties_count')->get();

        return [
            'locations' => $locations,
        ];
    }
}
