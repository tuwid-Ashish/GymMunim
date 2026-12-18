<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Attendances\AttendanceResource;
use App\Filament\Resources\Members\MemberResource;
use App\Support\AppConfig;
use Carbon\CarbonImmutable;
use Filament\Widgets\Widget;

class DashboardWelcomeWidget extends Widget
{
    protected string $view = 'filament.gym.welcome';

    protected static ?int $sort = -60;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        return [
            'date' => CarbonImmutable::now(AppConfig::timezone())->translatedFormat('l, j F'),
            'memberUrl' => MemberResource::canCreate() ? MemberResource::getUrl('create') : null,
            'checkInUrl' => AttendanceResource::canCreate() ? AttendanceResource::getUrl() : null,
        ];
    }
}
