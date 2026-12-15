@extends('site.layout')

@section('title', 'Gym management software')

@section('content')
    <section class="py-16 text-center sm:py-24">
        <p class="mb-3 text-sm font-semibold uppercase tracking-wide text-gymie-600">For gym owners and front desks</p>
        <h1 class="mx-auto max-w-3xl text-4xl font-bold tracking-tight sm:text-5xl">Your gym's members, fees and accounts in one place</h1>
        <p class="mx-auto mt-5 max-w-2xl text-lg text-gray-600">See who is due for renewal, who has pending fees and what you spent this month, without registers or spreadsheets.</p>
        <form method="post" action="{{ route('demo.login') }}" class="mt-8">
            @csrf
            <button class="cursor-pointer rounded-xl bg-gymie-600 px-7 py-3 font-semibold text-white hover:bg-gymie-700">Try the live demo</button>
        </form>
        <p class="mt-3 text-sm text-gray-500">No sign-up needed. Sample data, reset every night.</p>
    </section>

    <section class="grid gap-5 sm:grid-cols-3">
        @foreach ([
            ['Members and plans', 'Register members, sell plans and catch expiring memberships before they lapse.'],
            ['Fees and invoices', 'Raise invoices, record full or part payments and see what is still outstanding.'],
            ['Daily running', 'Attendance, enquiries, follow-ups, staff and expenses on the same screen.'],
        ] as [$title, $text])
            <div class="rounded-2xl border border-gray-200 p-6">
                <h2 class="font-semibold">{{ $title }}</h2>
                <p class="mt-2 text-sm text-gray-600">{{ $text }}</p>
            </div>
        @endforeach
    </section>
@endsection
