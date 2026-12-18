@php($meter = \App\Support\Gym\MembershipMeter::for($endsOn ?? (isset($getState) ? $getState() : null)))
<div class="gym-meter gym-meter-{{ $meter['tone'] }}">
    <span class="gym-bar" aria-hidden="true">
        @for ($i = 0; $i < $meter['plates']; $i++)
            <i></i>
        @endfor
        <b></b>
    </span>
    <span class="gym-meter-label">{{ $meter['label'] }}</span>
</div>
