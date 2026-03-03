<?php

namespace App\Filament\Resources\Properties\Pages;

use App\Filament\Resources\Properties\PropertyResource;
use App\Models\Property;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\View\View;

class ListProperties extends ListRecords
{
    protected static string $resource = PropertyResource::class;

    protected string $view = 'filament.resources.properties.pages.list-properties';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nieuw pand'),
        ];
    }

    public function getGroupedProperties(): array
    {
        $properties = Property::with('location')
            ->orderByRaw("FIELD(status, 'in_beheer', 'uit_beheer')")
            ->orderBy('street')
            ->get();

        return $properties->groupBy(fn ($property) => $property->location?->name ?? 'Geen locatie')->toArray();
    }
}
