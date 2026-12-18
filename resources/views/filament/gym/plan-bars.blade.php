<x-filament-widgets::widget>
    <section class="gym-card">
        <h2>{{ __('gym.plans.title') }}</h2>
        @if ($plans->isNotEmpty())
            <ol class="gym-bars">
                @foreach ($plans as $plan)
                    <li style="--tone: var(--c{{ $loop->iteration }}); --size: {{ round(max(0.06, $plan['collected'] / $max), 3) }}; --wait: {{ $loop->index * 90 }}ms" title="{{ $plan['plan_name'] }}: {{ \App\Helpers\Helpers::formatCurrency($plan['collected']) }}">
                        <em>{{ \Illuminate\Support\Number::abbreviate($plan['collected'], maxPrecision: 1) }}</em>
                        <i aria-hidden="true"></i>
                        <span>{{ $plan['plan_name'] }}</span>
                    </li>
                @endforeach
            </ol>
        @else
            <div class="gym-empty"><canvas data-lottie="/animations/dumbbell.lottie" width="240" height="240" aria-hidden="true" wire:ignore></canvas>{{ __('gym.plans.empty') }}</div>
        @endif
    </section>
</x-filament-widgets::widget>
