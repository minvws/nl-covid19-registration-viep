@extends('layouts.app')

@section('content')
    <article>
        <div>
            <h1>{{ $screening->email }}</h1>
            <p>{{ $screening->name }}</p>

            <hr>

            <x-screening-table :screening="$screening" :readonly=true />

            <x-screening-history-table :screening="$screening" />

            <x-screening-raw-data :screening="$screening" />

        </div>
    </article>
@endsection
