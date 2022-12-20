@extends('layouts.app')

@section('content')
    <article>
        <div>
            <p>This screening is closed. You can only reopen it if it has been rejected. In that case, it will be reset to pending.</p>


            <dl>
              <div>
                <dt>Status</dt>
                <dd>{{$screening->status}}</dd>
              </div>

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


            @if ($screening->status == \App\Models\Screening::REJECTED)
                <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                    @csrf
                    <textarea name="remark" placeholder="Reason for reopening"></textarea>
                    <input type="hidden" name="new_state" value="{{\App\Models\Screening::PENDING}}">
                    <input type="submit" value="Reopen request">
                </form>
            @endif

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
