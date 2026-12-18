<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | GymMunim</title>
    <meta name="description" content="GymMunim is gym management software for Indian gyms: members, plans, fees, attendance, enquiries and expenses.">
    <link rel="icon" href="/images/favicon-app.svg">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap">
    @vite(['resources/css/site.css', 'resources/js/lottie.js'])
</head>
<body>
    <header class="top">
        <div class="wrap">
            <div class="strip">
                <span>The live demo is open: a gym with 200 sample members</span>
                <span>No sign-up needed</span>
            </div>
            <div class="nav">
                <a class="brand" href="{{ route('site.home') }}"><img src="/images/favicon-app.svg" alt="" width="32" height="32">GymMunim</a>
                <nav aria-label="Main">
                    <a href="{{ route('site.home') }}" @if (request()->routeIs('site.home')) aria-current="page" @endif>Home</a>
                    <a href="{{ route('site.features') }}" @if (request()->routeIs('site.features')) aria-current="page" @endif>Features</a>
                    <a href="{{ route('site.contact') }}" @if (request()->routeIs('site.contact')) aria-current="page" @endif>Get in touch</a>
                </nav>
                @include('site.demo-button', ['class' => 'btn-gold', 'label' => 'Live demo'])
            </div>
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="foot">
        <div class="wrap">
            @unless (request()->routeIs('site.contact'))
                <div class="cta">
                    <div>
                        <h2>Want it in your gym?</h2>
                        <p>Tell us how you work and we will call you.</p>
                    </div>
                    <div class="actions">
                        <a class="btn btn-black" href="{{ route('site.contact') }}">Get in touch</a>
                        @include('site.demo-button', ['class' => 'btn-white', 'label' => 'Open the live demo'])
                    </div>
                </div>
            @endunless
            <div class="columns">
                <div>
                    <img src="/images/logo-app.svg" alt="GymMunim">
                    <p>Gym management software for Indian gyms.</p>
                </div>
                <nav aria-label="Footer">
                    <a href="{{ route('site.home') }}">Home</a>
                    <a href="{{ route('site.features') }}">Features</a>
                    <a href="{{ route('site.contact') }}">Get in touch</a>
                    @if (filled(config('demo.contact_whatsapp')))
                        <a href="https://wa.me/{{ config('demo.contact_whatsapp') }}">WhatsApp us</a>
                    @endif
                </nav>
            </div>
            <p class="wordmark" aria-hidden="true">GymMunim</p>
            <small>&copy; {{ date('Y') }} GymMunim, a product of <a href="https://zarexa.tech" target="_blank" rel="noopener">Zarexa</a>.</small>
        </div>
    </footer>
</body>
</html>
