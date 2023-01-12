@extends('layouts.app')

@section('content')
    <section>
        <div>
            <h1>{{__('VIEP - User management for BRBA')}}</h1>
            <p>{{__('Overarching user management for creating and maintaining user accounts within BRBA.')}}</p>
        </div>
    </section>

    <section class="bg-color-offset">
        <div class="column-3">

            @role([\App\Role::VIEP_USER_MANAGEMENT])
            <div>
                <h1>{{ __('VIEP management') }}</h1>
                <nav>
                    <ul>
                        @role([\App\Role::VIEP_USER_MANAGEMENT])
                        <li><a href="{{ route('users.viep.overview') }}">{{__('VIEP Users')}}</a></li>
                        @endrole
                    </ul>
                </nav>
            </div>
            @endrole

            @role([\App\Role::BRBA_USER_MANAGEMENT, \App\Role::BRBA_PASSWORD_RESET])
            <div>
                <h1>{{ __('BRBA management') }}</h1>
                <nav>
                    <ul>
                        @role([\App\Role::BRBA_USER_MANAGEMENT])
                        <li><a href="{{ route('users.brba.overview') }}">{{__('BRBA Users')}}</a></li>
                        @endrole
                        @role([\App\Role::BRBA_USER_MANAGEMENT])
                        <li><a href="{{ route('brba.organisation.overview') }}">{{__('BRBA Organisations')}}</a></li>
                        @endrole
                        @role([\App\Role::BRBA_PASSWORD_RESET])
                        <li><a href="{{ route('brba.accountjob.overview') }}">{{__('BRBA Password reset')}}</a></li>
                        @endrole
                        @role([\App\Role::SCREENING])
                        <li><a href="{{ route('screening.overview') }}">{{__('BRBA Screenings')}}</a></li>
                        @endrole
                    </ul>
                </nav>
            </div>
            @endrole

            @role([\App\Role::HPK_CODE_MANAGEMENT, \App\Role::SCREENING, \App\Role::GENERAL_NOTIFICATIONS_MANAGEMENT])
            <div>
                <h1>{{ __('Misc stuff') }}</h1>
                <nav>
                    <ul>
                        @role([\App\Role::HPK_CODE_MANAGEMENT])
                        <li><a href="{{ route('vaccineBatches.overview') }}">{{__('HKP Codes')}}</a></li>
                        @endrole
                        @role([\App\Role::SCREENING])
                        <li><a href="{{ route('screening.overview') }}">{{__('Screening')}}</a></li>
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
