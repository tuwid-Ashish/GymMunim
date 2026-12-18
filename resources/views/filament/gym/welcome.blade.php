<x-filament-widgets::widget>
    <section class="gym-welcome">
        <div>
            <h2>{{ __('gym.welcome.lead') }} <span class="gym-curl">{{ __('gym.welcome.mark') }}<svg viewBox="0 0 300 20" preserveAspectRatio="none" aria-hidden="true"><path pathLength="1000" d="M3 12C22 2 34 2 50 11S80 20 100 10 132 1 150 11 182 20 200 10 232 1 250 11 280 18 297 7"/></svg></span></h2>
            <p>{{ $date }}</p>
        </div>
        <div class="gym-actions">
            @if ($memberUrl)
                <a class="gym-cta" href="{{ $memberUrl }}">{{ __('gym.welcome.member') }}</a>
            @endif
            @if ($checkInUrl)
                <a class="gym-cta" href="{{ $checkInUrl }}">{{ __('gym.welcome.check_in') }}</a>
            @endif
        </div>
    </section>
</x-filament-widgets::widget>
