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
    <link rel="stylesheet" href="{{ url('huisstijl/css/app.css') }}">
    <link rel="stylesheet" href="{{ url('huisstijl/css/pagination.css') }}">
    <link rel="stylesheet" href="{{ url('css/app.css') }}">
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
            <nav data-open-label="Menu" data-close-label="Sluit menu" data-media="(min-width: 63rem)" aria-label="{{__('Main navigation')}}">
                <ul>
                    <li><a href="/">VIEP</a></li>
                    @role([\App\Role::VIEP_USER_MANAGEMENT])
                    <x-nav-item :route="'users.viep.overview'">{{__('VIEP Users')}} </x-nav-item>
                    @endrole

                    @role([\App\Role::BRBA_USER_MANAGEMENT])
                    <x-nav-item :route="'users.brba.overview'">{{__('BRBA Users')}} </x-nav-item>
                    <x-nav-item :route="'pdf.brba.overview'">{{__('BRBA PDF')}} </x-nav-item>
                    @endrole

                    @role([\App\Role::BRBA_PASSWORD_RESET])
                    <x-nav-item :route="'brba.accountjob.overview'">{{__('BRBA Reset')}} &nbsp;<span class="message-counter" aria-label="Nieuwe reset requests"><x-account-request-count/></span></x-nav-item>
                    @endrole

                    @role([\App\Role::HPK_CODE_MANAGEMENT])
                    <x-nav-item :route="'vaccineBatches.overview'">{{__('HPK Codes')}} </x-nav-item>
                    @endrole

                    @role([\App\Role::SCREENING])
                    <x-nav-item :route="'screening.overview'">{{__('BRBA Screenings')}} &nbsp;<span class="message-counter" aria-label="Nieuwe screenings"><x-screening-count/></span></x-nav-item>
                    @endrole

                    @role([\App\Role::GENERAL_NOTIFICATIONS_MANAGEMENT])
                    <x-nav-item :route="'general-notifications.overview'">{{__('General Notifications')}} </x-nav-item>
                    @endrole

                </ul>
            </nav>
            @auth
            <div>
                <a href="{{ route('logout') }}" class="button">{{__('Logout')}}</a>
            </div>
            @endif
        </div>
    </section>

    @if (App::get(\App\Services\Api\ApiServiceInterface::class)->isAvailable() === false)
    <div class="error" role="group" aria-label="foutmelding">
      <span>Connectie met de API is mislukt. Probeer het later opnieuw.</span>
    </div>
    @endif

</header>
<main id="main-content" tabindex="-1">

    <x-general-notifications />

    @if(Session::has('message'))
        <p class="{{ Session::get('class', 'confirmation') }} no-print">
            {{ Session::get('message') }}
        </p>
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
