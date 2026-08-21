@extends('layouts.layout5')
@php
    $title = 'Projects grid 03';
    $subtitle = 'Our Projects';
@endphp
@section('title', 'Projects Grid 03 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="projects-four section-space">
        <div class="container">
            <div class="row gutter-y-30">
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="{{ asset("/assets/images/projects/project-4-1.jpg") }}" alt="project">
                            <img src="{{ asset("/assets/images/projects/project-4-1.jpg") }}" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Warehouse</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="{{ url("project-details") }}">Industrial Worker</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="{{ url("project-details") }}" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.col-xl-4 col-md-6 -->
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="{{ asset("/assets/images/projects/project-4-2.jpg") }}" alt="project">
                            <img src="{{ asset("/assets/images/projects/project-4-2.jpg") }}" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Transport</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="{{ url("project-details") }}">Logistics Cargo</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="{{ url("project-details") }}" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.col-xl-4 col-md-6 -->
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="{{ asset("/assets/images/projects/project-4-3.jpg") }}" alt="project">
                            <img src="{{ asset("/assets/images/projects/project-4-3.jpg") }}" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Shipping</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="{{ url("project-details") }}">Global Cargo</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="{{ url("project-details") }}" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.col-xl-4 col-md-6 -->
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="{{ asset("/assets/images/projects/project-4-4.jpg") }}" alt="project">
                            <img src="{{ asset("/assets/images/projects/project-4-4.jpg") }}" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Maritime</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="{{ url("project-details") }}">Ocean Freight</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="{{ url("project-details") }}" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.col-xl-4 col-md-6 -->
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="{{ asset("/assets/images/projects/project-4-5.jpg") }}" alt="project">
                            <img src="{{ asset("/assets/images/projects/project-4-5.jpg") }}" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Port</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="{{ url("project-details") }}">Container Handling</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="{{ url("project-details") }}" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.col-xl-4 col-md-6 -->
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="projects-four__item">
                        <div class="projects-four__item__image">
                            <img src="{{ asset("/assets/images/projects/project-4-6.jpg") }}" alt="project">
                            <img src="{{ asset("/assets/images/projects/project-4-6.jpg") }}" alt="project">
                        </div><!-- /.projects-four__item__image -->
                        <div class="projects-four__item__content">
                            <div class="projects-four__item__inner">
                                <div class="projects-four__item__text">
                                    <p class="projects-four__item__category">Freight</p>
                                    <h3 class="projects-four__item__title">
                                        <a href="{{ url("project-details") }}">Trucking Logistics</a>
                                    </h3>
                                </div><!-- /.projects-four__item__text -->
                                <a href="{{ url("project-details") }}" class="projects-four__item__btn">
                                    <span class="projects-four__item__icon"><i class="icon-arrow-down"></i></span>
                                </a><!-- /.projects-four__item__btn -->
                            </div><!-- /.projects-four__item__inner -->
                        </div><!-- /.projects-four__item__content -->
                    </div><!-- /.projects-four__item -->
                </div><!-- /.col-xl-4 col-md-6 -->
            </div><!-- /.row gutter-y-30 -->
        </div><!-- /.container -->
    </section><!-- /.projects-four section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
