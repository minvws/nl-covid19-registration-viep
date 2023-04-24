<table>
    <thead>
    <tr>
        <th colspan=2>Screening</th>
    </tr>
    </thead>
    <tr>
        <th>Naam</th>
        <td>{{ $screening->name }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ $screening->email }}</td>
    </tr>
    <tr>
        <th>Telefoon</th>
        <td>{{ $screening->request_data['phone'] ?? '' }}</td>
    </tr>
    <tr>
        <th>Organisation</th>
        <td>{{ $screening->organisation }}</td>
    </tr>
    <tr>
        <th>Aanmelddatum</th>
        <td>{{ $screening->created_at->format('d-m-Y h:i:s') }}</td>
    </tr>

    <thead>
    <tr>
        <th colspan=2>Aflever informatie</th>
    </tr>
    </thead>

    <tr>
        <th>Naam</th>
        <td>{{ $screening->request_data['delivery_name'] ?? '' }}</td>
    </tr>
    <tr>
        <th>Zipcode</th>
        <td>{{ $screening->request_data['delivery_zipcode'] ?? '' }}</td>
    </tr>
    <tr>
        <th>Huis nummer</th>
        <td>{{ $screening->request_data['delivery_house_number'] ?? '' }}</td>
    </tr>
    <tr>
        <th>BAG Result</th>
        <td>{{ $screening->request_data['delivery_bag_result']['omschrijving'] ?? '' }}</td>
    </tr>


    @foreach ($screening->request_data['organisations'] ?? [] as $idx => $org)
        <thead>
        <tr>
            <th colspan=2>Organisation '{{ $org['practice_name'] ?? '' }}'</th>
        </tr>
        </thead>

        <tr>
            <th>Naam</th>
            <td>{{ $org['practice_name'] ?? '' }}</td>
        </tr>

        <tr>
            <th>Phone number</th>
            <td>{{ $org['practice_phone'] ?? '' }}</td>
        </tr>

        <tr>
            <th>Commerce number</th>
            <td>{{ $org['commerce_number'] ?? '' }}</td>
        </tr>

        <tr>
            <th>Zipcode</th>
            <td>{{ $org['zipcode'] ?? '' }}</td>
        </tr>

        <tr>
            <th>House number</th>
            <td>{{ $org['house_number'] ?? '' }}</td>
        </tr>

        <tr>
            <th>BAG Result</th>
            <td>{{ $org['bag_info']['omschrijving'] ?? '' }}</td>
        </tr>

        <tr>
            <th>KVK info</th>
            <td>
                @if($org['kvk_info'])
                    <table>
                        <tr>
                            <td>Number</td>
                            <td>{{ $org['kvk_info']['_embedded']['hoofdvestiging']['kvkNummer'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <td>Type</td>
                            <td>{{ $org['kvk_info']['_embedded']['eigenaar']['rechtsvorm'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <td>Hoofdvestigingsnummer</td>
                            <td>{{ $org['kvk_info']['_embedded']['hoofdvestiging']['vestigingsnummer'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <td>Hoofdvestiging Handelsna(a)m(en)</td>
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
                                        Hoofdvestiging
                                    @else
                                        Vestiging
                                    @endif</th>
                            </tr>
                            <tr>
                                <td>Vestigingsnummer</td>
                                <td>{{ $vestiging['vestigingsnummer'] ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Handelsnaam</td>
                                <td>{{ $vestiging['eersteHandelsnaam'] ?? '' }}</td>
                            </tr>
                            <tr>
                                <td>Adres</td>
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
