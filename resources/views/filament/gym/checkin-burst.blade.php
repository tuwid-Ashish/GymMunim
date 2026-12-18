{{-- One rep for every check-in: the bar goes up with the member's name. --}}
<div
    x-data="{ show: false, name: '', timer: null }"
    x-on:gym-checked-in.window="name = $event.detail.name; show = false; clearTimeout(timer); $nextTick(() => { show = true; timer = setTimeout(() => show = false, 2400) })"
    role="status"
>
    <template x-if="show">
        <div class="gym-burst" x-on:click="show = false">
            @include('filament.gym.art', ['name' => 'members'])
            <strong x-text="name"></strong>
            <span>{{ __('gym.checked_in') }}</span>
        </div>
    </template>
</div>
