@extends('layouts.app')

@section('content')

<article><div>

        <h1>{{__('Import report')}}</h1>

        <table>
            <thead>
            <tr>
                <th>{{__('Line')}}</th>
                <th>{{__('Email')}}</th>
                <th>{{__('Name')}}</th>
                <th>{{__('Completed')}}</th>
                <th>{{__('Status')}}</th>
            </thead>
            <tbody>
@foreach ($results as $result)
            <tr class="{{$result->getResult() ? "confirmation" : "error"}}">
                <td>{{$result->getLineNr()}}</td>
                <td>{{$result->getEmail()}}</td>
                <td>{{$result->getName()}}</td>
                <td>{{$result->getResult() ? "success" : "error"}}</td>
                <td>{{$result->getDescription()}}</td>
            </tr>
@endforeach
            </tbody>
        </table>
    </div></article>

@endsection
