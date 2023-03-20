@extends('layouts.app')

@section('content')

    <article>
        <div>

            <h1>{{__('Modify BRBA organisation')}} {{ $organisation->label }}</h1>

            @if ($errors->any())
                <div class="error" role="group" aria-label="{{__('error') }}">
                    {{__('An error occurred while validating the data')}}
                </div>
            @endif

            <form method=POST action={{ route("brba.organisation.edit", ['id' => $organisation->id])}} class="horizontal-view">
                @csrf
                <fieldset>
                    <legend>{{__('Account data')}}</legend>
                    <div>
                        <label for="label">{{__('Name')}}</label>
                        <input id="label" name="name" placeholder="" type="text"
                               value="{{ old('name') ?? $organisation->label ?? '' }}">
                        <x-input-error for="name" id="name_error"/>
                    </div>
                    <div>
                        <label for="agb_code">{{__('AGB Code ')}}</label>
                        <input id="agb_code" name="agb_code" placeholder="" type="text"
                               value="{{ old('agb_code') ?? $organisation->agb_code ?? '' }}">
                        <x-input-error for="agb_code" id="agb_code_error"/>
                    </div>

                </fieldset>
                <button type="submit">{{__('Update account data')}}</button>
            </form>

        </div>
    </article>
@endsection
