@extends('layouts.app')

@section('content')

    <article>
        <div>

            <h1>{{__('View user')}} {{ $user->email }}</h1>

            @if (isset($user->active) && !$user->active)
                <div class="warning" role="group" aria-label="{{__('warning') }}">
                    {{__('This user is inactive')}}
                </div>
            @endif

            @if ($user::hasSuspiciousActivityProperty() && $user->suspicious_activity >= 1)
                <div class="warning" role="group" aria-label="{{__('warning') }}">
                    {{__('This account is marked as suspicious')}}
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
                @if ($user->hasRegistrations())
                    <tr>
                        <td>{{__('Audit log entries')}}</td>
                        <td>{{$user->auditLogEntries()}}</td>
                    </tr>
                @endif
                <tr>
                    <td>{{__('Created at')}}</td>
                    <td>{{$user->created_at->format('Y-m-d H:i:s')}}</td>
                </tr>
                @if(isset($user->created_by))
                    <tr>
                        <td>{{__('Created by')}}</td>
                        <td>
                            @if ($user->createdBy)
                                <a href="{{ route("users.${route}.edit", ['id' => $user->createdBy->id])}}"><span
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


            @if ($user->users() && count($user->users) > 0)
                <table>
                    <thead>
                    <tr>
                        <th>{{__('Name')}}</th>
                        <th>{{__('Email')}}</th>
                        @if ($user->hasRegistrations())
                            <th>{{__('Audit log entries')}}</th>
                        @endif
                        <th>{{__('Edit')}}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($user->users as $registrator)
                        <tr>
                            <td>{{ $registrator->name }}</td>
                            <td>{{ $registrator->email }}</td>
                            @if ($user->hasRegistrations())
                                <td>{{ $registrator->auditLogEntries() }}</td>
                            @endif
                            <td>
                                &nbsp;
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif


            <form class="horizontal-view">
                <fieldset>
                    <legend>{{__('Data')}}</legend>
                    <div>
                        <label for="account.name">{{__('Name')}}</label>
                        <input id="account.name" readonly name="account[name]" placeholder="" type="text"
                               value="{{ $user->name ?? '' }}">
                    </div>

                    <div>
                        @if ($user::getOrganisationClass())
                            <label for="account.org">{{__('Organisation')}}</label>
                            @if ($user->organisation == null)
                                {{__('Not linked to an organisation')}}
                            @else
                                {{$user->organisation->name}}
                            @endif
                        @endif
                    </div>

                </fieldset>
            </form>

            <form method=POST action={{ route("users.${route}.roles", ['id' => $user->id])}} class="horizontal-view">
                @csrf
                <fieldset>
                    <legend>{{__('Roles')}}</legend>

                    <x-roles :disabled=true :availableRoles="$availableRoles" :user=$user/>
                </fieldset>
            </form>

            @if (!empty($availableFeatures))
                <form class="horizontal-view">
                    <fieldset>
                        <legend>{{__('Features')}}</legend>
                    </fieldset>
                    @foreach ($availableFeatures as $feature)
                        <div class="checkbox">
                            <input
                                    type="checkbox"
                                    id="feature-{{$feature['name']}}"
                                    name="features[{{$feature['name']}}]"
                                    disabled
                                    @if (in_array($feature['name'], $user->features ?? []) )
                                        checked
                                    @endif
                            >
                            <label for="feature-{{$feature['name']}}">{{__($feature['label'])}}</label>
                            <span class="nota-bene">{{__($feature['description'])}}</span>
                        </div>
                    @endforeach
                </form>
            @endif


            @if ($user::hasActiveUntilProperty())
                <form class="horizontal-view">
                    <fieldset>
                        <legend>{{__('Active until')}}</legend>
                        <div>
                            <label for="active_until">&nbsp;</label>
                            <input id="active_until" readonly name="active_until" placeholder="" type="datetime-local"
                                   value="{{ $user->active_until ? $user->active_until->toDateTimeLocalString() : '' }}">
                        </div>
                    </fieldset>
                </form>
            @endif

            @if(Route::has("users.${route}.address"))
                <form class="horizontal-view">
                    <fieldset>
                        <legend>{{__('Delivery information')}}</legend>
                        <div>
                            <label for="address.location">{{__('Company/Location')}}</label>
                            <input id="address.location" readonly name="address[location]" placeholder="" type="text"
                                   value="{{ $user->address['location'] ?? '' }}">
                        </div>
                        <div>
                            <label for="address.street">{{__('Street')}}</label>
                            <input id="address.street" readonly name="address[street]" placeholder="" type="text"
                                   value="{{ $user->address['street'] ?? '' }}">
                        </div>
                        <div>
                            <label for="address.housenr">{{__('House nr')}}</label>
                            <input id="address.housenr" readonly name="address[housenr]" placeholder="" type="text"
                                   value="{{ $user->address['housenr'] ?? '' }}">
                        </div>
                        <div>
                            <label for="address.zipcode">{{__('Postal code')}}</label>
                            <input id="address.zipcode" readonly name="address[zipcode]" placeholder="1234 AB"
                                   type="text" value="{{ $user->address['zipcode'] ?? '' }}">
                        </div>
                        <div>
                            <label for="address.city">{{__('City')}}</label>
                            <input id="address.city" readonly name="address[city]" placeholder="" type="text"
                                   value="{{ $user->address['city'] ?? '' }}">
                        </div>
                        <div>
                            <label for="address.country">{{__('Country')}}</label>
                            <input id="address.country" readonly name="address[country]" placeholder=""
                                   value="Nederland" type="text" value="{{ $user->address['country'] ?? '' }}">
                        </div>

                        <div class="m-3">&nbsp;
                        </div>

                        <div>
                            <label for="address.phone">{{__('Phone')}}</label>
                            <input id="address.phone" readonly name="address[phone]" placeholder="" type="phone"
                                   value="{{ $user->address['phone'] ?? ''  }}">
                        </div>

                    </fieldset>
                </form>
            @endif

        </div>
    </article>
@endsection
