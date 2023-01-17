@extends('layouts.app')

@section('content')
    <article>
        <div>
            <h1>{{ __('2 factor recovery codes') }}</h1>
            @if($user->hasEnabledTwoFactorAuthentication())
                <p>{{ __('2 factor recovery codes can be used when you dont have your phone at hand. You can use the recovery code to login. Recovery codes are single use only, and are replaced by a new recovery code when they are used. Only the following recovery codes are valid.') }}</p>
                <ol>
                    @if (auth()->user()->two_factor_recovery_codes)
                    @foreach(auth()->user()->recoveryCodes() as $recoveryCode)
                        <li>{{ $recoveryCode }}</li>
                    @endforeach
                    @else
                        <li>{{ __('No recovery codes available.') }}</li>
                    @endif
                </ol>
            @else
                <p>{{ __('2 factor security is not activated for your account') }}</p>
            @endif
            <a class="button secondary" href="{{ route("profile.generate-recovery-codes")}}">{{__('Generate new recovery codes')}}</a>
        </div>
    </article>
@endsection
