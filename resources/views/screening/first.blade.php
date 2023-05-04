@extends('layouts.app')

@section('head')
<script nonce="{{ csp_nonce() }}">
    const field_checks = {{ Js::from($screening->field_checks ?? []) }};
</script>
@endsection

@section('content')

    <article>
        <div>
            <p class="explanation" role="group" aria-label="{{__('explanation') }}">{{__('This screening is first screening page. You can move it to second screening or reject it directly.')}}</p>

            <x-screening-table :screening="$screening" />

            <x-screening-todo :screening="$screening" />


            <div class="tiles column-2">
                <div role="group">
                    <form class="js_state_change" method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                        @csrf
                        <textarea name="remark" placeholder="{{__('Reason for rejection')}}"></textarea>
                        <input type="hidden" name="new_state" value="{{\App\Models\Screening::REJECTED}}">
                        <input type="submit" value="{{__('Reject request')}}">
                    </form>
                </div>
                <div role="group">
                  <form method="post" class="js_state_change" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::SECOND}}">
                      <input type="submit" value="{{__('Accept request for second screening')}}">
                  </form>
                </div>
            </div>


            <hr>

            <x-history-table :historable="$screening" />

            <x-screening-raw-data :screening="$screening" />

        </div>
    </article>
@endsection
