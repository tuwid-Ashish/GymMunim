@php($top = request()->cookie('gym_nav') === 'top')
<button
    type="button"
    class="gym-nav-switch"
    title="{{ __($top ? 'gym.nav.to_side' : 'gym.nav.to_top') }}"
    aria-label="{{ __($top ? 'gym.nav.to_side' : 'gym.nav.to_top') }}"
    onclick="document.cookie = 'gym_nav={{ $top ? 'side' : 'top' }};path=/;max-age=31536000;samesite=lax'; location.reload()"
>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
        <rect x="3" y="4" width="18" height="16" rx="3" />
        <path d="{{ $top ? 'M9 4v16' : 'M3 9h18' }}" />
    </svg>
    <span>{{ __($top ? 'gym.nav.side' : 'gym.nav.top') }}</span>
</button>
