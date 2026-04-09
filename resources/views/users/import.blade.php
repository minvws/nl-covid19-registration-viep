@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('Import CSV or Excel sheet')}}</h1>
        <form action="{{ route("users.${route}.import") }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label for="file">{{__('File')}}</label>
            <input name="file" id="fileSelect" required type="file" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" />
            <button class="button">{{__('Import')}}</button>
        </form>


        <div class="explanation" role="group" aria-label="{{__('explanation') }}">
            <span>{{__('Explanation:')}}</span>
            <h2>{{__('Quickstart')}}</h2>
            <ol>
                <li>{{__('Upload your file in CSV or Microsoft Excel format')}}</li>
                <li>{{__('Do NOT use a header line')}}</li>
                <li>{{__('Use the fields as stated below')}}</li>
            </ol>
        </div>

        <img src="{{ asset('img/excel-upload.jpg') }}" alt="excel screenshot">
    </div>
</article>

@endsection
