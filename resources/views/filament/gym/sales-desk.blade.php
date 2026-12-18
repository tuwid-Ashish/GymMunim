<x-filament-widgets::widget>
    <div class="gym-desk">
        @if ($followUps !== null)
            <section class="gym-card">
                <header><h2>{{ __('gym.desk.follow_ups') }}</h2><a href="{{ $followUpsUrl }}">{{ __('gym.desk.all') }}</a></header>
                <ul class="gym-rows">
                    @forelse ($followUps as $followUp)
                        <li>
                            <b aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($followUp->enquiry?->name ?? '?', 0, 1)) }}</b>
                            <div><strong>{{ $followUp->enquiry?->name }}</strong><small>{{ $followUp->enquiry?->contact }}</small></div>
                            <time @class(['gym-late' => $followUp->schedule_date?->toDateString() < $today])>{{ $followUp->schedule_date?->format('d M') }}</time>
                        </li>
                    @empty
                        <div class="gym-empty"><canvas data-lottie="/animations/dumbbell.lottie" width="240" height="240" aria-hidden="true" wire:ignore></canvas>{{ __('gym.desk.no_follow_ups') }}</div>
                    @endforelse
                </ul>
            </section>
        @endif
        @if ($enquiries !== null)
            <section class="gym-card">
                <header><h2>{{ __('gym.desk.enquiries') }}</h2><a href="{{ $enquiriesUrl }}">{{ __('gym.desk.all') }}</a></header>
                <ul class="gym-rows">
                    @forelse ($enquiries as $enquiry)
                        <li>
                            <b aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($enquiry->name, 0, 1)) }}</b>
                            <div><strong>{{ $enquiry->name }}</strong><small>{{ $enquiry->contact }}</small></div>
                            <time>{{ $enquiry->date?->format('d M') }}</time>
                        </li>
                    @empty
                        <div class="gym-empty"><canvas data-lottie="/animations/dumbbell.lottie" width="240" height="240" aria-hidden="true" wire:ignore></canvas>{{ __('gym.desk.no_enquiries') }}</div>
                    @endforelse
                </ul>
            </section>
        @endif
    </div>
</x-filament-widgets::widget>
