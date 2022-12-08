@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'error']) }}>
        <span>foutmelding:</span>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
