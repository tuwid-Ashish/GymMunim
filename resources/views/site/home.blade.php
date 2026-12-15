@extends('site.layout')

@section('title', 'Gym management software for Indian gyms')

@section('content')
    <section class="hero">
        <img src="{{ config('site.photos.ropes') }}" alt="A man training with battle ropes">
        <div class="wrap">
            <h1>Every member. Every rupee. Written down.</h1>
            <p class="lead">GymMunim keeps your gym's members, fees, attendance and expenses in one place, so the front desk never has to hunt through a register.</p>
            <div class="actions">
                @include('site.demo-button', ['class' => 'btn-gold', 'label' => 'Open the live demo'])
                <a class="btn btn-line" href="{{ route('site.contact') }}">Request a call</a>
            </div>
        </div>
    </section>

    <section class="wrap story">
        <div>
            <h2>A munim for your gym</h2>
            <p class="lead">In Indian businesses, the munim is the person who keeps the books: who paid, who still owes, and where the money went.</p>
            <p class="muted">That is the job we built this for. Your trainers look after the members. GymMunim looks after the accounts behind them.</p>
        </div>
        <img src="{{ config('site.photos.bench') }}" alt="A member doing dumbbell presses on a bench" loading="lazy">
    </section>

    <section class="day">
        <div class="wrap">
            <h2>One day at your front desk</h2>
            @foreach ([
                ['6:00 am', 'The morning batch walks in', 'Check members in at the desk, or put up the attendance QR and let them check in from their own phones.', 'attendance', "Attendance screen with today's check-ins"],
                ['11:00 am', 'Someone asks about fees', 'Note the walk-in as an enquiry with their goal and number. Set a follow-up so the call actually happens.', 'enquiries', 'Enquiries screen with follow-up status'],
                ['5:00 pm', 'A member pays half now', 'Record the part payment against the invoice. The balance stays visible until it is cleared.', 'invoices', 'Invoices screen with paid and outstanding amounts'],
                ['10:00 pm', 'You close the books', 'See what was collected, what is still pending, what you spent and which memberships are about to expire.', 'dashboard', 'Dashboard with revenue, expenses and expiring memberships'],
            ] as [$time, $heading, $text, $image, $alt])
                <article class="moment">
                    <time>{{ $time }}</time>
                    <div>
                        <h3>{{ $heading }}</h3>
                        <p class="muted">{{ $text }}</p>
                    </div>
                    <a href="/images/site/{{ $image }}.jpg"><img class="shot" src="/images/site/{{ $image }}.jpg" alt="{{ $alt }}" loading="lazy" width="1920" height="1200"></a>
                </article>
            @endforeach
        </div>
    </section>

    <section class="band">
        <img src="{{ config('site.photos.row') }}" alt="A man doing a one-arm dumbbell row" loading="lazy">
        <div class="wrap">
            <h2>See it with a full gym already inside</h2>
            <p class="lead">The demo has 200 made-up members, their plans, payments and check-ins. No sign-up.</p>
            @include('site.demo-button', ['class' => 'btn-gold', 'label' => 'Open the live demo'])
        </div>
    </section>

    <section class="wrap ledger">
        <h2>What else is in the book</h2>
        <dl>
            @foreach ([
                'Your own plans' => 'Monthly, quarterly, yearly, personal training or Zumba, priced the way you sell them.',
                'Renewals' => 'Expiring and expired memberships are listed, so you can call before the member drifts away.',
                'Invoices' => 'Tax and discounts on each invoice, refunds when needed, and a PDF to share.',
                'Expenses' => 'Rent, salaries, electricity and repairs, set against what you collect.',
                'Staff' => 'Separate logins with their own permissions, plus staff attendance and leave.',
                'Email reminders' => 'Automatic messages for dues, receipts and members who have stopped coming.',
            ] as $title => $text)
                <div><dt>{{ $title }}</dt><dd>{{ $text }}</dd></div>
            @endforeach
        </dl>
        <div class="actions"><a class="btn btn-ruby" href="{{ route('site.features') }}">See all features</a></div>
    </section>

    <section class="steps">
        <div class="wrap">
            <h2>Moving from your register</h2>
            <ol>
                <li><h3>Talk to us</h3><p>Tell us how your gym sells memberships and how many members you have.</p></li>
                <li><h3>We set up your copy</h3><p>Your gym gets its own installation and database. Your member list can be imported from a spreadsheet file.</p></li>
                <li><h3>Your desk starts using it</h3><p>Add your plans, create staff logins and take the next fee on screen.</p></li>
            </ol>
        </div>
    </section>

    <section class="wrap faq">
        <h2>Questions gym owners ask</h2>
        <div>
            @foreach ([
                'Does it send WhatsApp reminders?' => 'Not yet. Automatic reminders go by email today. WhatsApp is something we plan to add.',
                'Can members pay by UPI?' => 'You can record a UPI payment your desk has received. GymMunim does not collect money online yet.',
                'Does it work with fingerprint machines?' => 'Not yet. Today members are checked in at the desk or by scanning a QR code.',
                'Is my data mixed with other gyms?' => 'No. Each gym gets a separate installation and database.',
                'Can I use it on my phone?' => 'Yes, it runs in the browser on a phone, tablet or computer.',
            ] as $question => $answer)
                <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
            @endforeach
        </div>
    </section>

    <section class="band">
        <img src="{{ config('site.photos.floor') }}" alt="A gym floor with rows of machines" loading="lazy">
        <div class="wrap">
            <h2>Want it in your gym?</h2>
            <a class="btn btn-gold" href="{{ route('site.contact') }}">Get in touch</a>
        </div>
    </section>
@endsection
