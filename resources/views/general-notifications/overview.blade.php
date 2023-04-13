@extends('layouts.app')

@section('content')

<article>
    <div>
        <h1>{{__('General Notifications')}}</h1>
        <div class="actions">
            <a class="button" href="{{ route("general-notifications.create")}}">{{__('Create new general notification')}}</a>
        </div>

        <section class="filter">
            <div>
                <button aria-expanded="false" data-show-filters-label="{{__('Show filters')}}" data-hide-filters-label="{{__('Hide filters')}}">{{__('Show filters')}}</button>
            </div>

            <form action="" method="POST" hidden class="horizontal-view">
                @csrf
                <div>
                    <label for="filters_keyword">{{__('Keyword')}} 
                    <p class="nota-bene">{{__('You can filter on title')}}</p></label>
                    <input id="filters_keyword" name="filters[keyword]" placeholder="{{__('E.g search by title')}}" type="text" value="{{data_get(Request::get('filters'), 'keyword')}}">
                </div>

                <fieldset class="grouped-choice-list">
                <legend>{{__('Notification status')}}</legend>
                    <div class="checkbox">
                        <div class="horizontal-view">
                            <input
                                type="checkbox"
                                id="filters_is_enabled"
                                name="filters[is_enabled]"
                                value="1"
                                @if(data_get(Request::get('filters'), 'is_enabled', Request::has('filters') ?: '1') === '1') checked @endif
                            />
                            <label for="filters_is_enabled">{{  __('Enabled') }}</label>
                        </div>
                    </div>

                    <div class="checkbox">
                        <div class="horizontal-view">
                            <input
                                type="checkbox"
                                id="filters_is_disabled"
                                name="filters[is_disabled]"
                                value="1"
                                @if(data_get(Request::get('filters'), 'is_disabled') === '1') checked @endif
                            />
                            <label for="filters_is_disabled">{{  __('Disabled') }}</label>
                        </div>
                    </div>

                    <div class="checkbox">
                        <div class="horizontal-view">
                            <input
                                type="checkbox"
                                id="filters_is_deleted"
                                name="filters[is_deleted]"
                                value="1"
                                @if(data_get(Request::get('filters'), 'is_deleted') === '1') checked @endif
                            />
                            <label for="filters_is_deleted">{{  __('Deleted') }}</label>
                        </div>
                    </div>
                </fieldset>

                <button type="submit">{{__("Filter")}}</button>
            </form>
        </section>

        @if(count($generalNotifications))
            <div class="horizontal-scroll nowrap">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Category') }}</th>
                            <th>{{ __('Visible from') }}</th>
                            <th>{{ __('Visible till') }}</th>
                            <th>{{ __('Deactivate') }}</th>
                            <th>{{ __('Edit') }}</th>
                            <th>{{ __('Delete') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($generalNotifications as $notification)
                            <tr>
                                <td>{{ $notification->translated_title }}</td>
                                <td>{{ $notification->readable_category }}</td>
                                <td>{{ $notification->start_date?->format('d-m-Y H:i') ?? 'Altijd' }}</td>
                                <td>{{ $notification->end_date?->format('d-m-Y H:i') ?? 'Altijd' }}</td>
                                <td>
                                    @if($notification->is_enabled)
                                    <form method="POST" action="{{ route('general-notifications.patch', $notification->id) }}">
                                        @method('PATCH')
                                        @csrf
                                        <input type="hidden" name="is_enabled" value="0">
                                        <x-button class="ro-icon ro-icon-on-off action-button">{{ __('Deactivate') }}</x-button>
                                    </form>
                                    @else
                                        {{ __('Deactivated') }}
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('general-notifications.edit', $notification->id) }}">
                                        {{ __('Edit') }}
                                    </a>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('general-notifications.destroy', $notification->id) }}">
                                        @method('DELETE')
                                        @csrf
                                        <x-button class="ro-icon ro-icon-close action-button">{{ __('Delete') }}</x-button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="system-notification" role="group" aria-label="{{__('system message') }}">
                {{ __('No notifications found') }}
            </p>
        @endif

        {!! $generalNotifications->appends(\Request::except('page', '_token'))->render() !!}

    </div></article>
@endsection
