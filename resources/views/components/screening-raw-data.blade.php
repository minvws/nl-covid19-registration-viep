<section class="filter">
    <h2>{{__('Raw data')}}</h2>
    <div>
        <button aria-expanded="false" data-hide-filters-label="{{ __('Hide raw data')}}" data-show-filters-label="{{ __('Show raw data')}}">{{ __('Show raw data')}}</button>
    </div>
    <form hidden>
        <pre class="explanation" role="group" aria-label="{{__('explanation') }}">{{json_encode($screening->request_data, JSON_PRETTY_PRINT)}}</pre>
    </form>
</section>
