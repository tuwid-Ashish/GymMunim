<form method="post" action="{{ route('demo.login') }}">
    @csrf
    <button class="btn {{ $class }}">{{ $label }}</button>
</form>
