@extends('layouts.guest')

@section('content')
    <section class="auth">
        <div>
            <div class="warning" role="group" aria-label="waarschuwing">
                <span>Waarschuwing:</span>
                <h1>@yield('title')</h1>
                <p>@yield('message')</p>
            </div>
        </div>
    </section>
@endsection
