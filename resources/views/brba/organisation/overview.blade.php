@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('BRBA Organisations')}}</h1>

        <div class="horizontal-scroll nowrap">
            <table>
                <thead>
                  <tr>
                    <th scope="col" nowrap> @sortablelink('label', __('Name')) </th>
                    <th scope="col" nowrap> @sortablelink('agb_code', __('AGB Code')) </th>
                    <th scope="col"> {{ __('Users') }} </th>
                    <th scope="col"> {{ __('Admins') }} </th>
                    <th scope="col">{{__('Action')}}</th>
                  </tr>
                </thead>
                <tbody>
@foreach ($organisations as $org)
                  <tr>
                    <td title="{{ $org->label }}">{{ \Illuminate\Support\Str::limit($org->label, 42) }}</td>
                    <td>{{ $org->agb_code }}</td>
                    <td>{{ $org->user_count }}</td>
                    <td>{{ $org->admin_count }}</td>
                    <td nowrap>
                        @writeaccess
                        <div>
                        <a class="button" href="{{ route("brba.organisation.edit", ['id' => $org->id])}}"><span class="ro-icon ro-icon-user"></span> {{__('Modify')}}</a>
                        </div>
                        <div>
                        <form method="POST" action="{{ route("users.brba.overview")}}">
                            @csrf
                            <input type="hidden" name="filter" value="{{ $org->agb_code }}">
                            <input type="submit" value="{{__('Show users')}}">
                        </form>
                        </div>

                        @endwriteaccess
                    </td>
                  </tr>
@endforeach
                </tbody>
            </table>
        </div>

        <a href="{{ route("brba.organisation.new")}}" class="button"><span class="ro-icon ro-icon-user"></span> {{__('Create new organisation')}}</a>

    </div></article>
@endsection
