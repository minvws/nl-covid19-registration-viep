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
    @foreach ($screening->history->reverse() as $history)
      <tr>
        <td>{{$history->user->email }}</td>
        <td>{{$history->created_at }}</td>
          <td>{{$history->action }}</td>
          <td>{!! nl2br($history->remark) !!}</td>
      </tr>
        @endforeach
    </tbody>
  </table>
