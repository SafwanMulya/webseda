<main class="main">
    <!-- Blog Details Section -->
    <section id="blog-details" class="blog-details section">
        <div class="container" data-aos="fade-up">

            <div class="article-hero shadow">
                <div class="hero-background">
                    <img src="{{ $detail->thumbnail }}" alt="Machine Learning in Healthcare" class="hero-bg-image">
                    <div class="hero-overlay"></div>
                </div>

                <div class="hero-content" data-aos="fade-up" data-aos-delay="200">
                    <h1>{{ $detail->title }}</h1>
                    <p class="hero-excerpt">{{ $detail->short_content }}</p>

                    <div class="author-meta">
                        <img src="{{ $detail->user->photo_user }}" alt="Dr. Sarah Chen" class="author-avatar">
                        <div class="author-details">
                            <h4>{{ $detail->user->name }}</h4>
                            <span>Healthcare Technology Researcher</span>
                        </div>
                        <div class="article-stats">
                            <span><i class="bi bi-calendar3"></i> {{ $detail->created_at->format('d F Y') }}</span>
                            <span><i class="bi bi-clock-history"></i> 12 min</span>
                            <span><i class="bi bi-chat-dots"></i> 48</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="article-body">
                <div class="sidebar-navigation" data-aos="fade-right">
                    <div class="nav-sticky">
                        <h3><i class="bi bi-list-ul"></i> Contents</h3>
                        <ul class="content-nav">
                            <li><a href="#overview" class="nav-link active">Overview</a></li>
                            <li><a href="#diagnostics">AI in Diagnostics</a></li>
                            <li><a href="#treatment">Treatment Planning</a></li>
                            <li><a href="#monitoring">Patient Monitoring</a></li>
                            <li><a href="#challenges">Challenges Ahead</a></li>
                            <li><a href="#conclusion">Future Outlook</a></li>
                        </ul>

                        <div class="reading-progress">
                            <div class="progress-bar">
                                <div class="progress-fill"></div>
                            </div>
                            <span class="progress-text">0% Complete</span>
                        </div>
                    </div>
                </div>

                <main class="main-content">
                    <section id="overview" class="content-block" data-aos="fade-up">
                        <div class="intro-text">
                            <p class="lead-paragraph">{{ $detail->title }}</p>
                            <p class="">{!! $detail->content !!}</p>
                        </div>
                    </section>
                </main>
            </div>
        </div>
    </section>

    <!-- /Blog Details Section -->

    <!-- Blog Comment Form Section -->
    <section id="blog-comment-form" class="blog-comment-form section">
        <div class="pt-4">
            {{ flc_comment_form() }}
        </div>
    </section>
    <!-- /Blog Comment Form Section -->
</main>
