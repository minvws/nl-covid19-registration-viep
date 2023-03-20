@extends('layouts.app')

@section('content')

    <article>
        <div>

            <h1>{{__('Modify BRBA user')}} {{ $user->email }}</h1>

            @if ($errors->any())
                <div class="error" class="error" role="group" aria-label="{{__('error') }}">
                    {{__('An error occurred while validating the data')}}
                </div>
            @endif

            @if (isset($user->active) && !$user->active)
                <div class="warning" role="group" aria-label="{{__('warning') }}">
                    {{__('This user is inactive')}}
                </div>
            @endif

            @if ($user->suspicious_activity >= 1)
                <div class="warning" role="group" aria-label="{{__('warning') }}">
                    {{__('This account is marked as suspicious')}}
                </div>
            @endif

            @if ($user->hasRole(\App\Role::ADMIN) && empty($user->address['street']) && $user->active && !$user->isUzi)
                <div class="warning" role="group" aria-label="{{__('warning') }}">
                    {{__('The delivery information is empty. Please fill this before resetting a password, which needs to be send by physical mail to the user.')}}
                </div>
            @endif


            <table>
                <tr>
                    <td>{{__('Name')}}</td>
                    <td>{{$user->name}}</td>
                </tr>
                <tr>
                    <td>{{__('Email')}}</td>
                    <td>{{$user->email}}</td>
                </tr>
                <tr>
                    <td>{{__('Created at')}}</td>
                    <td>{{$user->created_at->format('Y-m-d H:i:s')}}</td>
                </tr>
                @if(isset($user->created_by))
                    <tr>
                        <td>{{__('Created by')}}</td>
                        <td>
                            @if ($user->createdBy)
                                <a href="{{ route("users.brba.edit", ['id' => $user->createdBy->id])}}"><span
                                        class="ro-icon ro-icon-user"></span> {{ $user->createdBy->name }}
                                    ({{$user->createdBy->email}})</a>
                            @elseif($user->adminCreatedBy)
                                <span class="ro-icon ro-icon-user"></span> {{ $user->adminCreatedBy->name }}
                                ({{$user->adminCreatedBy->email}})
                            @endif
                        </td>
                    </tr>
                @endif
                <tr>
                    <td>{{__('Last login')}}</td>
                    <td>{{$user->last_login_at ? $user->last_login_at->format('Y-m-d H:i:s') : __('not yet logged in')}}</td>
                </tr>
            </table>


            <form method=POST action={{ route("users.brba.account", ['id' => $user->id])}} class="horizontal-view">
                @csrf
                <fieldset>
                    <legend>{{__('Account data')}}</legend>
                    <div>
                        <label for="account.name">{{__('Name')}}</label>
                        <input id="account.name" name="name" placeholder="" type="text"
                               value="{{ $user->name ?? '' }}">
                        <x-input-error for="account.name" id="account.name_error"/>
                    </div>

                    <div>
                        <label for="org">{{__('Organisation')}}</label>
                        <select id="org" name="org" class="js_agbcode_select">
                            <option value="">{{__('Not linked to an organisation')}}</option>
                            @foreach ($organisations??[] as $org)
                                <option value="{{$org->agb_code}}" @if ($org->agb_code == (old('agbcode') ?? $user->agbcode ?? '')) selected @endif>{{$org->label}} ({{ $org->agb_code }})</option>
                            @endforeach
                        </select>
                        <input id="agbcode" name="agbcode" placeholder="" type="hidden" value="{{ old('agbcode') ?? $user->agbcode ?? '' }}">
                    </div>
                </fieldset>
                <x-historable-button fieldsetPrefix="update-" remarkPlaceholder="{{__('Please enter reason for :action. E.G. Ticket #', ['action' => 'updating User account data'])}}">
                    {{__('Update account data')}}
                </x-historable-button>
            </form>

            <form method=POST action={{ route("users.brba.roles", ['id' => $user->id])}} class="horizontal-view">
                @csrf
                <fieldset>
                    <legend>{{__('Roles')}}</legend>
                    <x-input-error for="roles" id="roles_error"/>

                    <x-roles :disabled=false :availableRoles="$availableRoles" :user=$user/>
                </fieldset>
                <x-historable-button fieldsetPrefix="roles-" remarkPlaceholder="{{__('Please enter reason for :action. E.G. Ticket #', ['action' => 'updating User roles'])}}">
                    {{__('Save roles')}}
                </x-historable-button>
            </form>

            @if(Route::has("users.brba.address"))
                <form method=POST
                      action={{ route("users.brba.address", ['id' => $user->id])}} class="horizontal-view">
                    @csrf
                    <fieldset>
                        <legend>{{__('Delivery information')}}</legend>

                        <p>{{ __('All fields are required') }}</p>
                        <div>
                            <label for="address.location">{{__('Company/Location')}}</label>
                            <input id="address.location" name="address[location]" placeholder="" type="text"
                                   value="{{ old('address.location') ?? $user->address['location'] ?? '' }}">
                            <x-input-error for="address.location" id="location_error"/>
                        </div>
                        <div>
                            <label for="address.street">{{__('Street')}}</label>
                            <input id="address.street" name="address[street]" placeholder="" type="text"
                                   value="{{ old('address.street') ?? $user->address['street'] ?? '' }}">
                            <x-input-error for="address.street" id="street_error"/>
                        </div>
                        <div>
                            <label for="address.housenr">{{__('House nr')}}</label>
                            <input id="address.housenr" name="address[housenr]" placeholder="" type="text"
                                   value="{{ old('address.housenr') ?? $user->address['housenr'] ?? '' }}">
                            <x-input-error for="address.housenr" id="housenr_error"/>
                        </div>
                        <div>
                            <label for="address.zipcode">{{__('Postal code')}}</label>
                            <input id="address.zipcode" name="address[zipcode]" placeholder="1234 AB" type="text"
                                   value="{{ old('address.zipcode') ?? $user->address['zipcode'] ?? '' }}">
                            <x-input-error for="address.zipcode" id="zipcode_error"/>
                        </div>
                        <div>
                            <label for="address.city">{{__('City')}}</label>
                            <input id="address.city" name="address[city]" placeholder="" type="text"
                                   value="{{ old('address.city') ?? $user->address['city'] ?? '' }}">
                            <x-input-error for="address.city" id="city_error"/>
                        </div>
                        <div>
                            <label for="address.country">{{__('Country')}}</label>
                            <input id="address.country" name="address[country]" placeholder="" value="Nederland"
                                   type="text" value="{{ old('address.country') ?? $user->address['country'] ?? '' }}">
                            <x-input-error for="address.country" id="country_error"/>
                        </div>

                        <div class="m-3">&nbsp;
                        </div>

                        <div>
                            <label for="address.phone">{{__('Phone')}}</label>
                            <input id="address.phone" name="address[phone]" placeholder="" type="phone"
                                   value="{{ old('address.phone') ?? $user->address['phone'] ?? ''  }}">
                            <x-input-error for="address.phone" id="phone_error"/>
                        </div>

                    </fieldset>
                    <x-historable-button fieldsetPrefix="update-address-" remarkPlaceholder="{{__('Please enter reason for :action. E.G. Ticket #', ['action' => 'updating User address'])}}">
                        {{__('Update delivery data')}}
                    </x-historable-button>
                </form>
            @endif

            @if(isset($user->active))
                @if ($user->active)
                    <form method=POST
                          action={{ route("users.brba.deactivate", ['id' => $user->id])}} class="horizontal-view">
                        @csrf
                        <fieldset>
                            <legend>{{__('Deactivate')}}</legend>
                        </fieldset>

                        <x-historable-button fieldsetPrefix="deactivate-" remarkPlaceholder="{{__('Please enter reason for :action. E.G. Ticket #', ['action' => 'deactivating User'])}}">
                            {{__('Deactivate user')}}
                        </x-historable-button>
                    </form>
                @else
                    <form method=POST
                          action={{ route("users.brba.activate", ['id' => $user->id])}} class="horizontal-view">
                        @csrf
                        <fieldset>
                            <legend>{{__('Activate')}}</legend>
                        </fieldset>

                        <x-historable-button fieldsetPrefix="activate-" remarkPlaceholder="{{__('Please enter reason for :action. E.G. Ticket #', ['action' => 'activating User'])}}">
                            {{__('Activate user')}}
                        </x-historable-button>
                    </form>
                @endif
            @endif

            <form method="post"
                  action={{ route("users.brba.reset_credentials", ['id' => $user->id])}} class="horizontal-view">

                @if ($user->hasRole(\App\Role::ADMIN) && empty($user->address['street']) && $user->active && !$user->isUzi)
                    <p class="warning" role="group"
                       aria-label="waarschuwing">{{__('The delivery information is empty. Please fill this before resetting a password, which needs to be send by physical mail to the user.')}}</p>
                @endif

                @if (!$user->downloaded_at)
                    <p class="warning" role="group" aria-label="{{__('warning') }}">
                        {{__('User PDF has not yet been downloaded')}}
                        <a class="button" href="{{ route("pdf.brba.download", ['uuid' => $user->uuid])}}">
                            <span class="ro-icon ro-icon-download"></span> {{__('Download PDF')}}
                        </a>
                    </p>
                @endif

                @csrf
                <fieldset>
                    <legend>{{__('Reset login credentials')}}</legend>
                    <div>
                        <input type="checkbox" id="change_pwd" name="change_pwd">
                        <label for="change_pwd">{{__('I want to reset the password')}}</label>
                    </div>

                    <div>
                        <input type="checkbox" id="change_2fa" name="change_2fa">
                        <label for="change_2fa">{{__('I want to reset 2FA')}}</label>
                    </div>
                </fieldset>

                @if ($ampUploadEnabled)
                    <fieldset>
                        <legend>{{__('Upload to AMP')}}</legend>
                        <div>
                            <input type="checkbox" id="upload_amp" name="upload_amp" checked>
                            <label for="upload_amp">{{__("Upload directly to AMP")}}</label>
                            <span
                                class="nota-bene">{{__("If this box is checked, the credentials will automatically be uploaded to AMP")}}</span>
                        </div>
                    </fieldset>
                @endif

                <x-historable-button fieldsetPrefix="reset-" remarkPlaceholder="{{__('Please enter reason for :action. E.G. Ticket #', ['action' => 'resetting User'])}}">
                    {{__('Reset login data')}}
                </x-historable-button>
            </form>

            <x-history-table :historable="$user" />

        </div>
    </article>
@endsection
