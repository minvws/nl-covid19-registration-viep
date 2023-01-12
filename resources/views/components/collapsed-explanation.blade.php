@props(['label'])

<p
    class="explanation"
    data-open-label="{{ __('Explanation for') }}: {{ $label }}"
    data-close-label="{{ __('Close explanation for') }}: {{ $label }}"
    role="group"
    aria-label="{{__('Explanation') }}"
><span>{{__('Explanation') }}:</span> {{ $slot }}</p>
