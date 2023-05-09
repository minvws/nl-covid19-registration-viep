<form method="post" id="screening-table-form" action="{{route('screening.update', ['id' => $screening->id])}}">
    @csrf

    <table id="screening-table">
        <thead>
        <tr>
            <th colspan=4>{{__('Screening')}}</th>
        </tr>
        </thead>
        <tr>
            <th>{{__('Name')}}</th>
            <td><input type="text" name="fields[name]" value="{{$screening->name ?? ''}}"></td>

            <td nowrap>
                <x-select-screening-checks name="checks[physician_name]" />
            </td>
        </tr>
        <tr>
            <th>{{__('Email')}}</th>
            <td><input type="email" name="fields[email]" value="{{$screening->email ?? ''}}"></td>
            <td>
                <x-select-screening-checks name="checks[physician_email]" />
            </td>
        </tr>
        <tr>
            <th>{{__('Phone number')}}</th>
            <td><input type="text" name="fields[req_phone]" value="{{$screening->request_data['phone'] ?? ''}}"></td>
            <td>
                <x-select-screening-checks name="checks[physician_phone]" />
            </td>
        </tr>
        <tr>
            <th>{{__('Organisation')}}</th>
            <td>{{$screening->organisation ?? ''}}</td>
            <td>
                <x-select-screening-checks name="checks[physician_org]" />
            </td>
        </tr>
        <tr>
            <th>{{__('Signup date')}}</th>
            <td>{{$screening->created_at->format('d-m-Y h:i:s')}}</td>
            <td>
                <x-select-screening-checks name="checks[physician_date]" />
            </td>
        </tr>

        <thead>
        <tr>
            <th colspan=4>{{__('Delivery information')}}</th>
        </tr>
        </thead>

        <tr>
            <th>{{__('Name')}}</th>
            <td><input type="text" name="fields[req_delivery_name]"
                       value="{{$screening->request_data['delivery_name'] ?? ''}}"></td>
            <td>
                <x-select-screening-checks name="checks[delivery_name]" />
            </td>
        </tr>
        <tr>
            <th>{{__('Postalcode')}}</th>
            <td><input type="text" name="fields[req_delivery_zipcode]"
                       value="{{$screening->request_data['delivery_zipcode'] ?? ''}}"></td>
            <td>
                <x-select-screening-checks name="checks[delivery_zipcode]" />
            </td>
        </tr>
        <tr>
            <th>{{__('House number')}}</th>
            <td><input type="text" name="fields[req_delivery_house_number]"
                       value="{{$screening->request_data['delivery_house_number'] ?? ''}}"></td>
            <td>
                <x-select-screening-checks name="checks[delivery_housenr]" />
            </td>
        </tr>
        <tr>
            <th>{{__('BAG result')}}</th>
            <td>{{$screening->request_data['delivery_bag_result']['omschrijving'] ?? ''}}</td>
            <td>
                <x-select-screening-checks name="checks[delivery_bag]" />
            </td>
        </tr>


        @foreach ($screening->request_data['organisations'] ?? [] as $idx => $org)
            <thead>
            <tr>
                <th colspan=4>{{__('Organisation')}} '{{$org['practice_name'] ?? ''}}'</th>
            </tr>
            </thead>

            <tr>
                <th>{{__('Name')}}</th>
                <td><input type="text" name="fields[org][{{$idx}}][practice_name]" value="{{$org['practice_name'] ?? ''}}">
                </td>
                <td>
                    <x-select-screening-checks name="checks[org][{{$idx}}][name]" />
                </td>
            </tr>

            <tr>
                <th>{{__('Phone number')}}</th>
                <td><input type="text" name="fields[org][{{$idx}}][practice_phone]" value="{{$org['practice_phone'] ?? ''}}">
                </td>
                <td>
                    <x-select-screening-checks name="checks[org][{{$idx}}][phone]" />
                </td>
            </tr>

            <tr>
                <th>{{__('Commerce number')}}</th>
                <td><input type="text" name="fields[org][{{$idx}}][commerce_number]"
                           value="{{$org['commerce_number'] ?? ''}}"></td>
                <td>
                    <x-select-screening-checks name="checks[org][{{$idx}}][commerce_nr]" />
                </td>
            </tr>

            <tr>
                <th>{{__('Postalcode')}}</th>
                <td><input type="text" name="fields[org][{{$idx}}][zipcode]" value="{{$org['zipcode'] ?? ''}}"></td>
                <td>
                    <x-select-screening-checks name="checks[org][{{$idx}}][zipcode]" />
                </td>
            </tr>

            <tr>
                <th>{{__('House number')}}</th>
                <td><input type="text" name="fields[org][{{$idx}}][house_number]" value="{{$org['house_number'] ?? ''}}"></td>
                <td>
                    <x-select-screening-checks name="checks[org][{{$idx}}][housenr]" />
                </td>
            </tr>

            <tr>
                <th>{{__('BAG Result')}}</th>
                <td>{{$org['bag_info']['omschrijving'] ?? ''}}</td>
                <td>
                    <x-select-screening-checks name="checks[org][{{$idx}}][bag]" />
                </td>
            </tr>

            <tr>
                <th>{{__('Commerce info')}}</th>
                <td>
                    @if($org['kvk_info'])
                        <table>
                            <tr>
                                <td>{{__('Number')}}</td>
                                <td>{{$org['kvk_info']['_embedded']['hoofdvestiging']['kvkNummer'] ?? ''}}</td>
                            </tr>
                            <tr>
                                <td>{{__('Type')}}</td>
                                <td>{{$org['kvk_info']['_embedded']['eigenaar']['rechtsvorm'] ?? ''}}</td>
                            </tr>
                            <tr>
                                <td>{{__('Main branch number')}}</td>
                                <td>{{$org['kvk_info']['_embedded']['hoofdvestiging']['vestigingsnummer'] ?? ''}}</td>
                            </tr>
                            <tr>
                                <td>{{__('Main branch tradename(s)')}}</td>
                                <td>
                                    {{$org['kvk_info']['_embedded']['hoofdvestiging']['eersteHandelsnaam'] ?? ''}}<br>
                                    @foreach (($org['kvk_info']['handelsnamen'] ?? []) as $handelsnaam)
                                        <br><i>{{$handelsnaam['naam'] ?? ''}}</i>
                                    @endforeach
                                </td>
                            </tr>
                            @foreach ($org['kvk_info']['branches']['vestigingen'] ?? [] as $vestiging)
                                <tr>
                                    <th colspan=2>@if($vestiging['indHoofdvestiging'] == "Ja")
                                            {{__('Mainbranch')}}
                                        @else
                                            {{__('Branch')}}
                                        @endif</th>
                                </tr>
                                <tr>
                                    <td>{{__('Branchnumber')}}</td>
                                    <td>{{$vestiging['vestigingsnummer'] ?? ''}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('Tradename')}}</td>
                                    <td>{{$vestiging['eersteHandelsnaam'] ?? ''}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('Address')}}</td>
                                    <td>{{$vestiging['volledigAdres'] ?? ''}}</td>
                                </tr>
                            @endforeach
                        </table>
                    @endif
                </td>
                <td>
                    <x-select-screening-checks name="checks[org][{{$idx}}][kvk]" />
                </td>
            </tr>
            <tr>
        @endforeach
    </table>

    <textarea name="remark" placeholder="{{__('Additional information')}}"></textarea>
    <input type="hidden" name="check_update" value="check_update">
    <button class="button" name="check_update" type="submit">{{__('Save')}}</button>
</form>
