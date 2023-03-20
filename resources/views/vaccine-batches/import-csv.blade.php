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

        <h1>{{__('Import CSV')}}</h1>
        <form action="{{ route("vaccineBatches.import_csv") }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label for="file">{{__('File')}}</label>
            <input name="file" id="fileSelect" required type="file" accept=".csv" />

            <fieldset>
                <div>
                    <label for="remark">{{__('Remark')}}</label>
                    <textarea id="remark" name="remark" placeholder="@lang('Please enter reason for :action. E.G. Ticket #', ['action' => 'importing vaccine batch'])"></textarea>
                </div>
            </fieldset>

            <button class="button">{{__('Import')}}</button>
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
                    <code>"{{__('HPK code')}}";"{{__('Product name')}}";"{{__('Batch / Lot number')}}";"{{__('Entry date')}}";"{{__('Expiration date')}}"</code>
                </li>
                <li>
                    {{__('Example line')}} <br>
                    <code>2924528;"COVID-19 VACCIN PFIZER INJVLST 0,3ML";"EJ6795";04-01-2021;30-04-2021</code>
                </li>
            </ol>
        </div>
    </div>
</article>

@endsection
