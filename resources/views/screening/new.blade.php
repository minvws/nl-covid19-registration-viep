@extends('layouts.app')

@section('head')
<script nonce="{{ csp_nonce() }}">
    const field_checks = {{ Js::from($screening->field_checks ?? []) }};
</script>
@endsection

@section('content')
    <article>
        <div>
          <section>
            <p class="explanation" role="group" aria-label="{{__('explanation') }}"><span>{{__('explanation') }}:</span> {{__('This screening is new. You can move it to first screening or reject it directly.')}}</p>

            <x-screening-table-readonly :screening="$screening" />

            <h2>Actions</h2>
            <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}" class="inline">
                @csrf
                <input type="hidden" name="new_state" value="{{\App\Models\Screening::FIRST}}">
                <input type="submit" value="{{__('Move request to first screening')}}">
            </form>

            <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}" class="horizontal-view">
                @csrf
                <div>
                  <label for="rejection-reason">{{__('Reason for rejection')}}</label>
                  <textarea name="remark" placeholder="{{__('Reason for rejection')}}" id="rejection-reason"></textarea>
                  <input type="hidden" name="new_state" value="{{\App\Models\Screening::REJECTED}}">
                </div>
                <input type="submit" value="{{__('Reject request')}}">
            </form>
          </section>

          <section>
            <x-history-table :historable="$screening" />
          </section>

          <section>
            <x-screening-raw-data :screening="$screening" />
          </section>

        </div>
    </article>
@endsection
