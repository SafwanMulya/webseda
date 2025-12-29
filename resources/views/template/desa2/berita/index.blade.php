<section id="category-section" class="category-section section">

    <div class="container mt-4">
        <!-- BARIS ATAS -->
        <div class="row gy-4 mb-4">

            <!-- HERO POST -->
            <div class="col-lg-8">

                @foreach ($index as $row)
                    @if ($loop->first)
                        <article class="hero-post" data-aos="zoom-out">
                            <div class="post-img">
                                <img src="{{ $row->thumbnail }}" class="img-fluid" loading="lazy">
                            </div>
                            <div class="post-content">
                                <div class="author-info">
                                    <img src="{{ $row->user->photo_user }}" class="author-avatar">
                                    <div class="author-details">
                                        <span class="author-name">{{ $row->user->name }}</span>
                                        <span class="post-date">{{ $row->created_at->format('d F Y') }}</span>
                                    </div>
                                </div>
                                <h2 class="post-title">
                                    <a href="{{ $row->link }}">{{ $row->title }}</a>
                                </h2>
                                <p class="post-excerpt">{{ $row->short_content }}</p>
                            </div>
                        </article>
                        <div class="mt-2">
                        @else
                            <article class="sidebar-post shadow mb-4 mt-2" data-aos="fade-up">
                                <div class="post-img">
                                    <img src="{{ $row->thumbnail }}" class="img-fluid" loading="lazy">
                                </div>

                                <div class="post-content">
                                    <span class="post-category">{{ $row->category->name }}</span>

                                    <h4 class="title">
                                        <a class="fw-bold" href="{{ $row->link }}">{{ $row->title }}</a>
                                    </h4>
                                    <p class="">{{ $row->short_content }}</p>

                                    <div class="post-meta">
                                        <span class="post-date">
                                            {{ $row->created_at->format('d F Y') }}
                                        </span>
                                    </div>
                                </div>
                            </article>
                    @endif
                @endforeach
            </div>
            <section id="pagination-2" class="pagination-2 section">
                <div class="container">
                    {{ $index->links('pagination::bootstrap-5') }}
                </div>
            </section>
        </div>
        <div class="col-lg-4">
            {{ get_element('sidebar') }}
                    <div class="card shadow border-0 p-3 justify-content-center" data-aos="fade-up">
                         <h3 class="fw-bold p-3 text-center">Layanan</h3>
                        @foreach (query()->index('layanan') as $row)
                            <div class="card border mb-3 shadow-sm justify-content-center" data-aos="fade-up" style="height: 60px">
                            <div class="card-body border-0 d-flex align-items-center gap-3">
                                <!-- Icon -->
                                <a href="{{ $row->link }}" class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:45px;height:45px;">
                                    <i class="bi bi-file-text fs-5"></i>
                                </a>

                                <a href="{{ $row->link }}" class="mb-0 text-dark post-title">
                                    {{ $row->title }}
                                </a>
                            </div>
                        </div>
                        @endforeach
                         <a href="/layanan" class="btn btn-primary text-white shadow-sm" data-aos="fade-up">Lihat Detail</a>
                    </div>
                    <div class="mt-2">
                        <div class="card border-0 shadow p-3 justify-content-center">
                            <h3 class="fw-bold p-3 text-center">Agenda</h3>
                            @foreach (query()->index('agenda') as $row)
                                <div class="card-border mb-3 mt-2 d-flex align-items-center gap-3">
                                    <a href="{{ $row->link }}" class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:45px;height:45px;">
                                    <i class="bi bi-calendar2-event"></i>
                                </a>
                                <a href="{{ $row->link }}" class="mb-0 text-dark shadow:hover">
                                    {{ $row->title }}
                                </a>
                                </div>
                            @endforeach
                             <a href="/agenda" class="btn btn-primary shadow text-white" data-aos="fade-up">Lihat Detail</a>
                        </div>
                    </div>

        </div>
    </div>
    </div>
</section>
