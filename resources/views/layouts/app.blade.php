<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex,nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', '') }}</title>
    <link rel="preload" media="screen and (min-width: 768px)" href="/huisstijl/img/ro-logo.svg" as="image">
    <link rel="preload" href="/huisstijl/fonts/RO-SansWebText-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/huisstijl/fonts/RO-SansWebText-Bold.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ url('huisstijl/css/pagination.css') }}">
    <link rel="stylesheet" href="{{ url('css/app.css') }}">
    <link rel="stylesheet" href="{{ url('css/colors.css') }}">
    <link href="/huisstijl/img/favicon.ico" rel="shortcut icon">
    <script defer src="/js/form-help.min.js"></script>
    <script defer src="/js/navigation.min.js"></script>
    <script src="{{ url('js/app.js') }}"></script>
    <script defer src="/js/filters.min.js"></script>

    @yield('head')
</head>
<body>
<header class="no-print">
    <a href="#main-content" class="button focus-only">{{__('Skip to content')}}</a>

    <section class="page-meta">
        <x-language />
    </section>

    <x-header />

    <section>
        <div>
            <nav data-open-label="Menu" data-close-label="Sluit menu"  aria-label="{{__('Main navigation')}}" aria-expanded="true">
                <div>
                    <ul>
                        <li><a href="/">{{__('Home')}}</a></li>

                        @if (config('feature-flag.brba_requests_enabled'))
                        @role([\App\Role::BRBA_PASSWORD_RESET])
                        <x-nav-item :route="'brba.accountjob.overview'">{{__('Account requests')}}<span class="message-counter" aria-label="Nieuwe reset requests"><x-account-request-count/></span></x-nav-item>
                        @endrole
                        @endif

                        @if (config('feature-flag.brba_screening_enabled'))
                        @role([\App\Role::SCREENING])
                        <x-nav-item :route="'screening.overview'">{{__('Screenings')}}<span class="message-counter" aria-label="Nieuwe screenings"><x-screening-count/></span></x-nav-item>
                        @endrole
                        @endif

                        @role([\App\Role::HPK_CODE_MANAGEMENT])
                        <x-nav-item :route="'vaccineBatches.overview'">{{__('HPK Codes')}}</x-nav-item>
                        @endrole

                        @role([\App\Role::BRBA_USER_MANAGEMENT])
                        <x-nav-item :route="'brba.organisation.overview'">{{__('Organisations')}}</x-nav-item>
                        @endrole

                        @role([\App\Role::GENERAL_NOTIFICATIONS_MANAGEMENT])
                        <x-nav-item :route="'general-notifications.overview'">{{__('General Notifications')}}</x-nav-item>
                        @endrole

                        @role([\App\Role::BRBA_USER_MANAGEMENT])
                        <x-nav-item :route="'users.brba.overview'">{{__('Users')}}</x-nav-item>
                        @endrole

                    </ul>

                    <ul>
                        @role([\App\Role::VIEP_USER_MANAGEMENT])
                        <x-nav-item :route="'users.viep.overview'">{{__('VIEP Users')}}</x-nav-item>
                        @endrole

                        <li><a href="{{ route('logout') }}" class="button">{{__('Logout')}}</a></li>
                    </ul>
                </div>
            </nav>
            @auth

            @endif
        </div>
    </section>

    @if (App::get(\App\Services\Api\ApiServiceInterface::class)->isAvailable() === false)
    <div class="error" role="group" aria-label="{{__('error') }}">
      <p><span>{{__('Error') }}:</span> Connectie met de API is mislukt. Probeer het later opnieuw.</p>
    </div>
    @endif

</header>
<main id="main-content" tabindex="-1">

    <x-general-notifications />

    @if(Session::has('message'))
        <section class="{{ Session::get('class', 'confirmation') }} no-print" role="group" aria-label="{{ __(Session::get('class', 'confirmation')) }}">
            <div>
                <span>{{  __(Session::get('class', 'confirmation')) }}:</span> {{ Session::get('message') }}
            </div>
        </section>
    @endif

    @yield('content')
</main>
<footer class="no-print">
    <div>
        <span>De Rijksoverheid. Voor Nederland</span>

        <div class="meta">
            <p>
                {{ __('Version')}}
                {{ App\Http\Kernel::applicationVersion() }}
            </p>
        </div>
    </div>
</footer>
</body>
</html>
