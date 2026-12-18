<x-filament-widgets::widget>
    <section class="gym-card">
        <h2>{{ __('gym.busy.title') }}</h2>
        <p>{{ __('gym.busy.text') }}</p>
        <div class="gym-heat" style="--hours: {{ count($hours) }}">
            @foreach ($days as $day => $name)
                <b>{{ $name }}</b>
                @foreach ($hours as $hour)
                    @php($count = $counts[$day][$hour] ?? 0)
                    <i title="{{ $name }} {{ \Carbon\CarbonImmutable::createFromTime($hour)->format('g a') }}: {{ $count }}" style="--level: {{ round(0.1 + 0.9 * $count / $max, 2) }}; --wait: {{ $loop->index * 30 + $day * 20 }}ms"></i>
                @endforeach
            @endforeach
            <span></span>
            @foreach ($hours as $hour)
                <span>{{ $loop->index % 4 === 0 ? \Carbon\CarbonImmutable::createFromTime($hour)->format('ga') : '' }}</span>
            @endforeach
        </div>
    </section>
</x-filament-widgets::widget>
