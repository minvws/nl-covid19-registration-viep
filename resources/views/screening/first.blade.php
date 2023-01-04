@extends('layouts.app')

<script>
    const response_data = {{ Js::from($screening->response_data ?? []); }};
</script>

@section('content')

    <article>
        <div>
            <p class="explanation">This screening is first screening page. You can move it to second screening or reject it directly.</p>
            <br>
            <br>
            <br>

            <x-screening-table :screening="$screening" />


            <div class="tiles column-2">
              <div role="group">
                  <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::SECOND}}">
                      <input type="submit" value="Accept request for second screening">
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


            <hr>

            <x-screening-history-table :screening="$screening" />

            <x-screening-raw-data :screening="$screening" />

        </div>
    </article>
@endsection
