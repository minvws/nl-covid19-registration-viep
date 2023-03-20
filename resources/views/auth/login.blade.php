@extends('layouts.guest')

@section('content')
<section class="layout-authentication">
    <div>
        <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>
        <p>{{ __('Here you can login with your email account') }}</p>

        @if (session('status-error'))
            <div class="error" role="group" aria-label="{{__('error') }}">
                {{ session('status-error') }}
            </div>
        @endif
        @if (session('status-confirmation'))
            <div class="confirmation" role="group" aria-label="{{__('confirmation') }}">
                {{ session('status-confirmation') }}
            </div>
        @endif

        <form
            class="horizontal-view"
            method="POST"
            action="/login"
            autocomplete="off"
        >
            @csrf

            <x-validation-errors />

            @if (session('status'))
                <div>{{ session('status') }}</div>
            @endif

            <div>
                <label for="email">{{ __('Email') }}</label>
                <input id="email" type="email" name="email" :value="old('email')" required autocomplete="email" autofocus>
            </div>

            <div>
                <label for="password">{{ __('Password') }}</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-button>{{ __('Login') }}</x-button>
        </form>
    </div>
</section>
@endsection
