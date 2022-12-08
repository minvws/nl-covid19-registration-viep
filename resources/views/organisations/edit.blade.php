@extends('layouts.app')

@section('content')

<article>
    <div>

        <h1>{{__('Update organisation')}} {{ $organisation->email }}</h1>

        @if ($errors->any())
            <div class="error">
                {{__('There was an error during validation of the data')}}
            </div>
        @endif

        <div class="horizontal-scroll">
            <table>
                <caption>Organisatie-overzicht:</caption>
                <tr>
                    <td>{{__('Name')}}</td>
                    <td>{{$organisation->name}}</td>
                </tr>
            </table>
        </div>

        <form method=POST action={{ route("organisations.${route}.account", ['id' => $organisation->id])}} class="horizontal-view">
            @csrf
            <fieldset>
                <legend>{{__('Data')}}</legend>
                <div>
                    <label for="account.name">{{__('Name')}}</label>
                    <input id="account.name" name="account[name]" placeholder="" type="text" value="{{ $organisation->name ?? '' }}">
                    <x-input-error for="account.name" id="account.name_error" />
                </div>
            </fieldset>
            <button type="submit">{{__('Update account data')}}</button>
        </form>

    </div>
</article>
@endsection
