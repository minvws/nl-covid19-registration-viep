@extends('layouts.app')

@section('content')

<article>
    <div>
        @if ($errors->importValidation->any())
            @foreach ($errors->importValidation->messages() as $lineNumber => $errorMessages)
            <div class="error" role="group" aria-label="{{__('error') }}">
                <p>{{ __('The following validation errors have been found in line number :lineNumber', ['lineNumber' => $lineNumber]) }}</p>
                <ul>
                    @foreach ($errorMessages as $errorMessage)
                        <li>{{ $errorMessage }}</li>
                    @endforeach
                </ul>
            </div>
            @endforeach
        @endif

        @if ($errors->fileUpload->any())
            <div class="error" role="group" aria-label="{{__('error') }}">
                <ul>
                    @foreach ($errors->fileUpload->messages() as $errorMessages)
                        @foreach ($errorMessages as $errorMessage)
                            <li>{{ $errorMessage }}</li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        @endif

        <h1>{{__('Import CSV')}}</h1>
        <form action="{{ route("users.brba.store_csv") }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label for="file">{{__('File')}}</label>
            <input name="file" id="fileSelect" required type="file" accept=".csv" />
            <x-historable-button fieldsetPrefix="import-" remarkPlaceholder="{{__('Please enter reason for :action. E.G. Ticket #', ['action' => 'importing Users'])}}">
                {{__('Import')}}
            </x-historable-button>
        </form>

        <div class="explanation" role="group" aria-label="{{__('Explanation')}}">
            <span>{{__('Explanation')}}:</span>
            <h2>{{__('Quickstart')}}</h2>
            <ol>
                <li>{{__('Upload your file in CSV format')}}</li>
                <li>{{__('Do NOT use a header line')}}</li>
                <li>{{__('Use “;” as the field separator')}}</li>
                <li>
                    {{__('Use the following field order')}} <br>
                    <code>"{{__('Email')}}";"{{__('Name')}}";"{{__('Company/Location')}}";"{{__('Street')}}";"{{__('Housenumber')}}";"{{__('Zipcode')}}";"{{__('City')}}";"{{__('Country')}}";"{{__('Phone')}}"</code>
                </li>
                <li>
                    {{__('Example line')}} <br>
                    <code>"info@example.org";"Example organization";"Company location";"Example street";"5";"2020AB";"Amsterdam";"NL";"020-012345678"</code>
                </li>
            </ol>
        </div>
    </div>
</article>

@endsection
