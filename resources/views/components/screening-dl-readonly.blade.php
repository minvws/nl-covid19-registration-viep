<section>
    <p>Globale informatie</p>
    <dl>
        <div>
            <dt>Naam</dt>
            <dd>{{ $screening->name }}</dd>
        </div>

        <div>
            <dt>Email</dt>
            <dd>{{ $screening->email }}</dd>
        </div>

        <div>
            <dt>Telefoon</dt>
            <dd>{{ $screening->request_data['phone'] ?? '' }}</dd>
        </div>

        <div>
            <dt>Organisation</dt>
            <dd>{{ $screening->organisation }}</dd>
        </div>

        <div>
            <dt>Aanmelddatum</dt>
            <dd>{{ $screening->created_at->format('d-m-Y h:i:s') }}</dd>
        </div>
    </dl>
</section>

<section>

    <p>Aflever informatie</p>
    <dl>
        <div>
            <dt>Naam</dt>
            <dd>{{ $screening->request_data['delivery_name'] ?? '' }}</dd>
        </div>

        <div>
            <dt>Zipcode</dt>
            <dd>{{ $screening->request_data['delivery_zipcode'] ?? '' }}</dd>
        </div>
        <div>
            <dt>Huis nummer</dt>
            <dd>{{ $screening->request_data['delivery_house_number'] ?? '' }}</dd>
        </div>

        <div>
            <dt>BAG Result</dt>
            <dd>{{ $screening->request_data['delivery_bag_result']['omschrijving'] ?? '' }}</dd>
        </div>

    </dl>
</section>

@foreach ($screening->request_data['organisations'] ?? [] as $org)
    <section>

        <p>Organisation</p>
        <dl>
            <div>
                <dt>Naam</dt>
                <dd>{{ $org['practice_name'] ?? '' }}</dd>
            </div>
            <div>
                <dt>Phone number</dt>
                <dd>{{ $org['practice_phone'] ?? '' }}</dd>
            </div>
            <div>
                <dt>Commerce number</dt>
                <dd>{{ $org['commerce_number'] ?? '' }}</dd>
            </div>
            <div>
                <dt>Zipcode</dt>
                <dd>{{ $org['zipcode'] ?? '' }}</dd>
            </div>
            <div>
                <dt>House number</dt>
                <dd>{{ $org['house_number'] ?? '' }}</dd>
            </div>
            <div>
                <dt>BAG</dt>
                <dd>{{ $org['bag_info']['omschrijving'] ?? '' }}</dd>
            </div>

            <div>
                <dt>&nbsp;</dt>
                <dd>&nbsp;</dd>
            </div>

            @if($org['kvk_info'])
                <div>
                    <dt>Number</dt>
                    <dd>{{ $org['kvk_info']['_embedded']['hoofdvestiging']['kvkNummer'] ?? '' }}</dd>
                </div>
                <div>
                    <dt>Type</dt>
                    <dd>{{ $org['kvk_info']['_embedded']['eigenaar']['rechtsvorm'] ?? '' }}</dd>
                </div>
                <div>
                    <dt>Vestigingsnummer</dt>
                    <dd>{{ $org['kvk_info']['_embedded']['hoofdvestiging']['vestigingsnummer'] ?? '' }}</dd>
                </div>
                <div>
                    <dt>Handelsna(a)m(en)</dt>
                    <dd>
                        {{ $org['kvk_info']['_embedded']['hoofdvestiging']['eersteHandelsnaam'] ?? '' }}<br>
                        @foreach (($org['kvk_info']['handelsnamen'] ?? []) as $handelsnaam)
                            <br><i>{{ $handelsnaam['naam'] ?? '' }}</i>
                        @endforeach
                    </dd>
                </div>

                @foreach ($org['kvk_info']['branches']['vestigingen'] ?? [] as $vestiging)
                    <div>
                        <dt>@if($vestiging['indHoofdvestiging'] === "Ja")
                                Hoofdvestiging
                            @else
                                Vestiging
                            @endif</dt>
                        <dd></dd>
                        <dt>Vestigingsnummer</dt>
                        <dd>{{ $vestiging['vestigingsnummer'] ?? '' }}</dd>
                        <dt>Handelsnaam</dt>
                        <dd>{{ $vestiging['eersteHandelsnaam'] ?? '' }}</dd>
                        <dt>Adres</dt>
                        <dd>{{ $vestiging['volledigAdres'] ?? '' }}</dd>
                    </div>
                @endforeach
            @endif
        </dl>
    </section>
@endforeach
