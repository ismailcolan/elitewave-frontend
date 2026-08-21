@extends('layouts.layout5')
@php
    $title = 'Gallery carousel';
    $subtitle = 'Our Gallery';
@endphp
@section('title', 'Gallery carousel || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="gallery-page section-space">
        <div class="container">
            <div class="gallery-page__carousel transwide-owl__carousel  transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
                "items": 1,
                "margin": 10,
                "loop": true,
                "smartSpeed": 700,
                "nav": false,
                "navText": ["<i class=\"icon-left-arrow\"></i>","<i class=\"icon-right-arrow\"></i>"],
                "dots": true,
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
                    <div class="gallery-page__card">
                        <img src="{{ asset("/assets/images/gallery/gallery-1-1.jpg") }}" alt="gallery">
                        <div class="gallery-page__card__hover">
                            <a href="{{ url("assets/images/gallery/gallery-1-1.jpg") }}" class="img-popup">
                                <span class="gallery-page__card__icon"></span>
                            </a>
                        </div><!-- /.gallery-page__card__hover -->
                    </div><!-- /.gallery-page__card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="gallery-page__card">
                        <img src="{{ asset("/assets/images/gallery/gallery-1-2.jpg") }}" alt="gallery">
                        <div class="gallery-page__card__hover">
                            <a href="{{ url("assets/images/gallery/gallery-1-2.jpg") }}" class="img-popup">
                                <span class="gallery-page__card__icon"></span>
                            </a>
                        </div><!-- /.gallery-page__card__hover -->
                    </div><!-- /.gallery-page__card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="gallery-page__card">
                        <img src="{{ asset("/assets/images/gallery/gallery-1-3.jpg") }}" alt="gallery">
                        <div class="gallery-page__card__hover">
                            <a href="{{ url("assets/images/gallery/gallery-1-3.jpg") }}" class="img-popup">
                                <span class="gallery-page__card__icon"></span>
                            </a>
                        </div><!-- /.gallery-page__card__hover -->
                    </div><!-- /.gallery-page__card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="gallery-page__card">
                        <img src="{{ asset("/assets/images/gallery/gallery-1-8.jpg") }}" alt="gallery">
                        <div class="gallery-page__card__hover">
                            <a href="{{ url("assets/images/gallery/gallery-1-8.jpg") }}" class="img-popup">
                                <span class="gallery-page__card__icon"></span>
                            </a>
                        </div><!-- /.gallery-page__card__hover -->
                    </div><!-- /.gallery-page__card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="gallery-page__card">
                        <img src="{{ asset("/assets/images/gallery/gallery-1-5.jpg") }}" alt="gallery">
                        <div class="gallery-page__card__hover">
                            <a href="{{ url("assets/images/gallery/gallery-1-5.jpg") }}" class="img-popup">
                                <span class="gallery-page__card__icon"></span>
                            </a>
                        </div><!-- /.gallery-page__card__hover -->
                    </div><!-- /.gallery-page__card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="gallery-page__card">
                        <img src="{{ asset("/assets/images/gallery/gallery-1-6.jpg") }}" alt="gallery">
                        <div class="gallery-page__card__hover">
                            <a href="{{ url("assets/images/gallery/gallery-1-6.jpg") }}" class="img-popup">
                                <span class="gallery-page__card__icon"></span>
                            </a>
                        </div><!-- /.gallery-page__card__hover -->
                    </div><!-- /.gallery-page__card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="gallery-page__card">
                        <img src="{{ asset("/assets/images/gallery/gallery-1-9.jpg") }}" alt="gallery">
                        <div class="gallery-page__card__hover">
                            <a href="{{ url("assets/images/gallery/gallery-1-9.jpg") }}" class="img-popup">
                                <span class="gallery-page__card__icon"></span>
                            </a>
                        </div><!-- /.gallery-page__card__hover -->
                    </div><!-- /.gallery-page__card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="gallery-page__card">
                        <img src="{{ asset("/assets/images/gallery/gallery-1-10.jpg") }}" alt="gallery">
                        <div class="gallery-page__card__hover">
                            <a href="{{ url("assets/images/gallery/gallery-1-10.jpg") }}" class="img-popup">
                                <span class="gallery-page__card__icon"></span>
                            </a>
                        </div><!-- /.gallery-page__card__hover -->
                    </div><!-- /.gallery-page__card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="gallery-page__card">
                        <img src="{{ asset("/assets/images/gallery/gallery-1-11.jpg") }}" alt="gallery">
                        <div class="gallery-page__card__hover">
                            <a href="{{ url("assets/images/gallery/gallery-1-11.jpg") }}" class="img-popup">
                                <span class="gallery-page__card__icon"></span>
                            </a>
                        </div><!-- /.gallery-page__card__hover -->
                    </div><!-- /.gallery-page__card -->
                </div><!-- /.item -->
            </div><!-- /.gallery-page__carousel -->
        </div><!-- /.container -->
    </section><!-- /.gallery-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
