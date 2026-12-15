<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | GymMunim</title>
    <meta name="description" content="GymMunim is gym management software for Indian gyms: members, plans, fees, attendance, enquiries and expenses.">
    <link rel="icon" href="/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=khand:500,600,700|mukta:400,500,700&display=swap">
    @vite('resources/css/site.css')
</head>
<body>
    <header class="top">
        <div class="wrap">
            <a href="{{ route('site.home') }}"><img src="/images/logo-dark-mode.svg" alt="GymMunim home"></a>
            <nav aria-label="Main">
                <a href="{{ route('site.home') }}" @if (request()->routeIs('site.home')) aria-current="page" @endif>Home</a>
                <a href="{{ route('site.features') }}" @if (request()->routeIs('site.features')) aria-current="page" @endif>Features</a>
                <a href="{{ route('site.contact') }}" @if (request()->routeIs('site.contact')) aria-current="page" @endif>Get in touch</a>
                @include('site.demo-button', ['class' => 'btn-gold', 'label' => 'Live demo'])
            </nav>
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="foot">
        <div class="wrap">
            <div>
                <img src="/images/logo-dark-mode.svg" alt="GymMunim">
                <p>Gym management software for Indian gyms.</p>
            </div>
            <nav aria-label="Footer">
                <a href="{{ route('site.features') }}">Features</a>
                <a href="{{ route('site.contact') }}">Get in touch</a>
                @if (filled(config('demo.contact_whatsapp')))
                    <a href="https://wa.me/{{ config('demo.contact_whatsapp') }}">WhatsApp us</a>
                @endif
            </nav>
            <small>&copy; {{ date('Y') }} GymMunim, a product of <a href="https://zarexa.tech" target="_blank" rel="noopener">Zarexa</a>.</small>
        </div>
    </footer>
</body>
</html>
