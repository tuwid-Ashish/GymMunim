<?php

namespace App\Filament\Widgets;

use App\Enums\Status;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\FollowUps\FollowUpResource;
use App\Models\Enquiry;
use App\Models\FollowUp;
use App\Support\AppConfig;
use Carbon\CarbonImmutable;
use Filament\Widgets\Widget;

class SalesDeskWidget extends Widget
{
    protected string $view = 'filament.gym.sales-desk';

    protected static ?int $sort = -34;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->can('ViewAny:FollowUp') || auth()->user()?->can('ViewAny:Enquiry');
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $user = auth()->user();

        return [
            'today' => CarbonImmutable::today(AppConfig::timezone())->toDateString(),
            'followUps' => $user?->can('ViewAny:FollowUp')
                ? FollowUp::query()->with('enquiry')->where('status', Status::Pending->value)->orderBy('schedule_date')->limit(5)->get()
                : null,
            'enquiries' => $user?->can('ViewAny:Enquiry')
                ? Enquiry::query()->latest('date')->latest('id')->limit(5)->get()
                : null,
            'followUpsUrl' => FollowUpResource::getUrl(),
            'enquiriesUrl' => EnquiryResource::getUrl(),
        ];
    }
}
