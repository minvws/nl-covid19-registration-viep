@extends('layouts.app')

@section('content')
    <section>
        <div>
            <h1>{{__('VIEP - User management for BRBA')}}</h1>
            <p>{{__('Overarching user management for creating and maintaining user accounts within BRBA.')}}</p>
        </div>
    </section>

    <section class="background-color-offset">
        <div class="column-3">

            @role([\App\Role::VIEP_USER_MANAGEMENT])
            <div>
                <h2 id="viep-management-heading">{{ __('VIEP management') }}</h2>
                <nav aria-labelledby="viep-management-heading">
                    <ul>
                        @role([\App\Role::VIEP_USER_MANAGEMENT])
                        <li><a href="{{ route('users.viep.overview') }}">{{__('Users')}}</a></li>
                        @endrole
                    </ul>
                </nav>
            </div>
            @endrole

            @role([\App\Role::BRBA_USER_MANAGEMENT, \App\Role::BRBA_PASSWORD_RESET])
            <div>
                <h2 id="brba-management-heading">{{ __('BRBA management') }}</h2>
                <nav aria-labelledby="brba-management-heading">
                    <ul>
                        @role([\App\Role::BRBA_USER_MANAGEMENT])
                        <li><a href="{{ route('users.brba.overview') }}">{{__('Users')}}</a></li>
                        @endrole
                        @role([\App\Role::BRBA_USER_MANAGEMENT])
                        <li><a href="{{ route('brba.organisation.overview') }}">{{__('Organisations')}}</a></li>
                        @endrole
                        @role([\App\Role::BRBA_PASSWORD_RESET])
                        <li><a href="{{ route('brba.accountjob.overview') }}">{{__('Password reset')}}</a></li>
                        @endrole
                        @if (config('feature-flag.brba_screening_enabled'))
                        @role([\App\Role::SCREENING])
                        <li><a href="{{ route('screening.overview') }}">{{__('Screenings')}}</a></li>
                        @endrole
                        @endif
                    </ul>
                </nav>
            </div>
            @endrole

            @role([\App\Role::HPK_CODE_MANAGEMENT, \App\Role::SCREENING, \App\Role::GENERAL_NOTIFICATIONS_MANAGEMENT])
            <div>
                <h2 id="miscellaneous">{{ __('Misc stuff') }}</h2>
                <nav aria-labelledby="miscellaneous-heading">
                    <ul>
                        @role([\App\Role::HPK_CODE_MANAGEMENT])
                        <li><a href="{{ route('vaccineBatches.overview') }}">{{__('HKP Codes')}}</a></li>
                        @endrole
                        @role([\App\Role::GENERAL_NOTIFICATIONS_MANAGEMENT])
                        <li><a href="{{ route('general-notifications.overview') }}">{{__('General Notifications')}}</a></li>
                        @endrole
                    </ul>
                </nav>
            </div>
            @endrole

        </div>
    </section>


@endsection
