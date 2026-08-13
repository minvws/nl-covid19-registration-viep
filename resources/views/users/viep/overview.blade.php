@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('VIEP Users')}}</h1>
        <div class="actions">
            <a class="button" href="{{ route("users.viep.create")}}">{{__('Create new user')}}</a>
        </div>

        <section class="filter">
            <div>
                <button aria-expanded="false" data-show-filters-label="{{__('Show filters')}}">{{__('Show filters')}}</button>
            </div>

            <form action="" method="POST" hidden>
                @csrf
                <label for="filter">{{__('Keyword')}} <br><small>{{__('You can filter on name, email or roles like "ADMIN" and "VIEP_USER_MANAGEMENT"')}}</small></label>
                <input id="filter" name="filter" placeholder="{{__('E.g search by username')}}" type="text" value="{{Request::get('filter')}}">

                <label for="active_only">
                    <input id="active_only" name="active_only" type="checkbox" value="1"
                        @if (Request::get('active_only') === '1') checked @endif>
                    {{__('Active users only')}}
                </label>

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
                    <td>
                        @foreach ($user->roles as $role)
                            <span>{{ $role }}</span>
                        @endforeach
                    </td>
                    <td nowrap>
                        @if (Auth::user()->id != $user->id)
                            @writeaccess
                            <a href="{{ route("users.viep.edit", ['id' => $user->id])}}"><span class="ro-icon ro-icon-user"></span> {{__('Modify')}}</a>
                        @else
                            <a href="{{ route("users.viep.view", ['id' => $user->id])}}"><span class="ro-icon ro-icon-user"></span> {{__('View')}}</a>
                            @endwriteaccess
                        @endif
                    </td>
                  </tr>
@endforeach
                </tbody>
            </table>
        </div>

        {!! $users->appends(\Request::except('page', '_token'))->render() !!}

    </div>
</article>
@endsection
