@extends('layouts.guest')

@section('content')
<section class="layout-authentication">
    <div>
        <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>

        <p>
            {{ __('Enter the authentication code provided by your authenticator application and press \'Login\'.') }}
        </p>

        <form
            class="horizontal-view"
            method="POST"
            action="/two-factor-challenge"
            autocomplete="off"
        >
            @csrf
            <x-validation-errors />

            <div>
                <label for="code">{{ __('Code') }}</label>
                <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]*" required autofocus autocomplete="off" x-ref="code" />
            </div>

            <p class="de-emphasized">
            {{ __('If you dont have the authentication code, you can use your recovery code instead') }}
            </p>

            <div class="horizontal-view">
                <a class="button ghost" href="{{ route('two-factor.recovery') }}">{{ __('Use a recovery code') }}</a>
                <x-button>{{ __('Login') }}</x-button>
            </div>
        </form>
    </div>
</section>
@endsection
