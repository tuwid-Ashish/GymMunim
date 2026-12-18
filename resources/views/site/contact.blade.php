@extends('site.layout')

@section('title', 'Get in touch')

@section('content')
    @include('site.barbell')

    <div class="contact" id="request">
        <aside>
            <img src="{{ config('site.photos.press') }}" alt="A man using a shoulder press machine">
            <h2>Tell us about your gym</h2>
            <p class="lead">Leave your number and we will call to understand how you work and show you GymMunim.</p>
            @if (filled(config('demo.contact_whatsapp')))
                <p><a class="btn btn-gold" href="https://wa.me/{{ config('demo.contact_whatsapp') }}">WhatsApp us</a></p>
            @endif
        </aside>

        <section>
            <h2>Request a call</h2>

            @if (session('sent'))
                <div class="sent" role="status">
                    <canvas data-lottie="/animations/weightlifting.lottie" width="640" height="480" aria-hidden="true"></canvas>
                    <h3>Request received</h3>
                    <p>We have your details and will call the number you gave.</p>
                </div>
            @else
                <form method="post" action="{{ route('site.contact.store') }}" class="fields">
                    @csrf
                    @foreach ([
                        ['name', 'Your name', 'text', 'name'],
                        ['gym', 'Gym name', 'text', 'organization'],
                        ['phone', 'Mobile number', 'tel', 'tel'],
                        ['city', 'City', 'text', 'address-level2'],
                    ] as [$field, $label, $type, $autocomplete])
                        <label>{{ $label }}
                            <input type="{{ $type }}" name="{{ $field }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" maxlength="100" required>
                            @error($field)<span class="error">{{ $message }}</span>@enderror
                        </label>
                    @endforeach
                    <label class="wide">Number of members
                        <select name="members">
                            @foreach (['Under 100', '100 to 300', '300 to 1000', 'More than 1000'] as $option)
                                <option @selected(old('members') === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="wide">Anything you want us to know (optional)
                        <textarea name="message" data-needs maxlength="1000">{{ old('message') }}</textarea>
                        @error('message')<span class="error">{{ $message }}</span>@enderror
                    </label>
                    <label class="trap" aria-hidden="true">Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    <div class="wide">
                        <button class="btn btn-ruby">Send request</button>
                    </div>
                </form>
            @endif
        </section>
    </div>

    @if (session('sent') || $errors->any())
        {{-- Land on the form's answer rather than the barbell above it. --}}
        <script>document.getElementById('request').scrollIntoView({ behavior: 'instant' });</script>
    @endif
@endsection
