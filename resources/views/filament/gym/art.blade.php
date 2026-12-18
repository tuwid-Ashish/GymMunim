{{-- Equipment still-lifes, one per section. Colours follow competition plates. --}}
<svg class="gym-art gym-art-{{ $name }}" viewBox="0 0 220 130" fill="none" aria-hidden="true" stroke-linecap="round" stroke-linejoin="round">
    <ellipse cx="110" cy="119" rx="96" ry="5" fill="#000" opacity=".28" />
    @switch($name)
        @case('members')
            {{-- Loaded barbell pressed overhead --}}
            <g class="gym-lift">
                <rect x="14" y="29" width="192" height="6" rx="3" fill="#c9c3c0" />
                <rect x="30" y="6" width="12" height="52" rx="4" fill="#E5689F" />
                <rect x="44" y="14" width="10" height="36" rx="4" fill="#8B6BF5" />
                <rect x="178" y="6" width="12" height="52" rx="4" fill="#E5689F" />
                <rect x="166" y="14" width="10" height="36" rx="4" fill="#8B6BF5" />
            </g>
            <circle cx="110" cy="52" r="12" fill="#C1F429" />
            <path d="M80 34q4 32 30 36 26-4 30-36" stroke="#C1F429" stroke-width="11" />
            <path d="M110 70v18l-20 28M110 88l20 28" stroke="#C1F429" stroke-width="12" />
            @break
        @case('attendance')
            {{-- Gym door with turnstile --}}
            <rect x="56" y="12" width="60" height="104" rx="4" fill="#1F1F1F" stroke="#c9c3c0" stroke-width="4" />
            <path d="M68 28h36M68 40h24" stroke="#C1F429" stroke-width="5" />
            <rect x="136" y="62" width="18" height="54" rx="4" fill="#c9c3c0" />
            <g class="gym-turn">
                <path d="M145 72h42M145 72l-20-12M145 72l-20 14" stroke="#E5689F" stroke-width="6" />
            </g>
            <circle cx="145" cy="72" r="7" fill="#C1F429" />
            @break
        @case('plans')
            {{-- Plate tree --}}
            <path d="M110 14v102M78 116h64" stroke="#c9c3c0" stroke-width="7" />
            <circle cx="78" cy="88" r="28" fill="#E5689F" />
            <circle cx="142" cy="88" r="28" fill="#8B6BF5" />
            <circle cx="86" cy="42" r="21" fill="#C1F429" />
            <circle cx="134" cy="42" r="21" fill="#0FA3A3" />
            <g fill="#151515">
                <circle cx="78" cy="88" r="6" /><circle cx="142" cy="88" r="6" /><circle cx="86" cy="42" r="5" /><circle cx="134" cy="42" r="5" />
            </g>
            @break
        @case('services')
            {{-- Kettlebells --}}
            <path d="M52 76V60a22 22 0 0 1 44 0v16" stroke="#c9c3c0" stroke-width="9" />
            <circle cx="74" cy="90" r="28" fill="#8B6BF5" />
            <path d="M126 58V36a26 26 0 0 1 52 0v22" stroke="#c9c3c0" stroke-width="10" />
            <circle cx="152" cy="80" r="37" fill="#E5689F" />
            <path d="M138 78h28" stroke="#fff" stroke-width="5" opacity=".7" />
            @break
        @case('subscriptions')
            {{-- Calendar with a barbell across it --}}
            <rect x="62" y="16" width="96" height="100" rx="10" fill="#efeae7" />
            <path d="M62 44h96V26a10 10 0 0 0-10-10H72a10 10 0 0 0-10 10z" fill="#E5689F" />
            <path d="M84 8v18M136 8v18" stroke="#c9c3c0" stroke-width="7" />
            <g class="gym-lift">
                <path d="M34 80h152" stroke="#5d5452" stroke-width="6" />
                <path d="M52 62v36M168 62v36" stroke="#C1F429" stroke-width="11" />
                <path d="M40 68v24M180 68v24" stroke="#0FA3A3" stroke-width="9" />
            </g>
            @break
        @case('invoices')
            {{-- Receipt and coins --}}
            <path d="M66 10h72v106l-12-8-12 8-12-8-12 8-12-8-12 8z" fill="#efeae7" />
            <path d="M82 32h40M82 48h40M82 64h24" stroke="#5d5452" stroke-width="5" />
            <path d="M84 82h36" stroke="#E5689F" stroke-width="7" />
            <g class="gym-drop">
                <circle cx="156" cy="92" r="24" fill="#C1F429" />
                <path d="M147 82h18M147 90h18M149 82c12 0 12 16-2 16l13 10" stroke="#151515" stroke-width="3.5" />
            </g>
            @break
        @case('expenses')
            {{-- Wallet and a wrench for upkeep --}}
            <rect x="46" y="42" width="100" height="72" rx="12" fill="#E5689F" />
            <path d="M58 42l66-24 10 24" stroke="#c9c3c0" stroke-width="6" />
            <rect x="112" y="66" width="40" height="24" rx="8" fill="#C1F429" />
            <path d="M164 116l18-60" stroke="#c9c3c0" stroke-width="10" />
            <path d="M172 40a17 17 0 1 0 26 14l-12 4-8-8 3-12z" fill="#c9c3c0" />
            @break
        @case('enquiries')
            {{-- Front desk megaphone --}}
            <path d="M58 56v24h22l52 30V26L80 56z" fill="#E5689F" />
            <path d="M80 82l8 32h18l-8-26" fill="#c9c3c0" />
            <g class="gym-ping" stroke="#C1F429" stroke-width="6">
                <path d="M146 48q14 20 0 40M162 34q28 34 0 68" />
            </g>
            @break
        @case('follow-ups')
            {{-- Stopwatch --}}
            <path d="M96 10h28M110 10v14M146 32l10-10" stroke="#c9c3c0" stroke-width="8" />
            <circle cx="110" cy="72" r="45" fill="#efeae7" stroke="#E5689F" stroke-width="9" />
            <path class="gym-hand" d="M110 72V42" stroke="#151515" stroke-width="6" />
            <circle cx="110" cy="72" r="6" fill="#C1F429" />
            @break
        @case('communication')
            {{-- Phone with messages --}}
            <rect x="78" y="10" width="64" height="106" rx="12" fill="#efeae7" />
            <rect x="88" y="28" width="38" height="16" rx="8" fill="#E5689F" />
            <rect x="94" y="52" width="38" height="16" rx="8" fill="#0FA3A3" />
            <rect x="88" y="76" width="30" height="16" rx="8" fill="#8B6BF5" />
            <g class="gym-ping" stroke="#C1F429" stroke-width="6"><path d="M160 34q14 14 0 28M60 34q-14 14 0 28" /></g>
            @break
        @default
            {{-- Coach's whistle --}}
            <circle cx="90" cy="80" r="34" fill="#C1F429" />
            <path d="M90 46h80v26h-48" fill="#C1F429" />
            <circle cx="90" cy="80" r="11" fill="#151515" />
            <path d="M66 54C40 20 96 0 130 20s30 22 40 26" stroke="#E5689F" stroke-width="6" />
    @endswitch
</svg>
