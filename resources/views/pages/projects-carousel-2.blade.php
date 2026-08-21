@extends('layouts.layout5')
@php
    $title = 'Projects Carousel 02';
    $subtitle = 'Our Projects';
@endphp
@section('title', 'Projects Carousel 02 || Elite Wave 360 || Professional Transportation & Logistics')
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
                    "1200": {
                        "items": 3,
                        "margin": 30
                    }
                }
            }'>
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-1.jpg") }}" alt="Container Handling">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Port</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Container Handling</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-2.jpg") }}" alt="Logistics Cargo">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Logistics</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Logistics Cargo</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-3.jpg") }}" alt="Ocean Freight">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Maritime</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Ocean Freight</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-4.jpg") }}" alt="Global Cargo">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Shipping</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Global Cargo</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-5.jpg") }}" alt="Industrial Worker">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Warehouse</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Industrial Worker</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-6.jpg") }}" alt="Trucking Logistics">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Freight</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Trucking Logistics</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-1.jpg") }}" alt="Container Handling">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Port</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Container Handling</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-2.jpg") }}" alt="Logistics Cargo">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Logistics</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Logistics Cargo</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-3.jpg") }}" alt="Ocean Freight">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Maritime</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Ocean Freight</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-4.jpg") }}" alt="Global Cargo">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Shipping</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Global Cargo</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-5.jpg") }}" alt="Industrial Worker">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Warehouse</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Industrial Worker</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="project-card-two">
                        <div class="project-card-two__image">
                            <img src="{{ asset("/assets/images/projects/project-2-6.jpg") }}" alt="Trucking Logistics">
                        </div><!-- /.project-card-two__image -->
                        <div class="project-card-two__content">
                            <p class="project-card-two__category">Freight</p>
                            <h3 class="project-card-two__title">
                                <a href="{{ url("project-details") }}">Trucking Logistics</a>
                            </h3>
                            <p class="project-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p>
                            <a href="{{ url("project-details") }}" class="project-card-two__btn">
                                <span class="project-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.project-card-two__btn -->
                        </div><!-- /.project-card-two__content -->
                    </div><!-- /.project-card-two -->
                </div><!-- /.item -->
            </div><!-- /.projects-page__carousel -->
        </div><!-- /.container -->
    </section><!-- /.projects-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
