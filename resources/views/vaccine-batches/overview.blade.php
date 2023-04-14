@extends('layouts.app')

@section('content')

    <article>
        <div id="vaccine-batches-overview">
            <h1>{{__('HPK codes')}}</h1>

            <div class="actions">
                <a class="button" href="{{ route("vaccineBatches.import_csv")}}">{{__('Import CSV')}}</a>
            </div>

            @if($apiError || $hpkCodeApiError)
                @if($apiError)
                    <div class="error" role="group" aria-label="{{__('error') }}">
                        <p>{{ __('There is a problem in the connection to the :endpoint. Please try again later.', ['endpoint' => 'API']) }}</p>
                    </div>
                @endif
                @if($hpkCodeApiError)
                    <div class="error" role="group" aria-label="{{__('error') }}">
                        <p>{{ __('There is a problem in the connection to the :endpoint. Please try again later.', ['endpoint' => 'HPK Codes API']) }}</p>
                    </div>
                @endif
            @else
                <section class="filter">
                    <div>
                        <button aria-expanded="false" data-show-filters-label="{{__('Show filters')}}" data-hide-filters-label="{{__('Hide filters')}}">{{__('Show filters')}}</button>
                    </div>

                    <form action="" method="GET">
                        @csrf
                        <label for="filter">{{__('Keyword')}}
                            <br><small>{{__('You can filter on “Batch / Lot number”, “HPK code” and “Product name”')}}</small></label>
                        <input id="filter" name="filter" placeholder="{{__('E.g search by “Product name”')}}" type="text" value="{{Request::get('filter')}}">
                        <button type="submit">{{__("Filter")}}</button>
                    </form>
                </section>

                <div class="horizontal-scroll nowrap">
                    <form action="{{ route("vaccineBatches.create")}}" method="POST" >
                        @csrf
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col"><input id="check-all" type="checkbox"></th>
                                    <th scope="col" nowrap>{{__('Batch / Lot number')}}</th>
                                    <th scope="col" nowrap>{{__('HPK code')}}</th>
                                    <th scope="col" nowrap>{{__('Product name')}}</th>
                                    <th scope="col" nowrap>{{__('Entry date')}}</th>
                                    <th scope="col" nowrap>{{__('Expiration date')}}</th>
                                    <th scope="col">{{__('Synchronisation status')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($hpkCodes as $key => $hpkCode)
                                    <tr>
                                        <td>
                                            @if(!$hpkCode->is_synchronised)
                                                @writeaccess
                                                <input type="hidden" name="hpk_codes[{{ $key }}][lot_number]" value="{{ $hpkCode->lot_number }}">
                                                <input type="hidden" name="hpk_codes[{{ $key }}][hpk_code]" value="{{ $hpkCode->hpk_code }}">
                                                <input type="checkbox" name="hpk_codes[{{ $key }}][checked]" value="1" class="hpk-code-checked">
                                                @endwriteaccess
                                            @endif
                                        </td>
                                        <td>{{ $hpkCode->lot_number }}</td>
                                        <td>{{ $hpkCode->hpk_code }}</td>
                                        <td>{{ $hpkCode->product_name }}</td>
                                        <td>{{ $hpkCode->entry_date }}</td>
                                        <td>{{ $hpkCode->expiration_date }}</td>
                                        <td>{{ $hpkCode->is_synchronised ? __('Yes') : __('No') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <fieldset>
                            <div>
                                <label for="remark">{{__('Remark')}}</label>
                                <textarea id="remark" name="remark" placeholder="@lang('Please enter reason for :action. E.G. Ticket #', ['action' => 'synchronizing vaccine batch'])"></textarea>
                            </div>
                        </fieldset>

                        <button id="synchronize" type="submit" disabled>{{__('Synchronize')}}</button>
                    </form>
                </div>

                {!! $hpkCodes->appends(\Request::except('page', '_token'))->render() !!}
            @endif

            <table>
                <caption>@lang('Vaccine history'):</caption>
                <thead>
                    <tr>
                        <th scope="col">@lang('By')</th>
                        <th scope="col">@lang('Date/Time'):</th>
                        <th scope="col">@lang('Action')</th>
                        <th scope="col">@lang('Remark')</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($histories->reverse() as $history)
                        <tr>
                            <td>{{$history->user->email }}</td>
                            <td>{{$history->created_at }}</td>
                            <td>{{$history->action }}</td>
                            <td>{!! nl2br($history->remark) !!}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </article>
@endsection
