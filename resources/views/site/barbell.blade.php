{{-- The visitor loads the bar: each plate is one part of the software, and is added to the request below. --}}
@php($plates = [
    ['kg' => 25, 'colour' => '#E5689F', 'name' => 'Members', 'image' => 'members', 'text' => 'Every member with their plan, last visit and days left.'],
    ['kg' => 20, 'colour' => '#8B6BF5', 'name' => 'Fees', 'image' => 'invoices', 'text' => 'Invoices, part payments and the dues still to collect.'],
    ['kg' => 15, 'colour' => '#C1F429', 'name' => 'Attendance', 'image' => 'attendance', 'text' => 'Desk check-in, or a QR code members scan themselves.'],
    ['kg' => 10, 'colour' => '#0FA3A3', 'name' => 'Enquiries', 'image' => 'enquiries', 'text' => 'Walk-ins and calls, with follow-ups so nobody goes cold.'],
    ['kg' => 5, 'colour' => '#efeae7', 'name' => 'Expenses', 'image' => 'expenses', 'text' => 'Rent, salaries and repairs set against what you collect.'],
])
<section class="rig" data-rig>
    <div class="wrap">
        <h1>Load the bar with what your gym needs</h1>
        <p class="hint">Tap a plate. It goes into your request below.</p>

        <svg class="barbell" viewBox="0 0 1000 250" aria-hidden="true">
            <path class="shaft" d="M20 125H980" />
            <rect class="collar" x="268" y="103" width="14" height="44" rx="4" />
            <rect class="collar" x="718" y="103" width="14" height="44" rx="4" />
            @foreach ($plates as $i => $plate)
                @php($height = 230 - $i * 34)
                @foreach (['left', 'right'] as $side)
                    <g class="plate plate-{{ $side }}" data-plate="{{ $i }}">
                        <rect width="34" y="{{ 125 - $height / 2 }}" height="{{ $height }}" rx="9" fill="{{ $plate['colour'] }}" />
                        <text x="17" y="130">{{ $plate['kg'] }}</text>
                    </g>
                @endforeach
            @endforeach
        </svg>

        <p class="total"><output data-total>20</output> kg on the bar</p>

        <div class="rack">
            @foreach ($plates as $i => $plate)
                <button type="button" data-add="{{ $i }}" data-kg="{{ $plate['kg'] }}" aria-pressed="false" style="--plate: {{ $plate['colour'] }}">
                    <i></i>{{ $plate['name'] }}
                </button>
            @endforeach
        </div>

        <p class="picked" data-picked aria-live="polite">The bar is empty.</p>
    </div>
</section>

<script>
    (() => {
        const rig = document.querySelector('[data-rig]');
        const buttons = [...rig.querySelectorAll('[data-add]')];
        const loaded = [];

        const names = buttons.map((button) => button.textContent.trim());
        const texts = @json(array_column($plates, 'text'));
        const field = () => document.querySelector('[data-needs]');
        const line = /^We need: .*$/m;

        // Keeps one "We need: ..." line in the message and leaves whatever else was typed.
        const fill = () => {
            const note = field();
            if (! note) return;
            const rest = note.value.replace(line, '').replace(/^\n+/, '');
            const needs = loaded.length ? `We need: ${loaded.map((index) => names[index]).join(', ')}.` : '';
            note.value = [needs, rest].filter(Boolean).join('\n');
        };

        const draw = () => {
            rig.querySelectorAll('[data-plate]').forEach((plate) => {
                const position = loaded.indexOf(Number(plate.dataset.plate));
                const left = plate.classList.contains('plate-left');
                const x = position < 0 ? (left ? -60 : 1030) : (left ? 232 - position * 38 : 734 + position * 38);
                plate.style.transform = `translateX(${x}px)`;
                plate.style.opacity = position < 0 ? 0 : 1;
            });
            buttons.forEach((button, index) => button.setAttribute('aria-pressed', loaded.includes(index)));
            rig.querySelector('[data-total]').value = 20 + loaded.reduce((sum, index) => sum + 2 * buttons[index].dataset.kg, 0);
            // The bar sags as it gets heavier.
            rig.querySelector('.shaft').style.d = `path("M20 ${125 - loaded.length * 3}Q500 ${125 + loaded.length * 7} 980 ${125 - loaded.length * 3}")`;
        };

        buttons.forEach((button, index) => button.addEventListener('click', () => {
            const position = loaded.indexOf(index);
            if (position < 0) loaded.push(index);
            else loaded.splice(position, 1);
            draw();
            fill();
            rig.querySelector('[data-picked]').textContent = loaded.length ? texts[loaded.at(-1)] : 'The bar is empty.';
        }));

        // Put the plates back if the form returned with errors.
        document.addEventListener('DOMContentLoaded', () => {
            const kept = field()?.value.match(line)?.[0] ?? '';
            names.forEach((name, index) => { if (kept.includes(name)) loaded.push(index); });
            draw();
        });
        draw();
    })();
</script>
