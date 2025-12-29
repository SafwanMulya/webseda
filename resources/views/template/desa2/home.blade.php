    <main class="main">
        <!-- Blog Hero Section -->
        <section id="blog-hero" class="blog-hero section">

            <div class="container-fluid p-0" data-aos="fade">

                <div class="blog-hero-slider swiper init-swiper">
                    <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 1000,
              "effect": "fade",
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": 1,
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              }
            }
          </script>
                    <div class="swiper-wrapper">
                        @foreach (query()->index('banner') as $row)
                            <div class="swiper-slide">
                                <div class="blog-hero-item">
                                    <img src="{{ $row->thumbnail }}" alt="" class="d-block w-100">
                                    <div class="blog-hero-content">
                                        <span class="category"></span>
                                        <h1>{{ $row->title }}</h1>
                                        <div class="meta">
                                            <span class="author">BY <a href="#">{{ $row->user->name }}</a></span>
                                            <span class="date">{{ $row->created_at->format('d F Y') }}</span>
                                            <span class="read-time">3 Minute Read</span>
                                            <span class="views">1.9k views</span>
                                        </div>
                                        <a href="blog-details.html" class="read-more">Continue Reading <i
                                                class="bi bi-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <!-- End slide item -->
                    </div>

                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>

                </div>

            </div>

        </section>
        <!-- /Blog Hero Section -->
        <!-- Layanan Section -->
        <div class="container">
            <div class="row g-4 justify-content-center mt-4">
                @foreach (get_menu('layanan') as $menu)
                    <div class="col-lg-2 col-md-3 col-6">
                        <div class="card border-0 shadow:hover scale-hover h-100 text-center" style="min-height: 200px" data-aos="fade-up">
                            <a href="{{ $menu->url }}"
                                class="icon-wrapper bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mt-5"
                                style="width:70px; height:70px;">
                                <img src="{{ $menu->icon }}" width="35" alt="icon">
                            </a>
                            <a href="{{ $menu->url }}" class="card-body">
                                <h6 class="card-title fw-semibold text-dark">
                                    {{ $menu->name }}
                                </h6>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <!-- /Layanan Section -->

        <!-- Featured Posts Section -->
        <section id="featured-posts" class="featured-posts section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <span class="description-title">Berita</span>
                <h2>Berita Terkini</h2>
                <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
            </div><!-- End Section Title -->
            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="blog-posts-slider swiper init-swiper">
                    <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 4500
              },
              "slidesPerView": 1,
              "spaceBetween": 40,
              "centeredSlides": true,
              "breakpoints": {
                "768": {
                  "slidesPerView": 1.5,
                  "spaceBetween": 30
                },
                "1200": {
                  "slidesPerView": 2.2,
                  "spaceBetween": 40
                }
              },
              "pagination": {
                "el": ".swiper-pagination",
                "clickable": true
              }
            }
          </script>
                    <div class="swiper-wrapper">
                        @foreach (query()->index('berita') as $row)
                            <div class="swiper-slide">

                                <article class="blog-card">
                                    <div class="blog-image">
                                        <img src="{{ $row->thumbnail }}" alt="Blog Image" loading="lazy">
                                        <div class="category-badge">{{ $row->category->name }}</div>
                                    </div>
                                    <div class="blog-content">
                                        <div class="author-info">
                                            <img src="{{ $row->user->photo_user }}" alt="Author"
                                                class="author-avatar">
                                            <div class="author-details">
                                                <span class="author-name">{{ $row->user->name }}</span>
                                                <span
                                                    class="publish-date">{{ $row->created_at->format('d F Y') }}</span>
                                            </div>
                                        </div>
                                        <h3><a href="{{ $row->link }}">{{ $row->title }}</a></h3>
                                        <p>{{ $row->short_content }}</p>
                                        <div class="blog-footer">
                                            <div class="reading-time">
                                                <i class="bi bi-clock"></i>
                                                <span>5 min read</span>
                                            </div>
                                            <a href="{{ $row->link }}" class="btn-read-more">
                                                <span>Selengkapnya</span>
                                                <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                        <!-- End slide item -->
                    </div>

                    <div class="swiper-pagination"></div>
                </div>

            </div>

        </section><!-- /Featured Posts Section -->

        <!-- Category Section Section -->
        <section id="category-section" class="category-section section">

            <div class="container mt-4">
                <!-- BARIS ATAS -->
                <div class="row gy-4 mb-4">
                    <!-- HERO POST -->
                    <div class="col-lg-8">
                        @foreach (query()->index_limit('berita', 4) as $row)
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
                                                <a class="fw-bold"
                                                    href="{{ $row->link }}">{{ $row->title }}</a>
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
                       <a href="/berita" class="btn btn-primary shadow-sm text-white mb-3" data-aos="fade-up">Lihat Detail</a>
                    </div>

                </div>
                {{-- layanan --}}
                <div class="col-lg-4">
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
                {{-- end layanan --}}
            </div>
            </div>
        </section>
        <!-- /Category Section Section -->
        <!-- /Category Section Section -->
        <section id="team" class="team section">
            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <span class="description-title">Perangkat Desa</span>
                <h2>Perangkat Desa</h2>
                <a href="/" class="text-dark">Beranda</a>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row g-4">
                    @foreach (query()->index('kepegawaian') as $row)
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="team-member">
                                <div class="member-image">
                                    <img src="{{ $row->thumbnail }}" class="img-fluid" alt=""
                                        loading="lazy">
                                    <div class="social-overlay">
                                        <div class="social-icons">
                                            <a href="#"><i class="bi bi-linkedin"></i></a>
                                            <a href="#"><i class="bi bi-twitter-x"></i></a>
                                            <a href="#"><i class="bi bi-instagram"></i></a>
                                            <a href="#"><i class="bi bi-whatsapp"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="member-info">
                                    <h4>{{ $row->title }}</h4>
                                    <span>{{ $row->field->jabatan }}</span>
                                </div>
                            </div><!-- End Team Member -->
                        </div>
                    @endforeach
                </div>
            </div>
        </section><!-- /Team Section -->



    </main>
