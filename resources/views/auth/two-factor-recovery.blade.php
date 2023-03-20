@extends('layouts.guest')

@section('content')
<section class="layout-authentication">
    <div>
        <h1>{{ __('Login to application') }} {{ config('app.mode') }}</h1>

        <p>
            {{ __("Enter one of your recovery codes and press 'Login'.") }}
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
                <label for="recovery_code">{{ __('Code') }}</label>
                <input id="recovery_code" name="recovery_code" type="text" required autofocus autocomplete="off" x-ref="recovery_code" />
            </div>

            <x-button>{{ __('Login') }}</x-button>
        </form>
    </div>
</section>
@endsection
