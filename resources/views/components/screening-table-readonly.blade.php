<table>
    <thead>
    <tr>
        <th colspan=2>{{__('Screening')}}</th>
    </tr>
    </thead>
    <tr>
        <th>{{__('Name')}}</th>
        <td>{{ $screening->name }}</td>
    </tr>
    <tr>
        <th>{{__('Email')}}</th>
        <td>{{ $screening->email }}</td>
    </tr>
    <tr>
        <th>{{__('Phone number')}}</th>
        <td>{{ $screening->request_data['phone'] ?? '' }}</td>
    </tr>
    <tr>
        <th>{{__('Organisation')}}</th>
        <td>{{ $screening->organisation }}</td>
    </tr>
    <tr>
        <th>{{__('Signup date')}}</th>
        <td>{{ $screening->created_at->format('d-m-Y h:i:s') }}</td>
    </tr>

    <thead>
    <tr>
        <th colspan=2>{{__('Delivery information')}}</th>
    </tr>
    </thead>

    <tr>
        <th>{{__('Name')}}</th>
        <td>{{ $screening->request_data['delivery_name'] ?? '' }}</td>
    </tr>
    <tr>
        <th>{{__('Postalcode')}}</th>
        <td>{{ $screening->request_data['delivery_zipcode'] ?? '' }}</td>
    </tr>
    <tr>
        <th>{{__('House number')}}</th>
        <td>{{ $screening->request_data['delivery_house_number'] ?? '' }}</td>
    </tr>
    <tr>
        <th>{{__('BAG result')}}</th>
        <td>{{ $screening->request_data['delivery_bag_result']['omschrijving'] ?? '' }}</td>
    </tr>


    @foreach ($screening->request_data['organisations'] ?? [] as $idx => $org)
        <thead>
        <tr>
            <th colspan=2>{{__('Organisation')}} '{{ $org['practice_name'] ?? '' }}'</th>
        </tr>
        </thead>

        <tr>
            <th>{{__('Name')}}</th>
            <td>{{ $org['practice_name'] ?? '' }}</td>
        </tr>

        <tr>
            <th>{{__('Phone number')}}</th>
            <td>{{ $org['practice_phone'] ?? '' }}</td>
        </tr>

        <tr>
            <th>{{__('Commerce number')}}</th>
            <td>{{ $org['commerce_number'] ?? '' }}</td>
        </tr>

        <tr>
            <th>{{__('Postalcode')}}</th>
            <td>{{ $org['zipcode'] ?? '' }}</td>
        </tr>

        <tr>
            <th>{{__('House number')}}</th>
            <td>{{ $org['house_number'] ?? '' }}</td>
        </tr>

        <tr>
            <th>{{__('BAG Result')}}</th>
            <td>{{ $org['bag_info']['omschrijving'] ?? '' }}</td>
        </tr>

        <tr>
            <th>{{__('Commerce info')}}</th>
            <td>
                @if($org['kvk_info'])
                    <table>
                        <tr>
                            <td>{{__('Number')}}</td>
                            <td>{{ $org['kvk_info']['_embedded']['hoofdvestiging']['kvkNummer'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <td>{{__('Type')}}</td>
                            <td>{{ $org['kvk_info']['_embedded']['eigenaar']['rechtsvorm'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <td>{{__('Main branch number')}}</td>
                            <td>{{ $org['kvk_info']['_embedded']['hoofdvestiging']['vestigingsnummer'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <td>{{__('Main branch tradename(s)')}}</td>
                            <td>
                                {{ $org['kvk_info']['_embedded']['hoofdvestiging']['eersteHandelsnaam'] ?? '' }}<br>
                                @foreach (($org['kvk_info']['handelsnamen'] ?? []) as $handelsnaam)
                                    <br><i>{{ $handelsnaam['naam'] ?? '' }}</i>
                                @endforeach
                            </td>
                        </tr>
                        @foreach ($org['kvk_info']['branches']['vestigingen'] ?? [] as $vestiging)
                            <tr>
                                <th colspan=2>@if($vestiging['indHoofdvestiging'] === "Ja")
                                        {{__('Main branch')}}
                                    @else
                                        {{__('Branch')}}
                                    @endif</th>
                            </tr>
                            <tr>
                                <td>{{__('Branch number')}}</td>
                                <td>{{ $vestiging['vestigingsnummer'] ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>{{__('Tradename')}}</td>
                                <td>{{ $vestiging['eersteHandelsnaam'] ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>{{__('Address')}}</td>
                                <td>{{ $vestiging['volledigAdres'] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </table>
                @else
                    <p>@lang('KVK info removed when screening is finished')</p>
                @endif
            </td>
        </tr>
        <tr>
    @endforeach
</table>
