@extends('layouts.layout5')
@php
    $title = 'Projects grid 02';
    $subtitle = 'Our Projects';
@endphp
@section('title', 'Projects Grid 02 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="projects-page section-space">
        <div class="container">
            <div class="row gutter-y-30">
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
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
                </div><!-- /.col-xl-4 col-md-6 -->
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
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
                </div><!-- /.col-xl-4 col-md-6 -->
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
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
                </div><!-- /.col-xl-4 col-md-6 -->
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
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
                </div><!-- /.col-xl-4 col-md-6 -->
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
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
                </div><!-- /.col-xl-4 col-md-6 -->
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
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
                </div><!-- /.col-xl-4 col-md-6 -->
            </div><!-- /.row gutter-y-30 -->
        </div><!-- /.container -->
    </section><!-- /.projects-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
