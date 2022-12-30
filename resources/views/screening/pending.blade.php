@extends('layouts.app')

@section('content')
    <article>
        <div>
            <p class="explanation">This screening is pending first screening. You can move it to first screening or reject it directly.</p>
            <br>
            <br>
            <br>


            <section>
                <p>Globale informatie</p>
            <dl>
                <div>
                    <dt>Naam</dt>
                    <dd>{{$screening->name}}</dd>
                </div>

                <div>
                    <dt>Email</dt>
                    <dd>{{$screening->email}}</dd>
                </div>

                <div>
                    <dt>Telefoon</dt>
                    <dd>{{$screening->request_data['phone'] ?? ''}}</dd>
                </div>

                <div>
                    <dt>Organisation</dt>
                    <dd>{{$screening->organisation}}</dd>
                </div>

                <div>
                    <dt>Aanmelddatum</dt>
                    <dd>{{$screening->created_at->format('d-m-Y h:i:s')}}</dd>
                </div>
            </dl>
            </section>


            <section>

                <p>Meta data</p>
            <dl>
                <div>
                    <dt>IP Address</dt>
                    <dd>{{$screening->request_data['metadata']['ip'] ?? ''}}</dd>
                </div>

                <div>
                    <dt>User agent</dt>
                    <dd>{{$screening->request_data['metadata']['useragent'] ?? ''}}</dd>
                </div>
            </dl>
            </section>


            <section>

                <p>Aflever informatie</p>
            <dl>
                <div>
                    <dt>Naam</dt>
                    <dd>{{$screening->request_data['delivery_name'] ?? ''}}</dd>
                </div>

                <div>
                    <dt>Zipcode</dt>
                    <dd>{{$screening->request_data['delivery_zipcode'] ?? ''}}</dd>
                </div>
                <div>
                    <dt>Huis nummer</dt>
                    <dd>{{$screening->request_data['delivery_house_number'] ?? ''}}</dd>
                </div>

                <div>
                    <dt>BAG Result</dt>
                    <dd>{{$screening->request_data['delivery_bag_result']['omschrijving'] ?? ''}}</dd>
                </div>

            </dl>
            </section>

            @foreach ($screening->request_data['organisations'] ?? [] as $org)
            <section>

                <p>Organisation</p>
            <dl>
                <div>
                    <dt>Naam</dt>
                    <dd>{{$org['practice_name']}}</dd>
                </div>
                <div>
                    <dt>Phone number</dt>
                    <dd>{{$org['practice_phone']}}</dd>
                </div>
                <div>
                    <dt>Commerce number</dt>
                    <dd>{{$org['commerce_number']}}</dd>
                </div>
                <div>
                    <dt>Zipcode</dt>
                    <dd>{{$org['zipcode']}}</dd>
                </div>
                <div>
                    <dt>House number</dt>
                    <dd>{{$org['house_number']}}</dd>
                </div>
                <div>
                    <dt>BAG</dt>
                    <dd>{{$org['bag_info']['omschrijving']}}</dd>
                </div>

                <div>
                    <dt>&nbsp;</dt>
                    <dd>&nbsp;</dd>
                </div>

                <div>
                    <dt>KVK number</dt>
                    <dd>{{$org['kvk_info']['kvkNummer']}}</dd>
                </div>
                <div>
                    <dt>KVK Type</dt>
                    <dd>{{$org['kvk_info']['type']}}</dd>
                </div>
                <div>
                    <dt>KVK vestigingsnummer</dt>
                    <dd>{{$org['kvk_info']['vestigingsnummer']}}</dd>
                </div>
                <div>
                    <dt>KVK Handelsnaam</dt>
                    <dd>{{$org['kvk_info']['handelsnaam']}}</dd>
                </div>
                <div>
                    <dt>KVK Straatnaam</dt>
                    <dd>{{$org['kvk_info']['straatnaam']}}</dd>
                </div>
                <div>
                    <dt>KVK Plaats</dt>
                    <dd>{{$org['kvk_info']['plaats']}}</dd>
                </div>

            </dl>
            </section>
            @endforeach




            <div class="tiles column-2">
              <div role="group">
                  <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::FIRST}}">
                      <input type="submit" value="Move request to first screening">
                  </form>
              </div>

              <div role="group">
                  <form method="post" action="{{route('screening.update', ['id' => $screening->id])}}">
                      @csrf
                      <textarea name="remark" placeholder="Reason for rejection"></textarea>
                      <input type="hidden" name="new_state" value="{{\App\Models\Screening::REJECTED}}">
                      <input type="submit" value="Reject request">
                  </form>
              </div>
            </div>


            <hr>

            <x-screening-history-table :screening="$screening" />

            <x-screening-raw-data :screening="$screening" />


        </div>
    </article>
@endsection
