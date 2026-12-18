<x-filament-widgets::widget>
    <section class="gym-card">
        <h2>{{ __('gym.fees.title') }}</h2>
        @if ($billed > 0)
            <p>{{ \App\Helpers\Helpers::formatCurrency($billed) }} {{ __('gym.fees.billed') }}</p>
            <div class="gym-ring">
                <svg viewBox="0 0 120 120" aria-hidden="true">
                    @foreach ($parts as $part)
                        @if ($part['share'] > 0)
                            {{-- A small gap keeps the segments apart. --}}
                            <circle class="gym-arc" cx="60" cy="60" r="50" pathLength="100" stroke="{{ $part['colour'] }}" stroke-dasharray="{{ max(0.1, $part['share'] - 5) }} 100" stroke-dashoffset="-{{ $part['start'] + 2.5 }}" />
                        @endif
                    @endforeach
                </svg>
                <ul>
                    @foreach ($parts as $part)
                        <li>
                            <span><i style="--tone: {{ $part['colour'] }}"></i>{{ __("gym.fees.{$part['key']}") }}</span>
                            <b>{{ \App\Helpers\Helpers::formatCurrency($part['amount']) }}</b>
                        </li>
                    @endforeach
                </ul>
            </div>
        @else
            <div class="gym-empty"><canvas data-lottie="/animations/dumbbell.lottie" width="240" height="240" aria-hidden="true" wire:ignore></canvas>{{ __('gym.fees.empty') }}</div>
        @endif
    </section>
</x-filament-widgets::widget>
