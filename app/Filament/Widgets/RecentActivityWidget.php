<?php

namespace App\Filament\Widgets;

use App\Models\PropertyNote;
use Filament\Widgets\Widget;

class RecentActivityWidget extends Widget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 1;

    protected string $view = 'filament.widgets.recent-activity';

    protected function getViewData(): array
    {
        $recentNotes = PropertyNote::with(['property', 'user'])
            ->latest()
            ->limit(8)
            ->get();

        return [
            'recentNotes' => $recentNotes,
        ];
    }
}
