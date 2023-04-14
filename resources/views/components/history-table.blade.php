<table>
    <caption>@lang('Screening history'):</caption>
    <thead>
        <tr>
            <th scope="col">@lang('By')</th>
            <th scope="col">@lang('Date/Time'):</th>
            <th scope="col">@lang('Action')</th>
            <th scope="col">@lang('Remark')</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($historable->histories->reverse() as $history)
            <tr>
                <td>{{$history->user?->email }}</td>
                <td>{{$history->created_at }}</td>
                <td>{{$history->action }}</td>
                <td>{!! nl2br($history->remark) !!}</td>
            </tr>
        @endforeach
    </tbody>
</table>
