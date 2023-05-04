<section>
    <p>Globale informatie</p>
    <dl>
        <div>
            <dt>{{ __('Name') }}</dt>
            <dd>{{ $screening->name }}</dd>
        </div>

        <div>
            <dt>{{ __('Email') }}</dt>
            <dd>{{ $screening->email }}</dd>
        </div>

        <div>
            <dt>{{ __('Phone') }}</dt>
            <dd>{{ $screening->request_data['phone'] ?? '' }}</dd>
        </div>

        <div>
            <dt>{{ __('Organisation') }}</dt>
            <dd>{{ $screening->organisation }}</dd>
        </div>

        <div>
            <dt>{{ __('Signup date') }}</dt>
            <dd>{{ $screening->created_at->format('d-m-Y h:i:s') }}</dd>
        </div>
    </dl>
</section>

<section>

    <p>{{ __('Delivery information') }}</p>
    <dl>
        <div>
            <dt>{{ __('Name') }}</dt>
            <dd>{{ $screening->request_data['delivery_name'] ?? '' }}</dd>
        </div>

        <div>
            <dt>{{ __('Postalcode') }}</dt>
            <dd>{{ $screening->request_data['delivery_zipcode'] ?? '' }}</dd>
        </div>
        <div>
            <dt>{{ __('House number') }}</dt>
            <dd>{{ $screening->request_data['delivery_house_number'] ?? '' }}</dd>
        </div>

        <div>
            <dt>{{ __('BAG result') }}</dt>
            <dd>{{ $screening->request_data['delivery_bag_result']['omschrijving'] ?? '' }}</dd>
        </div>

    </dl>
</section>

@foreach ($screening->request_data['organisations'] ?? [] as $org)
    <section>

        <p>{{ __('Organisation') }}</p>
        <dl>
            <div>
                <dt>{{ __('Name') }}</dt>
                <dd>{{ $org['practice_name'] ?? '' }}</dd>
            </div>
            <div>
                <dt>{{ __('Phone number') }}</dt>
                <dd>{{ $org['practice_phone'] ?? '' }}</dd>
            </div>
            <div>
                <dt>{{ __('Commerce number') }}</dt>
                <dd>{{ $org['commerce_number'] ?? '' }}</dd>
            </div>
            <div>
                <dt>{{ __('Postalcode') }}</dt>
                <dd>{{ $org['zipcode'] ?? '' }}</dd>
            </div>
            <div>
                <dt>{{ __('House number') }}</dt>
                <dd>{{ $org['house_number'] ?? '' }}</dd>
            </div>
            <div>
                <dt>{{ __('BAG') }}</dt>
                <dd>{{ $org['bag_info']['omschrijving'] ?? '' }}</dd>
            </div>

            <div>
                <dt>&nbsp;</dt>
                <dd>&nbsp;</dd>
            </div>

            @if($org['kvk_info'])
                <div>
                    <dt>{{ __('Number') }}</dt>
                    <dd>{{ $org['kvk_info']['_embedded']['hoofdvestiging']['kvkNummer'] ?? '' }}</dd>
                </div>
                <div>
                    <dt>{{ __('Type') }}</dt>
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
                                {{ __('Main branch') }}
                            @else
                                {{ __('Branch') }}
                            @endif</dt>
                        <dd></dd>
                        <dt>{{ __('Branch number') }}</dt>
                        <dd>{{ $vestiging['vestigingsnummer'] ?? '' }}</dd>
                        <dt>{{ __('Tradename') }}</dt>
                        <dd>{{ $vestiging['eersteHandelsnaam'] ?? '' }}</dd>
                        <dt>{{ __('Address') }}</dt>
                        <dd>{{ $vestiging['volledigAdres'] ?? '' }}</dd>
                    </div>
                @endforeach
            @endif
        </dl>
    </section>
@endforeach
