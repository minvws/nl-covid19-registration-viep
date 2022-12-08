@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('Create new BRBA user')}}</h1>
        <form action="{{ route("users.brba.store") }}" method="post" class="horizontal-view">
            @csrf

            {{ $errors }}

            <fieldset>
                <legend>{{__('User details')}}</legend>

                <div>
                    <label for="name">{{__('Name')}}</label>
                    <input id="name" name="name" placeholder="Jan de Vries" type="text" value="{{ old('name') }}">
                    <x-input-error for="name" id="name_error" />
                </div>
                <div>
                    <label for="email">{{__('Email')}}</label>
                    <input id="email" name="email" placeholder="jandevries@email.nl" type="email" value="{{ old('email') }}">
                    <x-input-error for="email" id="email_error" />
                </div>

            </fieldset>

            <fieldset>
                <legend>{{__('Delivery information')}}</legend>
                <div>
                    <label for="location">{{__('Company/Location')}}</label>
                    <input id="location" name="location" placeholder="" type="text" value="{{ old('location') }}">
                    <x-input-error for="location" id="location_error" />
                </div>
                <div>
                    <label for="street">{{__('Street')}}</label>
                    <input id="street" name="street" placeholder="" type="text" value="{{ old('street') }}">
                    <x-input-error for="street" id="street_error" />
                </div>
                <div>
                    <label for="housenr">{{__('House nr')}}</label>
                    <input id="housenr" name="housenr" placeholder="" type="text" value="{{ old('housenr') }}">
                    <x-input-error for="housenr" id="housenr_error" />
                </div>
                <div>
                    <label for="zipcode">{{__('Postal code')}}</label>
                    <input id="zipcode" name="zipcode" placeholder="1234 AB" type="text" value="{{ old('zipcode') }}">
                    <x-input-error for="zipcode" id="zipcode_error" />
                </div>
                <div>
                    <label for="city">{{__('City')}}</label>
                    <input id="city" name="city" placeholder="" type="text" value="{{ old('city') }}">
                    <x-input-error for="city" id="city_error" />
                </div>
                <div>
                    <label for="country">{{__('Country')}}</label>
                    <input id="country" name="country" placeholder="" value="Nederland" type="text" value="{{ old('country') }}">
                    <x-input-error for="country" id="country_error" />
                </div>

                <div>
                    <label for="phone">{{__('Phone')}}</label>
                    <input id="phone" name="phone" placeholder="" type="phone" value="{{ old('phone') }}">
                    <x-input-error for="phone" id="phone_error" />
                </div>
            </fieldset>

            <fieldset>
                <legend>{{__('Organisation')}}</legend>

                <div>
                    <label for="org">{{__('Organisation')}}</label>
                    <select id="org" name="org">
                        <option value="">{{__('Not linked to an organisation')}}</option>
                        @foreach ($organisations??[] as $org)
                            <option value="{{$org['agb_code']}}" @if ($org['agb_code'] == old('org')) selected @endif>{{$org['label']}} ({{$org['agb_code']}})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="agbcode">{{__('AGB code')}} </label>
                    <input id="agbcode" name="agbcode" placeholder="" type="text" value="{{ old('agbcode') }}">
                    <x-input-error for="agbcode" id="agbcode_error" />
                    <span class="nota-bene">{{ __('Select one of the organisations above or enter the AGB code manually.') }}</span>
                </div>

                <script>
                    (function () {
                        let root = document.getElementById('org');
                        root.addEventListener('change', e => {
                            let target = document.getElementById('agbcode');
                            target.value = e.target.value;
                        });
                    })();
                </script>

            </fieldset>

            <fieldset>
                <legend>{{__('Roles')}}</legend>
                <x-input-error for="roles" id="role_error" />

                <x-roles :disabled=false :availableRoles="$availableRoles" />
            </fieldset>

            @if ($ampUploadEnabled)
            <fieldset>
            <legend>{{__('Upload to AMP')}}</legend>
                <div>
                    <input type="checkbox" id="upload_amp" name="upload_amp" checked>
                    <label for="upload_amp">{{__("Upload directly to AMP")}}</label>
                    <span class="nota-bene">{{__("If this box is checked, the credentials will automatically be uploaded to AMP")}}</span>
                </div>
            </fieldset>
            @endif

            <button type="submit">{{__('Send')}}</button>
        </form>
    </div>
</article>
@endsection
