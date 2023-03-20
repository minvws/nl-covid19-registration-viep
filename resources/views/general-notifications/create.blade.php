@extends('layouts.app')

@section('content')
    <section class="form-view">
        <div>
            <h1>{{ $notification ? __('Update general notification') : __('Create general notification') }}</h1>

            @if($notification?->deleted_at)
                <p class="error" id="is-deleted-message" role="group" aria-label="{{__('error') }}">
                    <span>{{__('Explanation')}}:</span>
                    {{ __('General notification deleted at :date', ['date' => $notification?->deleted_at?->format('Y-m-d\TH:i')]) }}
                </p>
            @endif

            @if($notification)
                <p class="de-emphasized">{{__('Created at :createdAt by :createdBy', ['createdAt' => $notification->created_at->format('d-m-Y H:i'), 'createdBy' => $notification->createdBy->name])}}</p>
            @endif

            <form
                method="POST"
                action="{{ $notification ? route('general-notifications.update', $notification?->id) : route('general-notifications.store') }}"
                autocomplete="off"
                class="horizontal-view help"
            >
                @csrf
                @method($notification ? 'PUT' : 'POST')
                <fieldset>
                    <legend>{{__('General notification') }}</legend>

                    @foreach(['nl', 'en'] as $langCode)
                    <div>
                        <label for="title-{{ $langCode }}">{{ __('Title') }} {{ strtoupper($langCode) }}</label>
                        <div>
                            <input
                                id="title-{{ $langCode }}"
                                name="title[{{ $langCode }}]"
                                type="text"
                                aria-describedby="title_error"
                                value="{{ old('title.' . $langCode, $notification?->getFieldTranslation('title', $langCode)) }}"
                            />
                            <x-input-error for="title-{{ $langCode }}" id="title_error" />
                        </div>
                    </div>
                    @endforeach

                    @foreach(['nl', 'en'] as $langCode)
                    <div class="required">
                        <label for="description-{{ $langCode }}">{{  __('Description') }} {{ strtoupper($langCode) }}</label>
                        <div>
                            <span class="nota-bene">{{ __('This field is required') }}</span>
                            <textarea id="description-{{ $langCode }}" name="description[{{ $langCode }}]" rows="4" required>{{ old('description.' . $langCode, $notification?->getFieldTranslation('description', $langCode)) }}</textarea>
                            <x-input-error for="description-{{ $langCode }}" id="description_error" />
                        </div>
                    </div>
                    @endforeach

                    <div>
                        <label for="internal_note">{{  __('Internal note') }}</label>
                        <div>
                            <textarea id="internal_note" name="internal_note" rows="4">{{ old('internal_note', $notification?->internal_note) }}</textarea>
                            <x-input-error for="internal_note" id="internal_note_error" />
                        </div>
                    </div>

                    <div class="grouped-choice-list">
                        <label>{{  __('Category') }}</label>
                        <x-input-error for="category" id="category" />
                        <div>
                            @foreach(\App\Models\GeneralNotification::possibleCategories() as $value => $text)
                                <div>
                                    <input type="radio" id="category_{{ $value }}" name="category" value="{{ $value }}" {{ old('category', $notification?->category) === $value ? 'checked' : '' }}>
                                    <label for="category_{{ $value }}">{{ $text }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="grouped-choice-list">
                        <label>{{  __('Notification type') }}</label>
                        <x-input-error for="notification_class" id="notification_class" />
                        <div>
                            @foreach(\App\Models\GeneralNotification::possibleNotificationClasses() as $value => $text)
                                <div>
                                    <input type="radio" id="notification_class_{{ $value }}" name="notification_class" value="{{ $value }}" @if(old('notification_class', $notification?->notification_class) === $value) checked @endif>
                                    <label for="notification_class_{{ $value }}">{{ $text }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="checkbox">
                        <div>
                            <input
                                type="checkbox"
                                id="needs_confirmation"
                                name="needs_confirmation"
                                aria-describedby="needs_confirmation_error"
                                value="1"
                                @if(old('needs_confirmation', $notification?->needs_confirmation ? '1' : '') === '1') checked @endif
                            />
                            <label for="needs_confirmation">{{  __('Needs confirmation') }}</label>
                        </div>
                            <x-input-error for="needs_confirmation" id="needs_confirmation_error" />
                    </div>

                    <div class="checkbox">
                        <div>
                            <input
                                type="checkbox"
                                id="is_enabled"
                                name="is_enabled"
                                aria-describedby="is_enabled_error"
                                value="1"
                                @if(old('is_enabled', $notification?->is_enabled ? '1' : '') === '1') checked @endif
                            />
                            <label for="is_enabled">{{  __('Enabled') }}</label>
                        </div>
                        <x-input-error for="is_enabled" id="is_enabled_error" />
                    </div>

                    <div>
                        <label for="start_date">{{  __('Visible from') }}</label>
                        <div>
                            <input
                                id="start_date"
                                name="start_date"
                                type="datetime-local"
                                value="{{ old('start_date', $notification?->start_date?->format('Y-m-d\TH:i')) }}"
                            />
                            <x-collapsed-explanation :label="__('Visible from')">
                                {{ __('The timezone of the date is Europe/Amsterdam.') }}
                            </x-collapsed-explanation>
                            <x-input-error for="start_date" id="start_date_error" />
                        </div>
                    </div>

                    <div>
                        <label for="end_date">{{  __('Visible till') }}</label>
                        <div>
                            <input
                                id="end_date"
                                name="end_date"
                                type="datetime-local"
                                value="{{ old('end_date', $notification?->end_date?->format('Y-m-d\TH:i')) }}"
                            />
                            <x-collapsed-explanation :label="__('Visible till')">
                                {{ __('The timezone of the date is Europe/Amsterdam.') }}
                            </x-collapsed-explanation>
                            <x-input-error for="end_date" id="end_date_error" />
                        </div>
                    </div>
                </fieldset>

                <x-button type="submit">{{ __('Submit') }}</x-button>
            </form>
        </div>
    </section>
@endsection
