@extends('layouts.app')

@section('content')

    <article>
        <div>
            <h1>{{__('HPK codes')}}</h1>
{{--            <div class="actions">--}}
{{--                <a class="button" href="{{ route("vaccineBatches.import_csv")}}">{{__('Import CSV')}}</a>--}}
{{--            </div>--}}
            <br>

            <section class="filter">
                <div>
                    <button aria-expanded="false" data-show-filters-label="Toon filters">Toon filters</button>
                </div>

                <form action="" method="GET">
                    @csrf
                    <label for="filter">{{__('Keyword')}}
                        <br><small>{{__('You can filter on "Batch / Lot number", "HPK code" and "Product name"')}}</small></label>
                    <input id="filter" name="filter" placeholder="{{__('E.g search by Product name')}}" type="text" value="{{Request::get('filter')}}">
                    <button type="submit">{{__("Filter")}}</button>
                </form>
            </section>

            <div class="horizontal-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col" nowrap>{{__('Batch / Lot number')}}</th>
                            <th scope="col" nowrap>{{__('HPK code')}}</th>
                            <th scope="col" nowrap>{{__('Product name')}}</th>
                            <th scope="col" nowrap>{{__('Entry date')}}</th>
                            <th scope="col" nowrap>{{__('Expiration date')}}</th>
                            <th scope="col">{{__('Synchronisation status')}}</th>
                            <th scope="col">{{__('Action')}}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hpkCodes as $hpkCode)
                        <tr>
                            <td>{{ $hpkCode->lot_number }}</td>
                            <td>{{ $hpkCode->hpk_code }}</td>
                            <td>{{ $hpkCode->product_name }}</td>
                            <td>{{ $hpkCode->entry_date }}</td>
                            <td>{{ $hpkCode->expiration_date }}</td>
                            <td>{{ $hpkCode->is_synchronised ? __('Yes') : __('No') }}</td>
                            <td>
                                @if(!$hpkCode->is_synchronised)
                                    @writeaccess
                                        <form action="{{ route("vaccineBatches.create")}}" method="POST">
                                            @csrf
                                            <input type="hidden" name="lot_number" value="{{ $hpkCode->lot_number }}">
                                            <input type="hidden" name="hpk_code" value="{{ $hpkCode->hpk_code }}">
                                            <button type="submit" title="{{__('Synchronize')}}" class="ro-icon ro-icon-digitale-uitwisseling action-button"></button>
                                        </form>
                                    @endwriteaccess
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {!! $hpkCodes->appends(\Request::except('page'))->render() !!}
        </div>
    </article>
@endsection
