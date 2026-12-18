@extends('site.layout')

@section('title', 'Gym management software for Indian gyms')

@section('content')
    <section class="lift-off">
        <div class="wrap">
            <h1>Run your gym without <span class="curl">the register<svg viewBox="0 0 300 20" preserveAspectRatio="none" aria-hidden="true"><path pathLength="1000" d="M3 12C22 2 34 2 50 11S80 20 100 10 132 1 150 11 182 20 200 10 232 1 250 11 280 18 297 7"/></svg></span></h1>
            <p>Members, fees, attendance and expenses in one place, built for Indian gyms.</p>
            <div class="actions">
                @include('site.demo-button', ['class' => 'btn-gold', 'label' => 'Open the live demo'])
                <a class="btn btn-white" href="{{ route('site.contact') }}">Request a call</a>
            </div>

            <figure class="window" data-tilt>
                <div class="window-bar" aria-hidden="true"><i></i><i></i><i></i><span>Dashboard</span></div>
                <img src="/images/site/dashboard.jpg?v={{ filemtime(public_path('images/site/dashboard.jpg')) }}" alt="The GymMunim dashboard with today's check-ins, member counts and fees still to collect" width="1920" height="1200">
            </figure>
        </div>
    </section>

    @php($features = ['Member records', 'Fee receipts', 'Dues and renewals', 'QR check-in', 'Enquiry follow-ups', 'Expense book', 'Staff logins', 'Email reminders', 'PDF invoices'])
    <div class="ticker">
        <ul>
            @foreach ([false, true] as $copy)
                @foreach ($features as $feature)
                    <li @if ($copy) aria-hidden="true" @endif>{{ $feature }}</li>
                @endforeach
            @endforeach
        </ul>
    </div>

    <script>
        // The dashboard leans back at first and stands up as the page scrolls.
        (() => {
            const frame = document.querySelector('[data-tilt]');
            if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            let queued = false;
            const draw = () => {
                queued = false;
                const progress = Math.min(1, Math.max(0, (innerHeight - frame.parentElement.getBoundingClientRect().top - frame.offsetTop) / (innerHeight * 0.75)));
                frame.style.setProperty('--lean', (1 - progress).toFixed(3));
            };
            addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(draw); } }, { passive: true });
            addEventListener('resize', draw);
            draw();
        })();
    </script>

    @include('site.features-home')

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

    <section class="wrap voices" data-reveal>
        <h2>What a week with it could sound like</h2>
        <p class="muted">These quotes and gym names are samples we wrote. They are not from customers.</p>
        <div class="voices-grid">
            <img src="/images/site/athlete-dumbbell.webp" alt="An athlete holding a dumbbell" width="800" height="1246" loading="lazy">
            <ul>
                @foreach ([
                    ['I stopped hunting through the register to see who had not paid. It is one list now.', 'Iron Yard Fitness, Pune', '#ffb3d4'],
                    ['The morning batch scans the code and walks in. The desk is free to talk to people.', 'Deccan Barbell Club, Hyderabad', '#8ff0dc'],
                    ['I call members before their plan ends, not a month after they stop coming.', 'Second Wind Gym, Indore', '#ffe58a'],
                ] as [$quote, $gym, $tone])
                    <li style="--tone: {{ $tone }}; --i: {{ $loop->index }}">
                        <span class="sample">Sample</span>
                        <p>{{ $quote }}</p>
                        <small>{{ $gym }}</small>
                    </li>
                @endforeach
            </ul>
            <img src="/images/site/athlete-kettlebell.webp" alt="An athlete holding a kettlebell" width="800" height="1246" loading="lazy">
        </div>
    </section>

    <section class="steps">
        <div class="wrap">
            <div class="moving">
                <h2>Moving from your register</h2>
                <canvas data-lottie="/animations/treadmill.lottie" width="640" height="480" aria-hidden="true"></canvas>
            </div>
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

@endsection
