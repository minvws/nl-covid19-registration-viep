@extends('layouts.guest')

@section('content')
    <section class="layout-authentication">
        <div>
            <div class="warning" role="group" aria-label="{{__('warning') }}">
                <span>{{__('warning:')}}</span>
                <h1>@yield('title')</h1>
                <p>@yield('message')</p>
            </div>
        </div>
    </section>
@endsection
