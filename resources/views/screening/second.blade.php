@extends('layouts.app')

@section('head')
<script nonce="{{ csp_nonce() }}">
    const field_checks = {{ Js::from($screening->field_checks ?? []) }};
</script>
@endsection

@section('content')
    <article>
        <div>
            <p class="explanation">This is the second screening. You can accept or reject the request, or move it back to the first screening.</p>
            <br>
            <br>
            <br>

            @if(Session::has('success'))
                <p class="success">{{Session::get('success')}}</p>
            @endif
            @if(Session::has('error'))
                <p class="error">{{Session::get('error')}}</p>
            @endif

            <x-screening-table :screening="$screening" />

            <x-screening-todo :screening="$screening" />

            <div class="tiles column-3">
              <div role="group">
                  <form method="post" class="js_state_change" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <textarea name="remark" placeholder="Reason for rejection"></textarea>
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::REJECTED}}">
                      <input type="submit" value="Reject screening">
                      <br>
                  </form>
              </div>
                <div role="group">
                    <form method="post" class="js_state_change" action="{{route('screening.update', ['id' => $screening->id])}}">
                        @csrf
                        <textarea name="remark" placeholder="Reason for return"></textarea>
                        <input type="hidden" name="new_state" value="{{\App\Models\Screening::FIRST}}">
                        <input type="submit" value="Return to first screening">
                        <br>
                    </form>
                </div>
                <div role="group">
                    <form method="post" class="js_state_change" action="{{route('screening.update', ['id' => $screening->id])}}">
                        @csrf
                        <input type="hidden" name="new_state" value="{{\App\Models\Screening::APPROVED}}">
                        <input type="submit" value="Approve screening">
                        <br>
                    </form>
                </div>
            </div>

            <x-screening-history-table :screening="$screening" />

            <x-screening-raw-data :screening="$screening" />

        </div>
    </article>
@endsection
