@extends('layouts.app')

@section('head')
<script nonce="{{ csp_nonce() }}">
    const field_checks = {{ Js::from($screening->field_checks ?? []) }};
</script>
@endsection

@section('content')
    <article>
        <div>
            <p class="explanation" role="group" aria-label="{{__('explanation') }}">{{__('This is the second screening. You can accept or reject the request, or move it back to the first screening.')}}</p>

            @if(Session::has('success'))
                <p class="success">{{Session::get('success')}}</p>
            @endif
            @if(Session::has('error'))
                <p class="error" role="group" aria-label="{{__('error') }}">{{Session::get('error')}}</p>
            @endif

            <x-screening-table :screening="$screening" />

            <x-screening-todo :screening="$screening" />

            <div class="tiles column-3">
              <div role="group">
                  <form method="post" class="js_state_change" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <textarea name="remark" placeholder="{{__('Reason for rejection')}}"></textarea>
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::REJECTED}}">
                      <input type="submit" value="{{__('Reject screening')}}">
                  </form>
              </div>
                <div role="group">
                    <form method="post" class="js_state_change" action="{{route('screening.update', ['id' => $screening->id])}}">
                        @csrf
                        <textarea name="remark" placeholder="{{__('Reason for return')}}"></textarea>
                        <input type="hidden" name="new_state" value="{{\App\Models\Screening::FIRST}}">
                        <input type="submit" value="{{__('Return to first screening')}}">
                    </form>
                </div>
                <div role="group">
                    <form method="post" class="js_state_change" action="{{route('screening.update', ['id' => $screening->id])}}">
                        @csrf
                        <input type="hidden" name="new_state" value="{{\App\Models\Screening::APPROVED}}">
                        <input type="submit" value="{{__('Approve screening')}}">
                    </form>
                </div>
            </div>

            <x-history-table :historable="$screening" />

            <x-screening-raw-data :screening="$screening" />

        </div>
    </article>
@endsection
