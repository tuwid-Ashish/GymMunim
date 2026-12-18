<?php

namespace App\Filament\Widgets;

use App\Services\Analytics\AnalyticsService;
use App\Support\Analytics\AnalyticsDateRange;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\Widget;

/** Money collected per plan in the selected period, as rounded bars. */
class PlanBarsWidget extends Widget
{
    use InteractsWithPageFilters;

    protected string $view = 'filament.gym.plan-bars';

    protected static ?int $sort = -37;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = ['default' => 1, 'md' => 2];

    public static function canView(): bool
    {
        return auth()->user()?->can('ViewAny:Invoice') ?? false;
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        // Six bars, one per chart colour.
        $plans = app(AnalyticsService::class)
            ->topPlansByCollected(AnalyticsDateRange::fromFilters($this->pageFilters), 6)
            ->values();

        return [
            'plans' => $plans,
            'max' => max(1, (float) $plans->max('collected')),
        ];
    }
}
