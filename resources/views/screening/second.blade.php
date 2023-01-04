@extends('layouts.app')

<script>
    const response_data = {{ Js::from($screening->response_data ?? []) }};
</script>

@section('content')
    <article>
        <div>
            <p class="explanation">This screening is second screening page. You can either accept or reject the request.</p>
            <br>
            <br>
            <br>

            <x-screening-table :screening="$screening" />

            <div class="tiles column-2">
              <div role="group">
                  <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::APPROVED}}">
                      <input type="submit" value="Approve screening">
                  </form>
              </div>

              <div role="group">
                  <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <textarea name="remark" placeholder="Reason for rejection"></textarea>
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::REJECTED}}">
                      <input type="submit" value="Reject screening">
                  </form>
              </div>
            </div>

            <x-screening-history-table :screening="$screening" />

            <x-screening-raw-data :screening="$screening" />

        </div>
    </article>
@endsection
