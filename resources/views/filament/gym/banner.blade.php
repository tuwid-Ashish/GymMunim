<section class="gym-banner">
    <div>
        <h2>{{ __("gym.sections.{$section}.title") }}</h2>
        <p>{{ __("gym.sections.{$section}.text") }}</p>
    </div>
    @include('filament.gym.art', ['name' => $section])
</section>
