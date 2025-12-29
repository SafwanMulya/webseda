<div class="row g-4">
<div class="col-lg-12 col-md-6 col-12">
    @foreach (query()->index_limit('banner', 2) as $row)
        <a href="{{ $row->url }}">
            <img src="{{ $row->thumbnail }}" alt="" class="img-fluid mb-3 rounded">
        </a>
    @endforeach
</div>
</div>

