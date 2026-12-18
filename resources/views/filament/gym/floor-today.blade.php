<x-filament-widgets::widget>
    <section class="gym-floor" wire:poll.60s>
        <div class="gym-floor-count">
            <h2>{{ __('gym.floor.title') }}</h2>
            <p>{{ $date }}</p>
            <strong>{{ $total }}</strong>
            <span>{{ trans_choice('gym.floor.check_ins', $total) }}</span>
        </div>

        <figure class="gym-floor-chart">
            <ol>
                @foreach ($hours as $hour)
                    <li @class(['gym-hour', "gym-load-{$hour['load']}", 'gym-hour-now' => $hour['now']]) title="{{ $hour['label'] }}: {{ $hour['count'] }}" aria-label="{{ $hour['label'] }}: {{ $hour['count'] }}">
                        <span class="gym-stack" aria-hidden="true">
                            @for ($i = 0; $i < $hour['plates']; $i++)
                                <i style="--i: {{ $i }}; --h: {{ $loop->index }}"></i>
                            @endfor
                        </span>
                        <small aria-hidden="true">{{ $loop->index % 3 === 0 ? $hour['label'] : '' }}</small>
                    </li>
                @endforeach
            </ol>
            <figcaption>{{ trans_choice('gym.floor.per_plate', $perPlate, ['count' => $perPlate]) }}</figcaption>
        </figure>

        <ul class="gym-floor-attention">
            @foreach ($attention as $item)
                <li class="gym-tone-{{ $item['tone'] }}">
                    <a href="{{ $item['url'] }}">
                        <strong>{{ $item['value'] }}</strong>
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
</x-filament-widgets::widget>
