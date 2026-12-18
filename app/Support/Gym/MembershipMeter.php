<?php

namespace App\Support\Gym;

use App\Support\AppConfig;
use Carbon\CarbonImmutable;

/**
 * Describes the time left on a membership as plates on a barbell:
 * one plate per month, coloured by how soon it runs out.
 */
class MembershipMeter
{
    private const MAX_PLATES = 6;

    /**
     * @return array{tone: string, plates: int, label: string}
     */
    public static function for(mixed $endsOn): array
    {
        if (blank($endsOn)) {
            return ['tone' => 'none', 'plates' => 0, 'label' => __('gym.meter.none')];
        }

        $timezone = AppConfig::timezone();
        $today = CarbonImmutable::today($timezone);
        $end = CarbonImmutable::parse(substr((string) $endsOn, 0, 10), $timezone);
        $days = (int) round($today->diffInDays($end));

        if ($days < 0) {
            return ['tone' => 'ended', 'plates' => 0, 'label' => trans_choice('gym.meter.ended', abs($days), ['count' => abs($days)])];
        }

        return [
            'tone' => match (true) {
                $days <= 7 => 'red',
                $days <= 30 => 'yellow',
                default => 'green',
            },
            'plates' => min(self::MAX_PLATES, max(1, (int) ceil($days / 30))),
            'label' => $days === 0 ? __('gym.meter.today') : trans_choice('gym.meter.left', $days, ['count' => $days]),
        ];
    }
}
