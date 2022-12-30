<section class="filter">
    <div>
        <button aria-expanded="false" data-hide-filters-label="Verberg ruwe data" data-show-filters-label="Toon ruwe data">Toon ruwe data</button>
    </div>
    <form hidden>
        <pre class="explanation">{{json_encode($screening->request_data, JSON_PRETTY_PRINT)}}</pre>
    </form>
</section>
