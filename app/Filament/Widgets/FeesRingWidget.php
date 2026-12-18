<?php

namespace App\Filament\Widgets;

use App\Services\Analytics\AnalyticsService;
use App\Support\Analytics\AnalyticsDateRange;
use Filament\Widgets\Widget;

class FeesRingWidget extends Widget
{
    protected string $view = 'filament.gym.fees-ring';

    protected static ?int $sort = -36;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = ['default' => 1, 'md' => 2];

    public static function canView(): bool
    {
        return auth()->user()?->can('ViewAny:Invoice') ?? false;
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $totals = app(AnalyticsService::class)
            ->invoiceStatusTotals(AnalyticsDateRange::fromFilters(['period' => 'month']));
        $billed = $totals['paid'] + $totals['outstanding'];
        $start = 0.0;
        $parts = [];

        foreach ([
            'paid' => [$totals['paid'], 'var(--c1)'],
            'due' => [max(0, $totals['outstanding'] - $totals['overdue']), 'var(--c5)'],
            'overdue' => [$totals['overdue'], 'var(--coral)'],
        ] as $key => [$amount, $colour]) {
            $share = $billed > 0 ? $amount / $billed * 100 : 0;
            $parts[] = ['key' => $key, 'amount' => $amount, 'colour' => $colour, 'share' => $share, 'start' => $start];
            $start += $share;
        }

        return ['billed' => $billed, 'parts' => $parts];
    }
}
