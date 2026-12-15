@extends('site.layout')

@section('title', 'Features')

@section('content')
    <section class="py-14">
        <h1 class="text-3xl font-bold tracking-tight">What's inside GymMunim</h1>
        <div class="mt-10 grid gap-5 sm:grid-cols-2">
            @foreach ([
                'Members' => ['Member profiles with photo, contact and goal', 'Import and export of member lists', 'Active and inactive views'],
                'Plans and subscriptions' => ['Your own services and plans', 'Renewals and upcoming memberships', 'Expiring and expired tracking'],
                'Billing' => ['Invoices with tax and discounts', 'Part payments and refunds', 'PDF invoices'],
                'Money' => ['Expense records by category', 'Collections and outstanding dues', 'Profit or loss on the dashboard'],
                'Front desk' => ['Member check-in and attendance', 'Enquiries and follow-ups', 'Email reminders'],
                'Team' => ['Staff accounts with roles and permissions', 'Staff attendance and leave', 'Activity history'],
            ] as $title => $items)
                <div class="rounded-2xl border border-gray-200 p-6">
                    <h2 class="font-semibold">{{ $title }}</h2>
                    <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-gray-600">
                        @foreach ($items as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>
@endsection
