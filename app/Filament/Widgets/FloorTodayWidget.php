<?php

namespace App\Filament\Widgets;

use App\Enums\Status;
use App\Filament\Resources\Attendances\AttendanceResource;
use App\Filament\Resources\Invoices\InvoiceResource;
use App\Filament\Resources\Subscriptions\SubscriptionResource;
use App\Helpers\Helpers;
use App\Models\Attendance;
use App\Models\Invoice;
use App\Models\Subscription;
use App\Support\AppConfig;
use Carbon\CarbonImmutable;
use Filament\Widgets\Widget;

/**
 * Today at the gym: check-ins stacked as plates hour by hour, and what needs attention.
 */
class FloorTodayWidget extends Widget
{
    protected string $view = 'filament.gym.floor-today';

    protected static ?int $sort = -50;

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    private const MAX_PLATES = 8;

    public static function canView(): bool
    {
        return auth()->user()?->can('ViewAny:Attendance') ?? false;
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $timezone = AppConfig::timezone();
        $now = CarbonImmutable::now($timezone);

        $byHour = Attendance::query()
            ->whereDate('visited_on', $now->toDateString())
            ->get(['checked_in_at'])
            ->countBy(fn (Attendance $visit): int => $visit->checked_in_at->copy()->timezone($timezone)->hour);

        $perPlate = max(1, (int) ceil(($byHour->max() ?? 0) / self::MAX_PLATES));
        $first = min(5, $byHour->keys()->min() ?? 5);
        $last = max(22, $byHour->keys()->max() ?? 22);

        $hours = collect(range($first, $last))->map(function (int $hour) use ($byHour, $perPlate, $now): array {
            $count = (int) $byHour->get($hour, 0);
            $plates = (int) ceil($count / $perPlate);

            return [
                'label' => CarbonImmutable::createFromTime($hour)->format('g a'),
                'count' => $count,
                'plates' => $plates,
                'load' => match (true) {
                    $plates >= 7 => 'peak',
                    $plates >= 4 => 'busy',
                    default => 'quiet',
                },
                'now' => $hour === $now->hour,
            ];
        });

        return [
            'total' => $byHour->sum(),
            'hours' => $hours,
            'perPlate' => $perPlate,
            'date' => $now->translatedFormat('l, j F'),
            'attention' => $this->attention($now),
        ];
    }

    /** @return array<int, array{tone: string, value: string, label: string, url: string}> */
    private function attention(CarbonImmutable $now): array
    {
        $items = [];
        $user = auth()->user();

        if ($user?->can('ViewAny:Subscription')) {
            $items[] = [
                'tone' => 'yellow',
                'value' => (string) Subscription::query()
                    ->whereIn('status', [Status::Ongoing->value, Status::Expiring->value])
                    ->whereDate('end_date', '>=', $now->toDateString())
                    ->whereDate('end_date', '<=', $now->addDays(7)->toDateString())
                    ->count(),
                'label' => __('gym.floor.ending'),
                'url' => SubscriptionResource::getUrl(),
            ];
        }

        if ($user?->can('ViewAny:Invoice')) {
            $items[] = [
                'tone' => 'red',
                'value' => Helpers::formatCurrency((float) Invoice::query()
                    ->where('status', '!=', Status::Cancelled->value)
                    ->sum('due_amount')),
                'label' => __('gym.floor.dues'),
                'url' => InvoiceResource::getUrl(),
            ];
        }

        $items[] = [
            'tone' => 'green',
            'value' => '+',
            'label' => __('gym.floor.check_in'),
            'url' => AttendanceResource::getUrl(),
        ];

        return $items;
    }
}
