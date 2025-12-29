<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Favicons -->
    <link href="/template/desa2/img/favicon.png" rel="icon">
    <link href="/template/desa2/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="/template/desa2/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/template/desa2/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/template/desa2/vendor/aos/aos.css" rel="stylesheet">
    <link href="/template/desa2/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="/template/desa2/css/main.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: Story
  * Template URL: https://bootstrapmade.com/story-bootstrap-blog-template/
  * Updated: Aug 11 2025 with Bootstrap v5.3.7
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
    <style>
        .scale-hover {
            transition: transform .4s ease, box-shadow .4s ease;
        }

        .scale-hover:hover {
            transform: scale(1.15);
            box-shadow: 0 16px 35px rgba(0, 0, 0, .15);
        }
    </style>
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center position-relative shadow">
        <div class="container position-relative d-flex align-items-center justify-content-between">

            <a href="" class="logo d-flex align-items-center me-auto me-xl-0">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <img src="assets/img/logo.webp" alt="">
                <h1 class="sitename">Desa</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    @foreach (get_menu('header') as $menu)
                        @if ($menu->sub)
                            <li class="dropdown fw-bold"><a href=""><span
                                        class="fw-bold">{{ $menu->name }}</span> <i
                                        class="bi bi-chevron-down toggle-dropdown"></i></a>
                                <ul>
                                    @foreach ($menu->sub as $menu2)
                                        <li><a class="fw-bold" href="{{ $menu2->url }}">{{ $menu2->name }}</a></li>
                                    @endforeach

                                    {{-- <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i
                                        class="bi bi-chevron-down toggle-dropdown"></i></a>
                                <ul>
                                    <li><a href="#">Deep Dropdown 1</a></li>
                                    <li><a href="#">Deep Dropdown 2</a></li>
                                    <li><a href="#">Deep Dropdown 3</a></li>
                                    <li><a href="#">Deep Dropdown 4</a></li>
                                    <li><a href="#">Deep Dropdown 5</a></li>
                                </ul>
                            </li> --}}
                                </ul>
                            </li>
                        @else
                            <li><a href="{{ $menu->url }}" class="fw-bold">{{ $menu->name }}</a></li>
                        @endif
                    @endforeach


                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <div class="header-social-links">
                <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
                <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
            </div>

        </div>
    </header>
