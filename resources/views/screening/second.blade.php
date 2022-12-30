@extends('layouts.app')

@section('content')
    <article>
        <div>
            <p class="explanation">This screening is second screening page. You can either accept or reject the request.</p>
            <br>
            <br>
            <br>


            <dl>
              <div>
                <dt>Naam</dt>
                <dd>{{$screening->name}}</dd>
              </div>

              <div>
                <dt>Email</dt>
                <dd>{{$screening->email}}</dd>
              </div>

                <div>
                  <dt>Organisation</dt>
                  <dd>{{$screening->organisation}}</dd>
                </div>

              <div>
                <dt>Aanmelddatum</dt>
                <dd>{{$screening->created_at->format('d-m-Y h:i:s')}}</dd>
              </div>
            </dl>

            <code><pre>{{json_encode($screening->request_data, JSON_PRETTY_PRINT)}}</pre></code>


            <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                @csrf
                <input type="hidden" name="new_state" value="{{\App\Models\Screening::APPROVED}}">
                <input type="submit" value="Approve request">
            </form>

            <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                @csrf
                <textarea name="remark" placeholder="Reason for rejection"></textarea>
                <input type="hidden" name="new_state" value="{{\App\Models\Screening::REJECTED}}">
                <input type="submit" value="Reject request">
            </form>

            <hr>

            <x-screening-history-table :screening="$screening" />

            <x-screening-raw-data :screening="$screening" />

        </div>
    </article>
@endsection
