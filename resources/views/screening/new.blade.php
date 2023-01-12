@extends('layouts.app')

@section('head')
<script nonce="{{ csp_nonce() }}">
    const field_checks = {{ Js::from($screening->field_checks ?? []) }};
</script>
@endsection

@section('content')
    <article>
        <div>
            <p class="explanation">This screening is new. You can move it to first screening or reject it directly.</p>
            <br>
            <br>
            <br>

            <x-screening-table-readonly :screening="$screening" />

            <div class="tiles column-2">
              <div role="group">
                  <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::FIRST}}">
                      <input type="submit" value="Move request to first screening">
                  </form>
              </div>

              <div role="group">
                  <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <textarea name="remark" placeholder="Reason for rejection"></textarea>
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::REJECTED}}">
                      <input type="submit" value="Reject request">
                  </form>
              </div>
            </div>

            <x-screening-history-table :screening="$screening" />

            <x-screening-raw-data :screening="$screening" />


        </div>
    </article>
@endsection
