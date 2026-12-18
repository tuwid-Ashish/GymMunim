<section class="wrap perks" data-reveal>
    <h2>Three jobs your register does badly</h2>
    <div class="perk-cards">
        <article class="perk" style="--tone: #ffb3d4">
            <div class="art art-fees" aria-hidden="true">
                <p><span>Rohit S.</span><b>₹1,500</b><em>Paid</em></p>
                <p><span>Neha K.</span><b>₹4,000</b><em>Paid</em></p>
                <p><span>Imran A.</span><b>₹2,250</b><em class="due">Due</em></p>
            </div>
            <h3>Know who still owes you</h3>
            <p>Full and part payments sit against each invoice, so the balance stays in front of you.</p>
        </article>
        <article class="perk" style="--tone: #8ff0dc">
            <div class="art art-scan" aria-hidden="true">
                <svg viewBox="0 0 90 90">
                    <path d="M4 4h28v28H4zM58 4h28v28H58zM4 58h28v28H4z" fill="none" stroke="currentColor" stroke-width="7"/>
                    <path d="M13 13h10v10H13zM67 13h10v10H67zM13 67h10v10H13zM40 6h8v16h-8zM40 32h16v8H40zM8 40h16v8H8zM34 46h10v12H34zM52 48h12v10H52zM70 40h14v8H70zM44 66h10v18H44zM62 66h10v10H62zM74 76h12v10H74z" fill="currentColor"/>
                </svg>
                <i></i>
                <span>Checked in ✓</span>
            </div>
            <h3>Check-in in one scan</h3>
            <p>Members scan the gym's QR code from their own phone, or your desk marks them present.</p>
        </article>
        <article class="perk" style="--tone: #ffe58a">
            <div class="art art-renew" aria-hidden="true">
                @foreach ([['Pooja', 5, 2], ['Arjun', 9, 1], ['Kavya', 2, 0]] as [$name, $weeks, $row])
                    <p><span>{{ $name }}</span><span class="stack">@for ($i = 0; $i < 10; $i++)<i @class(['on' => $i < $weeks]) style="--i: {{ $i }}"></i>@endfor</span></p>
                @endforeach
                <b>Call Kavya today</b>
            </div>
            <h3>Renewals don't slip</h3>
            <p>Plans about to end are listed with the member's number, before they drift away.</p>
        </article>
    </div>

    <h3 class="more">And the rest of the book</h3>
    <ul class="tiles">
        @foreach ([
            ['members', 'Member records', 'Photo, contacts, health notes and goal.'],
            ['plans', 'Your own plans', 'Monthly to yearly, training or Zumba.'],
            ['invoices', 'PDF invoices', 'Tax, discounts and refunds.'],
            ['expenses', 'Expense book', 'Rent, salaries, power and repairs.'],
            ['dashboard', 'Profit at a glance', 'Collected, pending and spent.'],
            ['enquiries', 'Enquiries', 'Every walk-in gets a name and number.'],
            ['follow-ups', 'Follow-ups', 'Calls and visits on a date.'],
            ['roles', 'Staff logins', 'Each person sees only what they should.'],
            ['staff', 'Staff attendance', 'Who came in, and leave.'],
            ['templates', 'Email reminders', 'Dues, receipts and members who stopped coming.'],
            ['deliveries', 'Delivery history', 'See which messages went out.'],
            ['subscriptions', 'Renewals', 'Upcoming, expiring and expired.'],
        ] as [$icon, $title, $text])
            <li style="--i: {{ $loop->index }}">
                <span aria-hidden="true">{!! file_get_contents(resource_path("svg/gym/{$icon}.svg")) !!}</span>
                <h4>{{ $title }}</h4>
                <p>{{ $text }}</p>
            </li>
        @endforeach
    </ul>
    <div class="actions"><a class="btn btn-white" href="{{ route('site.features') }}">See all features</a></div>
</section>

<script>
    // Animations start when the section scrolls into view.
    document.querySelectorAll('[data-reveal]').forEach((section) => {
        if (! ('IntersectionObserver' in window)) return section.classList.add('seen');
        const watch = new IntersectionObserver(([entry]) => {
            if (! entry.isIntersecting) return;
            section.classList.add('seen');
            watch.disconnect();
        }, { threshold: 0.12 });
        watch.observe(section);
    });
</script>
