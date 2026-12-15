<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | GymMunim</title>
    <meta name="description" content="GymMunim is gym management software for members, plans, fees, attendance and expenses.">
    <link rel="icon" href="/images/favicon.svg">
    @vite('resources/css/app.css')
</head>
<body class="bg-white text-gray-900 antialiased">
    <header class="border-b border-gray-200">
        <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <a href="{{ route('site.home') }}"><img src="/images/logo.svg" alt="GymMunim" class="h-9"></a>
            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('site.features') }}" class="hover:text-gymie-600">Features</a>
                <form method="post" action="{{ route('demo.login') }}">
                    @csrf
                    <button class="cursor-pointer rounded-lg bg-gymie-600 px-4 py-2 text-white hover:bg-gymie-700">Live demo</button>
                </form>
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-5xl px-4">@yield('content')</main>

    <footer class="mt-20 border-t border-gray-200 py-8 text-center text-sm text-gray-500">
        @if (filled(config('demo.contact_whatsapp')))
            <p class="mb-2"><a class="font-medium text-gymie-600" href="https://wa.me/{{ config('demo.contact_whatsapp') }}">Talk to us on WhatsApp</a></p>
        @endif
        <p>&copy; {{ date('Y') }} GymMunim</p>
    </footer>
</body>
</html>
