@extends('site.layout')

@section('title', 'Features')

@php
    $areas = [
        ['members', 'Members', 'One record for each person', 'Who they are, what they train for and whether they are active.', ['Photo, contact, emergency contact and health notes', 'Fitness goal and how they heard about you', 'Active and inactive lists with search and filters', 'Import from and export to spreadsheet files'], 'members'],
        ['plans', 'Plans', 'Sell the way you already sell', 'Set up your services once, then attach plans with your own duration and price.', ['Gym floor, personal training, yoga, Zumba or anything else', 'Renew a membership in a few clicks', 'Upcoming, ongoing, expiring and expired states', 'Email notice before and after expiry'], null],
        ['fees', 'Fees', 'Know who still owes you', 'Each membership has an invoice, and each payment is written against it.', ['Full and part payments, and refunds', 'Tax rate and discounts', 'Issued, partial, overdue and paid views', 'PDF invoices and CSV export'], 'invoices'],
        ['attendance', 'Attendance', 'See who is coming and who has stopped', 'Check-ins build a history you can act on.', ['Desk check-in or QR code self check-in', "Today's count and members without visits", 'Staff attendance and leave', 'Email to members who have been away'], 'attendance'],
        ['enquiries', 'Enquiries', 'Stop losing walk-ins', 'Every person who asks gets a name, a number and a next step.', ['Source, goal and services they are interested in', 'Scheduled follow-ups by call, visit or message', 'Turn an enquiry into a member without retyping'], 'enquiries'],
        ['accounts', 'Accounts', 'Profit, not just collection', "Expenses sit next to fees, so the month's real result is on the dashboard.", ['Expense categories, vendors and due dates', 'Collected, outstanding and net profit', 'Cash flow and top plans charts', 'Staff roles, permissions and activity history'], 'expenses'],
    ];
@endphp

@section('content')
    <section class="hero short">
        <img src="{{ config('site.photos.floor') }}" alt="A gym floor with rows of machines">
        <div class="wrap">
            <h1>Everything your desk writes down today</h1>
            <p class="lead">Six areas, all connected. A member's plan, invoice and attendance stay on one record.</p>
        </div>
    </section>

    <nav class="jump" aria-label="Feature areas">
        <div class="wrap">
            @foreach ($areas as [$id, $name])
                <a href="#{{ $id }}">{{ $name }}</a>
            @endforeach
        </div>
    </nav>

    <div class="wrap">
        @foreach ($areas as [$id, $name, $heading, $text, $items, $image])
            <section class="area" id="{{ $id }}">
                <div>
                    <h2>{{ $heading }}</h2>
                    <p class="muted">{{ $text }}</p>
                    <ul>
                        @foreach ($items as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <figure>
                    @if ($image)
                        <a href="/images/site/{{ $image }}.jpg"><img class="shot" src="/images/site/{{ $image }}.jpg" alt="{{ $name }} screen in GymMunim" loading="lazy" width="1920" height="1200"></a>
                    @else
                        <img class="photo" src="{{ config('site.photos.rack') }}" alt="A rack of dumbbells in a gym" loading="lazy">
                    @endif
                </figure>
            </section>
        @endforeach
    </div>

    <section class="band">
        <img src="{{ config('site.photos.press') }}" alt="A man using a shoulder press machine" loading="lazy">
        <div class="wrap">
            <h2>Try all of it yourself</h2>
            <div class="actions">
                @include('site.demo-button', ['class' => 'btn-gold', 'label' => 'Open the live demo'])
                <a class="btn btn-line" href="{{ route('site.contact') }}">Request a call</a>
            </div>
        </div>
    </section>
@endsection
