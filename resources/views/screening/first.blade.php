@extends('layouts.app')

@section('content')
    <article>
        <div>
            <p>This screening is first screening page. You can move it to second screening or reject it directly.</p>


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
                <input type="hidden" name="new_state" value="{{\App\Models\Screening::SECOND}}">
                <input type="submit" value="Accept request for second screening">
            </form>

            <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                @csrf
                <textarea name="remark" placeholder="Reason for rejection"></textarea>
                <input type="hidden" name="new_state" value="{{\App\Models\Screening::REJECTED}}">
                <input type="submit" value="Reject request">
            </form>

            <hr>

            <table>
                <caption>Screening history:</caption>
                <thead>
                  <tr>
                    <th scope="col">Naam</th>
                    <th scope="col">Datum/Tijd:</th>
                    <th scope="col">Actie</th>
                    <th scope="col">Commentaar</th>
                  </tr>
                </thead>
                <tbody>
                @foreach ($screening->history as $history)
                  <tr>
                    <td>{{$history->user->email }}</td>
                    <td>{{$history->created_at }}</td>
                      <td>{{$history->action }}</td>
                      <td>{{$history->remark }}</td>
                  </tr>
                    @endforeach
                </tbody>
              </table>

        </div>
    </article>
@endsection
