@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('Create new organisation')}}</h1>
        <form action="" method="post" class="horizontal-view">
            @csrf
            <fieldset>
                <legend>{{__('Organisation')}}</legend>

                <div>
                    <label for="name">{{__('Name')}}</label>
                    <input id="name" name="name" placeholder="{{__('My organisation')}}" type="text" value="{{ old('name') }}">
                    <x-input-error for="name" id="name_error" />
                </div>
            </fieldset>

            <button type="submit">{{__('Submit')}}</button>
        </form>
    </div>
</article>
@endsection
