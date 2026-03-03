<?php

namespace App\Filament\Widgets;

use App\Models\Document;
use App\Models\Location;
use App\Models\Property;
use App\Models\RentalInvoice;
use App\Models\Tenant;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalProperties = Property::count();
        $inBeheer = Property::where('status', 'in_beheer')->count();
        $uitBeheer = Property::where('status', 'uit_beheer')->count();
        $totalTenants = Tenant::count();
        $totalLocations = Location::count();
        $totalDocuments = Document::count();

        $totalRent = RentalInvoice::sum('rent_amount');
        $totalServiceCosts = RentalInvoice::sum('service_costs');
        $totalMonthlyIncome = $totalRent + $totalServiceCosts;

        return [
            Stat::make('Totaal panden', $totalProperties)
                ->description($inBeheer . ' in beheer, ' . $uitBeheer . ' uit beheer')
                ->descriptionIcon(Heroicon::OutlinedHomeModern)
                ->color('primary')
                ->icon(Heroicon::OutlinedHomeModern),

            Stat::make('Huurders', $totalTenants)
                ->description('Actieve huurders')
                ->descriptionIcon(Heroicon::OutlinedUser)
                ->color('success')
                ->icon(Heroicon::OutlinedUserGroup),

            Stat::make('Locaties', $totalLocations)
                ->description('Steden / gebieden')
                ->descriptionIcon(Heroicon::OutlinedMapPin)
                ->color('info')
                ->icon(Heroicon::OutlinedMapPin),

            Stat::make('Maandelijkse inkomsten', '€ ' . number_format($totalMonthlyIncome, 2, ',', '.'))
                ->description('Huur + servicekosten')
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('success')
                ->icon(Heroicon::OutlinedCurrencyEuro),

            Stat::make('Documenten', $totalDocuments)
                ->description('Opgeslagen bestanden')
                ->descriptionIcon(Heroicon::OutlinedFolderOpen)
                ->color('warning')
                ->icon(Heroicon::OutlinedDocumentText),

            Stat::make('In beheer', $totalProperties > 0 ? round(($inBeheer / $totalProperties) * 100) . '%' : '0%')
                ->description($inBeheer . ' van ' . $totalProperties . ' panden')
                ->descriptionIcon(Heroicon::OutlinedCheckCircle)
                ->color($inBeheer === $totalProperties ? 'success' : 'warning')
                ->icon(Heroicon::OutlinedChartBar),
        ];
    }
}
