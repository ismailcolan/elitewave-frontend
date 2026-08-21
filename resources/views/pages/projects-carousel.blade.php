@extends('layouts.layout5')
@php
    $title = 'Projects Carousel 01';
    $subtitle = 'Our Projects';
@endphp
@section('title', 'Projects Carousel 01 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="projects-page section-space">
        <div class="container">
            <div class="projects-page__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                    "992": {
                        "items": 3,
                        "margin": 30
                    }
                }
            }'>
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-1.jpg") }}" alt="Global Cargo">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Shipping</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Global Cargo</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-2.jpg") }}" alt="Logistics Cargo">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Logistics</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Logistics Cargo</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-3.jpg") }}" alt="Industrial Worker">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Warehouse</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Industrial Worker</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-4.jpg") }}" alt="Ocean Freight">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Maritime</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Ocean Freight</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-5.jpg") }}" alt="Container Handling">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Port</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Container Handling</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-6.jpg") }}" alt="Trucking Logistics">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Freight</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Trucking Logistics</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-1.jpg") }}" alt="Global Cargo">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Shipping</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Global Cargo</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-2.jpg") }}" alt="Logistics Cargo">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Logistics</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Logistics Cargo</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-3.jpg") }}" alt="Industrial Worker">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Warehouse</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Industrial Worker</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-4.jpg") }}" alt="Ocean Freight">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Maritime</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Ocean Freight</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-5.jpg") }}" alt="Container Handling">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Port</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Container Handling</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="project-card">
                        <div class="project-card__image">
                            <img src="{{ asset("/assets/images/projects/project-1-6.jpg") }}" alt="Trucking Logistics">
                        </div><!-- /.project-card__image -->
                        <div class="project-card__overlay">
                            <a href="{{ url("project-details") }}" class="project-card__btn">
                                <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card__btn -->
                        </div><!-- /.project-card__overlay -->
                        <div class="project-card__content">
                            <div class="project-card__content__inner">
                                <p class="project-card__category">Freight</p>
                                <h3 class="project-card__title">
                                    <a href="{{ url("project-details") }}">Trucking Logistics</a>
                                </h3>
                            </div><!-- /.project-card__content__inner -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
            </div><!-- /.projects-page__carousel -->
        </div><!-- /.container -->
    </section><!-- /.projects-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
