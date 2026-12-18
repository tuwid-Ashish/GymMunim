<?php

namespace App\Filament\Widgets\Analytics;

use App\Models\Invoice;
use App\Services\Analytics\AnalyticsService;
use App\Support\Analytics\AnalyticsDateRange;
use App\Support\Filament\AuthorizesFinancialWidget;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Bar chart showing the top-performing plans by collected amount.
 */
class TopPlansByCollectedBarChartWidget extends ChartWidget
{
    use AuthorizesFinancialWidget;
    use InteractsWithPageFilters;

    protected static function financialModels(): array
    {
        return [Invoice::class];
    }

    protected static ?int $sort = -37;

    protected ?string $maxHeight = '320px';

    /**
     * @var int | string | array<string, int | null>
     */
    protected int|string|array $columnSpan = [
        'default' => 1,
        'md' => 1,
    ];

    protected function getType(): string
    {
        return 'bar';
    }

    public function getHeading(): string|Htmlable|null
    {
        return __('app.widgets.top_plans_collected');
    }

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $range = AnalyticsDateRange::fromFilters($this->pageFilters);

        $rows = app(AnalyticsService::class)
            ->topPlansByCollected($range, 7);

        $labels = $rows->pluck('plan_name')->values()->all();
        $values = $rows->pluck('collected')->values()->all();

        return [
            'datasets' => [
                [
                    'label' => __('app.analytics.collected'),
                    'data' => $values,
                    'backgroundColor' => ['#7FA80F', '#8B6BF5', '#E0661A', '#0FA3A3', '#B08C00', '#E5689F'],
                    'borderRadius' => 12,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
