@extends('layouts.guest')

@section('content')
    <section class="auth">
        <div>
            <div class="warning" role="group" aria-label="waarschuwing">
                <span>Waarschuwing:</span>
                <h1>{{$title}}</h1>
                <p>{{__("Something went wrong. Please contact our support desk at helpdesk@hkvi.nl")}}</p>

                <span class="de-emphasized">({{now()}})</span>
            </div>
        </div>
    </section>
@endsection
