<main class="main">
    <section>
        <div class="container">
            <div class="container section-title" data-aos="fade-up">
                <span class="description-title">Layanan</span>
                <h2>Layanan</h2>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach (query()->index('layanan') as $row)
                    <div class="col-md-6 col-lg-4 col-12" data-aos="fade-up" data-aos-delay="200">
                        <div class="card border-0 scale-hover  shadow shadow-hover mb-3">
                            <div class="card-body border-0 d-flex align-items-center gap-3">
                                <!-- Icon -->
                                <a href="{{ $row->link }}" class="bg-info rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:45px;height:45px;">
                                    <i class="bi bi-file-text text-white fs-5"></i>
                                </a>

                                <a href="{{ $row->link }}" class="mb-0 text-dark">
                                    {{ $row->title }}
                                </a>

                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    </section>
</main>
