@extends('layouts.app')

@section('content')
    <article>
      <div>
        <h1>{{__('New user')}}</h1>
        <dl>
          <div>
              <dt>{{__('Name')}}</dt>
              <dd>{{ $user->name }}</dd>
          </div>
          <div>
              <dt>{{__('Email')}}</dt>
              <dd>{{ $user->email }}</dd>
          </div>
          <div>
              <dt>{{__('Initial password')}}</dt>
              <dd>{{ $password }}</dd>
          </div>
          <div>
              <dt>{{__('QR Code')}}</dt>
              <dd>
                {!! $user->twoFactorQrCodeSvg() !!}
              </dd>
          </div>
          <div>
              <dt>{{__('2 factor recovery codes')}}</dt>
              <ol>
                  @foreach($user->recoveryCodes() as $recoveryCode)
                      <li>{{ $recoveryCode }}</li>
                  @endforeach
              </ol>
          </div>
        </dl>

        <div class="actions">
            <button id="executePrint" class="no-print">&#128438; {{__('Print Document')}}</button>
            <script>
                const printButton = document.querySelector("#executePrint");
                printButton.addEventListener("click", function () {
                    window.print();
                });
            </script>

            <div class="no-print">
                <a class="button" href="{{ route("pdf.viep.download", ['uuid' => $user->uuid])}}">
                    <span class="ro-icon ro-icon-download" style="margin: 0"></span> {{__('Download PDF')}}
                </a>
            </div>
        </div>
    </article>

@endsection
