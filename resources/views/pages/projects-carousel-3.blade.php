@extends('layouts.layout5')
@php
    $title = 'Projects Carousel 03';
    $subtitle = 'Our Projects';
@endphp
@section('title', 'Projects Carousel 03 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="projects-four section-space">
        <div class="container">
            <div class="projects-four__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
                    "items": 1,
                    "margin": 10,
                    "loop": true,
                    "smartSpeed": 700,
                    "nav": false,
                    "dots": true,
                    "navText": ["<i class=\"icon-left-arrow\"></i>","<i class=\"icon-right-arrow\"></i>"],
                    "autoplay": true,
                    "responsive": {
                        "0": {
                            "items": 1,
                            "nav": true,
                            "dots": false,
                            "margin": 10
                        },
                        "768": {
                            "items": 2,
                            "margin": 30
                        },
                        "1200": {
                            "items": 3,
                            "margin": 30
                        }
                    }
                }'>
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-1.jpg" alt="project">
                            <img src="assets/images/projects/project-4-1.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Warehouse</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Industrial Worker</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-2.jpg" alt="project">
                            <img src="assets/images/projects/project-4-2.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Transport</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Logistics Cargo</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-3.jpg" alt="project">
                            <img src="assets/images/projects/project-4-3.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Shipping</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Global Cargo</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-4.jpg" alt="project">
                            <img src="assets/images/projects/project-4-4.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Maritime</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Ocean Freight</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-5.jpg" alt="project">
                            <img src="assets/images/projects/project-4-5.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Port</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Container Handling</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-6.jpg" alt="project">
                            <img src="assets/images/projects/project-4-6.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Freight</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Trucking Logistics</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-1.jpg" alt="project">
                            <img src="assets/images/projects/project-4-1.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Warehouse</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Industrial Worker</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-2.jpg" alt="project">
                            <img src="assets/images/projects/project-4-2.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Transport</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Logistics Cargo</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-3.jpg" alt="project">
                            <img src="assets/images/projects/project-4-3.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Shipping</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Global Cargo</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-4.jpg" alt="project">
                            <img src="assets/images/projects/project-4-4.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Maritime</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Ocean Freight</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-5.jpg" alt="project">
                            <img src="assets/images/projects/project-4-5.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Port</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Container Handling</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="assets/images/projects/project-4-6.jpg" alt="project">
                            <img src="assets/images/projects/project-4-6.jpg" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Freight</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="project-details">Trucking Logistics</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="project-details" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.item -->
            </div><!-- /.projects-four__carousel -->
        </div><!-- /.container -->
    </section><!-- /.projects-four section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
