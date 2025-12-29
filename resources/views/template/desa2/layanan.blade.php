<div class="card shadow rounded mb-3 p-4">
    <h4 class="fw-bold mb-3">Layanan</h4>
    @foreach (get_menu('layanan') as $menu)
    <thead>
        <a href="{{ $menu->url }}" class="d-flex align-items-center mb-2 text-dark text-decoration-none">
            <img src="{{ $menu->icon }}" width="20" height="20" class="me-2">
            <span class="fw-bold">{{ $menu->name }}</span>
        </a>
    </thead>
    @endforeach
</div>
