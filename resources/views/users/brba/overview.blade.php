@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('BRBA Users')}}</h1>
        <div class="actions">
            <a class="button" href="{{ route("users.brba.create")}}">{{__('Create new user')}}</a>
            <a class="button ghost" href="{{ route("users.brba.import_csv")}}">{{__('Import CSV')}}</a>
            <a class="button ghost" href="{{ route("pdf.brba.overview")}}">{{__('Batch download PDF')}}</a>
        </div>

        <section class="filter">
            <div>
                <button aria-expanded="false" data-show-filters-label="{{__('Show filters')}}Toon filters">{{__('Show filters')}}</button>
            </div>

            <form action="" method="POST" hidden>
                @csrf
                <label for="filter">{{__('Keyword')}} <br><small>{{__('You can filter on name, email or roles like "ADMIN" or even AGB codes')}}</small></label>
                <input id="filter" name="filter" placeholder="{{__('E.g search by username')}}" type="text" value="{{Request::get('filter')}}">
                <button type="submit">{{__("Filter")}}</button>
            </form>
        </section>

        <div class="horizontal-scroll nowrap">
            <table>
                <caption>@lang('User overview'):</caption>
                <thead>
                  <tr>
                    <th scope="col" nowrap> @sortablelink('name', __('Name')) </th>
                    <th scope="col" nowrap> @sortablelink('email', __('E-mail')) </th>
                    <th scope="col">{{__('AGB code')}}</th>
                    <th scope="col">{{__('Organisation')}}</th>
                    <th scope="col">{{__('Roles')}}</th>
                    <th scope="col">{{__('Action')}}</th>
                  </tr>
                </thead>
                <tbody>
@foreach ($users as $user)
                  <tr>
                    <td>
                        {{ $user->name }}

                        @if (isset($user->active) && !$user->active)
                            <br><p class="de-emphasized">({{__('deactivated')}})</p>
                        @endif

                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->agbcode }}</td>
                    <td>{{ $user->org_name }}</td>
                    <td>
                        @foreach ($user->roles as $role)
                            <span>{{ $role }}</span>
                        @endforeach
                    </td>
                    <td nowrap>
                        @writeaccess
                        <a href="{{ route("users.brba.edit", ['id' => $user->id])}}"><span class="ro-icon ro-icon-user"></span> {{__('Modify')}}</a>
                        @else
                        <a href="{{ route("users.brba.view", ['id' => $user->id])}}"><span class="ro-icon ro-icon-user"></span> {{__('View')}}</a>
                        @endwriteaccess
                    </td>
                  </tr>
@endforeach
                </tbody>
            </table>
        </div>

        {!! $users->appends(\Request::except('page', '_token'))->render() !!}

    </div></article>
@endsection
