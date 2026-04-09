<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex,nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', '') }}</title>
    <link rel="preload" media="screen and (min-width: 768px)" href="{{ asset('huisstijl/img/ro-logo.svg') }}" as="image">
    <link href="{{ asset('huisstijl/img/favicon.ico') }}" rel="shortcut icon">
    <script defer src="{{ asset('js/form-help.min.js') }}"></script>
    @vite(['resources/js/app.js', 'resources/scss/app.scss'])
</head>
<body>
<header>
    <a href="#main-content" class="button focus-only">{{__('Skip to content')}}</a>

    <section class="page-meta">
        <x-language />
    </section>

    <a href="/" class="ro-logo" aria-label="{{__('Rijksoverheid logo, go to the VIEP homepage')}}">
        <img src="{{ asset('huisstijl/img/ro-logo.svg') }}" alt="Logo Rijksoverheid">
        Rijksoverheid
    </a>

    <nav data-open-label="Menu" data-close-label="Sluit menu" data-media="(min-width: 60rem)" aria-label="{{__('Main navigation')}}">
        <div>
            <ul>
                <li><a href="/" aria-current="page">VIEP</a></li>
            </ul>
        </div>
    </nav>
</header>
<main id="main-content" tabindex="-1">
    @yield('content')
</main>
<footer>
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
