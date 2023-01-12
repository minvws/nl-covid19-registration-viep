@extends('layouts.app')

@section('head')
<script nonce="{{ csp_nonce() }}">
    const field_checks = {{ Js::from($screening->field_checks ?? []) }};
</script>
@endsection

@section('content')
    <article>
        <div>
            <p class="explanation">This screening is closed. You can only reopen it if it has been rejected. In that case, it will be reset to new.</p>
            <br>
            <br>
            <br>

            <x-screening-table-readonly :screening="$screening" />

            @if ($screening->status == \App\Models\Screening::REJECTED)
                <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                    @csrf
                    <textarea name="remark" placeholder="Reason for reopening"></textarea>
                    <input type="hidden" name="new_state" value="{{\App\Models\Screening::NEW}}">
                    <input type="submit" value="Reopen request">
                </form>
            @endif

            <hr>

            <x-screening-history-table :screening="$screening" />

            <x-screening-raw-data :screening="$screening" />

        </div>
    </article>
@endsection
