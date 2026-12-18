<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Support\AppConfig;
use Carbon\CarbonImmutable;
use Filament\Widgets\Widget;

class BusyHoursWidget extends Widget
{
    protected string $view = 'filament.gym.busy-hours';

    protected static ?int $sort = -35;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->can('ViewAny:Attendance') ?? false;
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $timezone = AppConfig::timezone();
        $monday = CarbonImmutable::now($timezone)->startOfWeek();
        $counts = [];

        Attendance::query()
            ->whereDate('visited_on', '>=', CarbonImmutable::now($timezone)->subDays(27)->toDateString())
            ->select(['id', 'checked_in_at'])
            ->lazyById(2000)
            ->each(function (Attendance $visit) use (&$counts, $timezone): void {
                $at = $visit->checked_in_at->copy()->timezone($timezone);
                $counts[$at->dayOfWeekIso][$at->hour] = ($counts[$at->dayOfWeekIso][$at->hour] ?? 0) + 1;
            });

        $hoursSeen = collect($counts)->flatMap(fn (array $day): array => array_keys($day));
        $hours = range(min(5, $hoursSeen->min() ?? 5), max(22, $hoursSeen->max() ?? 22));

        return [
            'counts' => $counts,
            'hours' => $hours,
            'max' => max(1, (int) collect($counts)->map(fn (array $day): int => max($day))->max()),
            'days' => collect(range(1, 7))->mapWithKeys(fn (int $day): array => [$day => $monday->addDays($day - 1)->translatedFormat('D')]),
        ];
    }
}
