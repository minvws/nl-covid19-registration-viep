@extends('layouts.guest')

@section('content')
    <section class="layout-authentication">
        <div>
            <div class="warning" role="group" aria-label="{{__('warning') }}">
                <span>{{__('warning:')}}</span>
                <h1>{{$title}}</h1>
                <p>{{__("Something went wrong. Please contact our support desk at helpdesk@brba.nl")}}</p>

                <span class="de-emphasized">({{now()}})</span>
            </div>
        </div>
    </section>
@endsection
