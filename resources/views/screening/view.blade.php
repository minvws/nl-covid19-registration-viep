@extends('layouts.app')

@section('content')
    <article>
        <div>
            <h1>{{ $screening->email }}</h1>
            <p>{{ $screening->name }}</p>


            <hr>


            <table>
                <caption>History:</caption>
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
