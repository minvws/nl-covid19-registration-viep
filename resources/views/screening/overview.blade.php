@extends('layouts.app')

@section('head')
<script nonce="{{ csp_nonce() }}">
    const field_checks = {{ Js::from($screening->field_checks ?? []) }};
</script>
@endsection

@section('content')
    <article>
        <div>
            <h1>{{__('Screening Overview')}}</h1>

            <div class="tabs">
                <ul>
                    <li>
                        <a id="overviewButton" href="{{route('screening.overview')}}" @if(request()->query('state', 'all') === 'all') aria-current="page" @endif>{{__('All')}} ({{$counts['all']}})</a>
                    </li>
                    <li>
                        <a id="newButton" href="{{route('screening.overview', ['state' => 'new'])}}" @if(request()->query('state') === 'new') aria-current="page" @endif>{{__('New')}} ({{$counts['new']}})</a>
                    </li>
                    <li>
                        <a id="firstButton" href="{{route('screening.overview', ['state' => 'first'])}}" @if(request()->query('state') === 'first') aria-current="page" @endif>{{__('First')}} ({{$counts['first']}})</a>
                    </li>
                    <li>
                        <a id="secondButton" href="{{route('screening.overview', ['state' => 'second'])}}" @if(request()->query('state') === 'second') aria-current="page" @endif>{{__('Second')}} ({{$counts['second']}})</a>
                    </li>
                    <li>
                        <a id="rejectedButton" href="{{route('screening.overview', ['state' => 'rejected'])}}" @if(request()->query('state') === 'rejected') aria-current="page" @endif>{{__('Rejected')}} ({{$counts['rejected']}})</a>
                    </li>
                    <li>
                        <a id="approvedButton" href="{{route('screening.overview', ['state' => 'approved'])}}" @if(request()->query('state') === 'approved') aria-current="page" @endif>{{__('Approved')}} ({{$counts['approved']}})</a>
                    </li>
                    <li>
                        <a id="rescreenButton" href="{{route('screening.overview', ['state' => 'rescreen'])}}" @if(request()->query('state') === 'rescreen') aria-current="page" @endif>{{__('Rescreen')}} ({{$counts['rescreen']}})</a>
                    </li>
                </ul>
            </div>

            <section class="filter">
                <div>
                    <button aria-expanded="false" data-show-filters-label="{{__('Show filters')}}">{{__('Show filters')}}</button>
                </div>

                <form action="" method="POST" hidden>
                    @csrf
                    <label for="filter">{{__('Keyword')}} <br><small>{{__('You can filter on name, email or organisation ')}}</small></label>
                    <input id="filter" name="filter" placeholder="{{__('E.g search by username')}}" type="text" value="{{Request::get('filter')}}">
                    <button type="submit">{{__("Filter")}}</button>
                </form>
            </section>

            <div class="horizontal-scroll nowrap">
                <table>
                    <thead>
                      <tr>
                        <th scope="col" nowrap> @sortablelink('name', __('Name')) </th>
                        <th scope="col" nowrap> @sortablelink('email', __('E-mail')) </th>
                        <th scope="col" nowrap> @sortablelink('created_at', __('Created at')) </th>
                        <th scope="col" nowrap> @sortablelink('updated_at', __('Last updated at')) </th>
                        <th scope="col" nowrap> @sortablelink('organisation', __('Organisation')) </th>
                        <th scope="col" nowrap> @sortablelink('status', __('Status')) </th>
                        <th scope="col">{{__('Details')}}</th>
                      </tr>
                    </thead>
                    <tbody>
    @foreach ($screenings as $screening)
                      <tr>
                        <td>{{ $screening->name }}</td>
                        <td>{{ $screening->email }}</td>
                        <td>{{ $screening->created_at->format('d-m-Y h:i:s') }}</td>
                        <td>{{ $screening->updated_at->format('d-m-Y h:i:s') }}</td>
                        <td>{{ $screening->organisation }}</td>
                        <td>{{ $screening->status }}</td>
                        <td nowrap>
                            <a href="{{ route("screening.view", ['id' => $screening->id])}}"><span class="ro-icon ro-icon-user"></span> {{__('Details')}}</a>
                        </td>
                      </tr>
    @endforeach
                    </tbody>
                </table>
            </div>

            {!! $screenings->appends(\Request::except('page', '_token'))->render() !!}

        </div></article>
@endsection
