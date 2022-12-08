@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('Organisations')}}</h1>
        <div class="actions">
            @writeaccess
            <a class="button" href="{{ route("organisations.${route}.create")}}">{{__('Create new organisation')}}</a>
            @endwriteaccess
        </div>

        <section class="filter">
            <div>
                <button aria-expanded="false" data-show-filters-label="Toon filters">Toon filters</button>
            </div>

            <form action="" method="GET">
                @csrf
                <label for="filter">{{__('Keyword')}}</label>
                <input id="filter" name="filter" placeholder="{{__('E.g search by organisation name')}}" type="text" value="{{Request::get('filter')}}">
                <button type="submit">{{__("Filter")}}</button>
            </form>
        </section>

        <div class="horizontal-scroll">
            <table>
                <caption>Organisatie-overzicht:</caption>
                <thead>
                  <tr>
                    <th scope="col" nowrap> @sortablelink('name', 'Naam') </th>
                    <th scope="col">{{__('Admins')}}</th>
                    <th scope="col">{{__('Users')}}</th>
                    <th scope="col">{{__('Modify')}}</th>
                  </tr>
                </thead>
                <tbody>
@foreach ($organisations as $org)
                  <tr>
                    <td>
                        {{ $org->name }}
                    </td>
                    <td>
                        {{ count($org->admins(true)) }} @if (count($org->admins(false))) <p class="de-emphasized">({{ count($org->admins(false)) }} disabled)@endif</p>
                    </td>
                      <td>
                          {{ count($org->nonAdmins(true)) }} @if (count($org->nonAdmins(false))) <p class="de-emphasized">({{ count($org->nonAdmins(false)) }} disabled)@endif</p>
                      </td>
                    <td>
                        @writeaccess
                        <a href="{{ route("organisations.${route}.edit", ['id' => $org->id])}}">
                            <span class="ro-icon ro-icon-user"></span> {{__('Modify')}}
                        </a>
                        @endwriteaccess
                    </td>
                  </tr>
@endforeach
                </tbody>
              </table>
          </div>

        {!! $organisations->appends(\Request::except('page'))->render() !!}

    </div>
</article>
@endsection
