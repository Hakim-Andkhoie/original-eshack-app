<x-mail::message>
    Hello {{ $user->name }},

    @if ($user->blocked_at)
        Your account has been suspended. You are no longer able to login.
    @else
        Your account has been activated. Your can now normally use the system.
        <x-mail::button url="{{ route('login') }}" >
            Click here to login
        </x-mail::button>
    @endif

    Thank You, <br>
    {{ config('app.name') }}
</x-mail::message>
