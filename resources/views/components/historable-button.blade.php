<fieldset id="{{ $fieldsetPrefix }}remark-fieldset" class="hidden">
    <div>
        <label for="{{ $fieldsetPrefix }}remark">{{__('Remark')}}</label>
        <textarea id="{{ $fieldsetPrefix }}remark" name="remark" placeholder="{{ $remarkPlaceholder ?? __('Please enter a reason. e.g. Ticket #') }}"></textarea>
    </div>
</fieldset>

<button {{ $attributes }} data-fieldset-id="{{ $fieldsetPrefix }}remark-fieldset" class="historable-button">
    {{ $slot }}
</button>
