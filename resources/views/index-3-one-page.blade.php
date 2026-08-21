@extends('layouts.layout3onepage')
@section('title', 'Home Three Onepage || Elite Wave 360 || Professional Transportation & Logistics')
@php
    $css = '<link rel="stylesheet" href="' . asset('assets/css/color-2.css') . '"/>';
            
@endphp

@section('content')

        <section class="main-slider-three" id="home">
            <div class="main-slider-three__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav transwide-owl__carousel--custom-dots owl-carousel owl-theme" data-thumb-elm="#main-slider-three__thumb__custom-dots" data-owl-options='{
                "items": 1,
                "margin": 0,
                "animateIn": "fadeIn",
                "animateOut": "fadeOut",
                "loop": false,
                "smartSpeed": 700,
                "nav": false,
                "dots": false,
                "autoplay": true,
                "navText": ["<i class=\"icon-left-arrow\"></i>","<i class=\"icon-right-arrow\"></i>"]
            }'>
                <div class="main-slider-three__item">
                    <div class="main-slider-three__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-3-1.png);"></div><!-- /.main-slider-three__bg -->
                    <div class="main-slider-three__overlay"></div><!-- /.main-slider-three__overlay -->
                    <div class="container">
                        <div class="row gutter-y-40">
                            <div class="col-xl-6 col-lg-8 col-md-10">
                                <div class="main-slider-three__content">
                                    <div class="main-slider-three__top">
                                        <h6 class="main-slider-three__tagline">Transport & Logistic Company</h6>
                                    </div><!-- /.tagline -->
                                    <h2 class="main-slider-three__title">
                                        <span class="main-slider-three__title__inner">
                                            Speedy & <br> Reliable Service <br> Fulfillment
                                        </span>
                                    </h2><!-- /.title -->
                                    <div class="main-slider-three__products">
                                        <span class="main-slider-three__products__icon"><i class="icon-product"></i></span>
                                        <div class="main-slider-three__products__inner">
                                            <p class="main-slider-three__products__title">Product <br> Transport</p>
                                            <h4 class="main-slider-three__products__count count-box">
                                                <span class="count-text" data-stop="230" data-speed="1500">0</span>
                                                <span>K</span>
                                            </h4>
                                        </div>
                                        <img src="{{ asset("/assets/images/shapes/main-slider-shape-3-3.png") }}" alt="shape" class="main-slider-three__products__shape">
                                    </div><!-- /.products-info -->
                                    <div class="main-slider-three__button">
                                        <div class="main-slider-three__button__inner">
                                            <a href="{{ url("about") }}" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                                            </a><!-- /.transwide-btn -->
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                </div><!-- /.main-slider-three__content -->
                            </div><!-- /.col-xl-6 col-lg-8 col-md-10 -->
                        </div><!-- /.row gutter-y-40 -->
                    </div><!-- /.container -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-3-1.png") }}" alt="shape" class="main-slider-three__shape-1">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-3-2.png") }}" alt="shape" class="main-slider-three__shape-2">
                </div><!-- /.main-slider-three__item -->
                <div class="main-slider-three__item">
                    <div class="main-slider-three__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-3-1.png);"></div><!-- /.main-slider-three__bg -->
                    <div class="main-slider-three__overlay"></div><!-- /.main-slider-three__overlay -->
                    <div class="container">
                        <div class="row gutter-y-40">
                            <div class="col-xl-6 col-lg-8 col-md-10">
                                <div class="main-slider-three__content">
                                    <div class="main-slider-three__top">
                                        <h6 class="main-slider-three__tagline">Transport & Logistic Company</h6>
                                    </div><!-- /.tagline -->
                                    <h2 class="main-slider-three__title">
                                        <span class="main-slider-three__title__inner">
                                            Speedy & <br> Reliable Service <br> Fulfillment
                                        </span>
                                    </h2><!-- /.title -->
                                    <div class="main-slider-three__products">
                                        <span class="main-slider-three__products__icon"><i class="icon-product"></i></span>
                                        <div class="main-slider-three__products__inner">
                                            <p class="main-slider-three__products__title">Product <br> Transport</p>
                                            <h4 class="main-slider-three__products__count count-box">
                                                <span class="count-text" data-stop="230" data-speed="1500">0</span>
                                                <span>K</span>
                                            </h4>
                                        </div>
                                        <img src="{{ asset("/assets/images/shapes/main-slider-shape-3-3.png") }}" alt="shape" class="main-slider-three__products__shape">
                                    </div><!-- /.products-info -->
                                    <div class="main-slider-three__button">
                                        <div class="main-slider-three__button__inner">
                                            <a href="{{ url("about") }}" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                                            </a><!-- /.transwide-btn -->
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                </div><!-- /.main-slider-three__content -->
                            </div><!-- /.col-xl-6 col-lg-8 col-md-10 -->
                        </div><!-- /.row gutter-y-40 -->
                    </div><!-- /.container -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-3-1.png") }}" alt="shape" class="main-slider-three__shape-1">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-3-2.png") }}" alt="shape" class="main-slider-three__shape-2">
                </div><!-- /.main-slider-three__item -->
                <div class="main-slider-three__item">
                    <div class="main-slider-three__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-3-1.png);"></div><!-- /.main-slider-three__bg -->
                    <div class="main-slider-three__overlay"></div><!-- /.main-slider-three__overlay -->
                    <div class="container">
                        <div class="row gutter-y-40">
                            <div class="col-xl-6 col-lg-8 col-md-10">
                                <div class="main-slider-three__content">
                                    <div class="main-slider-three__top">
                                        <h6 class="main-slider-three__tagline">Transport & Logistic Company</h6>
                                    </div><!-- /.tagline -->
                                    <h2 class="main-slider-three__title">
                                        <span class="main-slider-three__title__inner">
                                            Speedy & <br> Reliable Service <br> Fulfillment
                                        </span>
                                    </h2><!-- /.title -->
                                    <div class="main-slider-three__products">
                                        <span class="main-slider-three__products__icon"><i class="icon-product"></i></span>
                                        <div class="main-slider-three__products__inner">
                                            <p class="main-slider-three__products__title">Product <br> Transport</p>
                                            <h4 class="main-slider-three__products__count count-box">
                                                <span class="count-text" data-stop="230" data-speed="1500">0</span>
                                                <span>K</span>
                                            </h4>
                                        </div>
                                        <img src="{{ asset("/assets/images/shapes/main-slider-shape-3-3.png") }}" alt="shape" class="main-slider-three__products__shape">
                                    </div><!-- /.products-info -->
                                    <div class="main-slider-three__button">
                                        <div class="main-slider-three__button__inner">
                                            <a href="{{ url("about") }}" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                                            </a><!-- /.transwide-btn -->
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                </div><!-- /.main-slider-three__content -->
                            </div><!-- /.col-xl-6 col-lg-8 col-md-10 -->
                        </div><!-- /.row gutter-y-40 -->
                    </div><!-- /.container -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-3-1.png") }}" alt="shape" class="main-slider-three__shape-1">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-3-2.png") }}" alt="shape" class="main-slider-three__shape-2">
                </div><!-- /.main-slider-three__item -->
            </div><!-- /.main-slider-three__carousel -->
            <div class="main-slider-three__thumb" id='main-slider-three__thumb__custom-dots'>
                <div class="main-slider-three__thumb__item main-slider-three__thumb__item--1 owl-dot">
                    <img src="{{ asset("/assets/images/main-slider/main-slider-thumb-3-1.jpg") }}" alt="slider thumb">
                </div>
                <div class="main-slider-three__thumb__item main-slider-three__thumb__item--2 owl-dot">
                    <img src="{{ asset("/assets/images/main-slider/main-slider-thumb-3-2.jpg") }}" alt="slider thumb">
                </div>
                <div class="main-slider-three__thumb__item main-slider-three__thumb__item--3 owl-dot">
                    <img src="{{ asset("/assets/images/main-slider/main-slider-thumb-3-3.jpg") }}" alt="slider thumb">
                </div>
            </div><!-- /.main-slider-three__thumb -->
        </section><!-- /.main-slider-three -->
        <div class="client-carousel section-space">
            <div class="container">
                <div class="client-carousel__carousel transwide-owl__carousel owl-theme owl-carousel" data-owl-options='{
                    "items": 5,
                    "margin": 65,
                    "smartSpeed": 700,
                    "loop":true,
                    "autoplay": 6000,
                    "nav":false,
                    "dots":false,
                    "navText": ["<i class=\"icon-left-arrow\"></i>","<i class=\"icon-right-arrow\"></i>"],
                    "responsive":{
                        "0":{
                            "items": 2,
                            "margin": 40
                        },
                        "500":{
                            "items": 3,
                            "margin": 40
                        },
                        "768":{
                            "items": 3,
                            "margin": 80
                        },
                        "992":{
                            "items": 4,
                            "margin": 60
                        },
                        "1200":{
                            "items": 5,
                            "margin": 109
                        }
                    }
                    }'>
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/brand/brand-2-1.png") }}" alt="EliteWave 360" class="client-carousel__image">
                        <img src="{{ asset("/assets/images/brand/brand-2-1-hover.png") }}" alt="EliteWave 360" class="client-carousel__hover-image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/brand/brand-2-1.png") }}" alt="EliteWave 360" class="client-carousel__image">
                        <img src="{{ asset("/assets/images/brand/brand-2-1-hover.png") }}" alt="EliteWave 360" class="client-carousel__hover-image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/brand/brand-2-1.png") }}" alt="EliteWave 360" class="client-carousel__image">
                        <img src="{{ asset("/assets/images/brand/brand-2-1-hover.png") }}" alt="EliteWave 360" class="client-carousel__hover-image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/brand/brand-2-1.png") }}" alt="EliteWave 360" class="client-carousel__image">
                        <img src="{{ asset("/assets/images/brand/brand-2-1-hover.png") }}" alt="EliteWave 360" class="client-carousel__hover-image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/brand/brand-2-1.png") }}" alt="EliteWave 360" class="client-carousel__image">
                        <img src="{{ asset("/assets/images/brand/brand-2-1-hover.png") }}" alt="EliteWave 360" class="client-carousel__hover-image">
                    </div><!-- /.owl-slide-item-->
                </div><!-- /.client-carousel__carousel -->
            </div><!-- /.container -->
        </div><!-- /.client-carousel section-space -->
        <section class="features-one">
            <div class="container">
                <div class="row gutter-y-30">
                    <div class="col-xl-4 col-md-6">
                        <div class="features-one__card">
                            <div class="features-one__card__bg" style="background-image: url(assets/images/resources/feature-1-1.jpg);"></div><!-- /.features-card-bg -->
                            <div class="features-one__card__inner">
                                <div class="features-one__card__top">
                                    <div class="features-one__card__icon-box">
                                        <span class="features-one__card__icon"><i class="icon-lowest-price-1"></i></span>
                                    </div><!-- /.features-one__card__icon-box -->
                                    <div class="features-one__card__top__inner">
                                        <h3 class="features-one__card__title">
                                            <a href="{{ url("about") }}">Cost <br> Optimization</a>
                                        </h3>
                                    </div><!-- /.features-one__card__top__inner -->
                                </div><!-- /.features-one__card__top -->
                                <div class="features-one__card__content">
                                    <p class="features-one__card__text">
                                        There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.
                                    </p>
                                    <a href="{{ url("about") }}" class="transwide-btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Read More</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Read More</span>
                                    </a>
                                </div><!-- /.features-one__card__content -->
                            </div><!-- /.features-one__card__inner -->
                        </div><!-- /.features-one__card -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                    <div class="col-xl-4 col-md-6">
                        <div class="features-one__card">
                            <div class="features-one__card__bg" style="background-image: url(assets/images/resources/feature-1-2.jpg);"></div><!-- /.features-card-bg -->
                            <div class="features-one__card__inner">
                                <div class="features-one__card__top">
                                    <div class="features-one__card__icon-box">
                                        <span class="features-one__card__icon"><i class="icon-fast-delivery"></i></span>
                                    </div><!-- /.features-one__card__icon-box -->
                                    <div class="features-one__card__top__inner">
                                        <h3 class="features-one__card__title">
                                            <a href="{{ url("about") }}">Reduced <br> Transit Timing</a>
                                        </h3>
                                    </div><!-- /.features-one__card__top__inner -->
                                </div><!-- /.features-one__card__top -->
                                <div class="features-one__card__content">
                                    <p class="features-one__card__text">
                                        Mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account.
                                    </p>
                                    <a href="{{ url("about") }}" class="transwide-btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Read More</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Read More</span>
                                    </a>
                                </div><!-- /.features-one__card__content -->
                            </div><!-- /.features-one__card__inner -->
                        </div><!-- /.features-one__card -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                    <div class="col-xl-4 col-md-6">
                        <div class="features-one__card">
                            <div class="features-one__card__bg" style="background-image: url(assets/images/resources/feature-1-3.jpg);"></div><!-- /.features-card-bg -->
                            <div class="features-one__card__inner">
                                <div class="features-one__card__top">
                                    <div class="features-one__card__icon-box">
                                        <span class="features-one__card__icon"><i class="icon-warehouse"></i></span>
                                    </div><!-- /.features-one__card__icon-box -->
                                    <div class="features-one__card__top__inner">
                                        <h3 class="features-one__card__title">
                                            <a href="{{ url("about") }}">Warehouse <br> Operation</a>
                                        </h3>
                                    </div><!-- /.features-one__card__top__inner -->
                                </div><!-- /.features-one__card__top -->
                                <div class="features-one__card__content">
                                    <p class="features-one__card__text">
                                        Expound the actual teachings of the great explorer of the truth, the master-builder of human happiness.
                                    </p>
                                    <a href="{{ url("about") }}" class="transwide-btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Read More</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Read More</span>
                                    </a>
                                </div><!-- /.features-one__card__content -->
                            </div><!-- /.features-one__card__inner -->
                        </div><!-- /.features-one__card -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                </div><!-- /.row gutter-y-30 -->
            </div><!-- /.container -->
        </section><!-- /.features-one -->
        <section class="about-three section-space" id="about">
            <div class="container">
                <div class="row gutter-y-50">
                    <div class="col-lg-6 col-xl-5 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="about-three__image">
                            <img src="{{ asset("/assets/images/about/about-3-1.jpg") }}" alt="about">
                        </div><!-- /.about-three__image -->
                    </div><!-- /.col-lg-6 col-xl-5 -->
                    <div class="col-lg-6 col-xl-7">
                        <div class="about-three__content">
                            <div class="sec-title @@extraClassName wow fadeInUp" data-wow-duration="1500ms">
                                <div class="sec-title__top">
                                    <h6 class="sec-title__tagline">About Us</h6><!-- /.sec-title__tagline -->
                                    <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-3.png") }}" alt="About Us" class="sec-title__shape">
                                </div><!-- /.sec-title__top -->
                                <h3 class="sec-title__title">Smart Logistics & Transport Solutions Company</h3><!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <p class="about-three__text wow fadeInUp" data-wow-duration="1500ms">
                                There are many variations of passages about of Lorem Ipsum avalable, but the majority have suffered alteration free in some form, by injected avalable, but the majority have suffered alteration free in some.
                            </p><!-- /.about-three__text -->
                            <div class="about-three__info">
                                <div class="about-three__skill wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                    <div class="about-three__skill__inner">
                                        <div class="progress-box">
                                            <h4 class="progress-box__title">Transport</h4>
                                            <div class="progress-box__bar">
                                                <div class="progress-box__bar__inner count-bar" data-percent="90%">
                                                    <div class="progress-box__number count-text">90%</div>
                                                </div>
                                            </div>
                                        </div><!-- /.skills-item -->
                                        <div class="progress-box">
                                            <h4 class="progress-box__title">Experience</h4>
                                            <div class="progress-box__bar">
                                                <div class="progress-box__bar__inner count-bar" data-percent="80%">
                                                    <div class="progress-box__number count-text">80%</div>
                                                </div>
                                            </div>
                                        </div><!-- /.skills-item -->
                                        <div class="progress-box">
                                            <h4 class="progress-box__title">Warehouse Full</h4>
                                            <div class="progress-box__bar">
                                                <div class="progress-box__bar__inner count-bar" data-percent="70%">
                                                    <div class="progress-box__number count-text">70%</div>
                                                </div>
                                            </div>
                                        </div><!-- /.skills-item -->
                                    </div><!-- /.about-three__skill__inner -->
                                    <a href="{{ url("contact") }}" class="transwide-btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                                    </a><!-- /.transwide-btn -->
                                </div><!-- /.about-three__skill -->
                                <div class="about-three__funfact wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                    <div class="about-three__funfact__inner">
                                        <div class="about-three__funfact__box">
                                            <h4 class="about-three__funfact__count count-box">
                                                <span class="count-text" data-stop="20" data-speed="1500">0</span>
                                                <span>K</span>
                                            </h4>
                                            <p class="about-three__funfact__title">Product Transport</p>
                                        </div><!-- /.about-three__funfact__box -->
                                        <img src="{{ asset("/assets/images/shapes/about-shape-3-3.png") }}" alt="shape" class="about-three__funfact__shape">
                                    </div><!-- /.about-three__funfact__inner -->
                                    <img src="{{ asset("/assets/images/about/about-3-2.jpg") }}" alt="about" class="about-three__funfact__image">
                                </div><!-- /.about-three__funfact -->
                            </div><!-- /.about-three__info -->
                        </div><!-- /.about-three__content -->
                    </div><!-- /.col-lg-6 col-xl-7 -->
                </div><!-- /.row gutter-y-50 -->
            </div><!-- /.container -->
            <div class="about-three__bg"></div><!-- /.about-three__bg -->
            <img src="{{ asset("/assets/images/shapes/about-shape-3-1.png") }}" alt="shape" class="about-three__shape-1">
            <img src="{{ asset("/assets/images/shapes/about-shape-3-2.png") }}" alt="shape" class="about-three__shape-2">
        </section><!-- /.about-three section-space -->
        <section class="services-three section-space" id="services">
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Our Services</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-3.png") }}" alt="Our Services" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">We’re providing Best <br> Service to Clients</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="row gutter-y-40">
                    <div class="col-xl-6 col-lg-7 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="services-three__image">
                            <img src="{{ asset("/assets/images/services/service-3-1.png") }}" alt="services">
                        </div><!-- /.services-three__image -->
                    </div><!-- /.col-xl-6 col-lg-7 -->
                    <div class="col-xl-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="services-three__wrapper">
                            <div class="services-three__item">
                                <div class="services-three__item__content">
                                    <div class="services-three__item__inner">
                                        <div class="services-three__item__icon-box">
                                            <span class="services-three__item__icon"><i class="icon-package-2"></i></span>
                                        </div><!-- /.services-three__item__icon-box -->
                                        <h3 class="services-three__item__title">
                                            <a href="{{ url("service-d-safety-reliable") }}">Safety <br> Service</a>
                                        </h3><!-- /.services-three__item__title -->
                                    </div><!-- /.services-three__item__inner -->
                                    <span class="services-three__item__number"></span><!-- /.services-three__item__number -->
                                </div><!-- /.services-three__item__content -->
                                <a href="{{ url("service-d-safety-reliable") }}" class="services-three__item__btn">
                                    <span class="services-three__item__btn__icon"><i class="icon-right-arrow"></i></span>
                                </a><!-- /.services-three__item__btn -->
                            </div><!-- /.services-three__item -->
                            <div class="services-three__item">
                                <div class="services-three__item__content">
                                    <div class="services-three__item__inner">
                                        <div class="services-three__item__icon-box">
                                            <span class="services-three__item__icon"><i class="icon-order-tracking"></i></span>
                                        </div><!-- /.services-three__item__icon-box -->
                                        <h3 class="services-three__item__title">
                                            <a href="{{ url("service-d-real-time-tracking") }}">Real Time <br> Tracking</a>
                                        </h3><!-- /.services-three__item__title -->
                                    </div><!-- /.services-three__item__inner -->
                                    <span class="services-three__item__number"></span><!-- /.services-three__item__number -->
                                </div><!-- /.services-three__item__content -->
                                <a href="{{ url("service-d-real-time-tracking") }}" class="services-three__item__btn">
                                    <span class="services-three__item__btn__icon"><i class="icon-right-arrow"></i></span>
                                </a><!-- /.services-three__item__btn -->
                            </div><!-- /.services-three__item -->
                            <div class="services-three__item">
                                <div class="services-three__item__content">
                                    <div class="services-three__item__inner">
                                        <div class="services-three__item__icon-box">
                                            <span class="services-three__item__icon"><i class="icon-picup"></i></span>
                                        </div><!-- /.services-three__item__icon-box -->
                                        <h3 class="services-three__item__title">
                                            <a href="{{ url("service-d-on-time-delivery") }}">On-Time <br> Delivery</a>
                                        </h3><!-- /.services-three__item__title -->
                                    </div><!-- /.services-three__item__inner -->
                                    <span class="services-three__item__number"></span><!-- /.services-three__item__number -->
                                </div><!-- /.services-three__item__content -->
                                <a href="{{ url("service-d-on-time-delivery") }}" class="services-three__item__btn">
                                    <span class="services-three__item__btn__icon"><i class="icon-right-arrow"></i></span>
                                </a><!-- /.services-three__item__btn -->
                            </div><!-- /.services-three__item -->
                            <div class="services-three__item">
                                <div class="services-three__item__content">
                                    <div class="services-three__item__inner">
                                        <div class="services-three__item__icon-box">
                                            <span class="services-three__item__icon"><i class="icon-worldwide"></i></span>
                                        </div><!-- /.services-three__item__icon-box -->
                                        <h3 class="services-three__item__title">
                                            <a href="{{ url("service-d-worldwide-transport") }}">Worldwide <br> Transport</a>
                                        </h3><!-- /.services-three__item__title -->
                                    </div><!-- /.services-three__item__inner -->
                                    <span class="services-three__item__number"></span><!-- /.services-three__item__number -->
                                </div><!-- /.services-three__item__content -->
                                <a href="{{ url("service-d-worldwide-transport") }}" class="services-three__item__btn">
                                    <span class="services-three__item__btn__icon"><i class="icon-right-arrow"></i></span>
                                </a><!-- /.services-three__item__btn -->
                            </div><!-- /.services-three__item -->
                            <div class="services-three__item">
                                <div class="services-three__item__content">
                                    <div class="services-three__item__inner">
                                        <div class="services-three__item__icon-box">
                                            <span class="services-three__item__icon"><i class="icon-solution"></i></span>
                                        </div><!-- /.services-three__item__icon-box -->
                                        <h3 class="services-three__item__title">
                                            <a href="{{ url("service-d-one-step-solutions") }}">One Step <br> Solutions</a>
                                        </h3><!-- /.services-three__item__title -->
                                    </div><!-- /.services-three__item__inner -->
                                    <span class="services-three__item__number"></span><!-- /.services-three__item__number -->
                                </div><!-- /.services-three__item__content -->
                                <a href="{{ url("service-d-one-step-solutions") }}" class="services-three__item__btn">
                                    <span class="services-three__item__btn__icon"><i class="icon-right-arrow"></i></span>
                                </a><!-- /.services-three__item__btn -->
                            </div><!-- /.services-three__item -->
                            <div class="services-three__item">
                                <div class="services-three__item__content">
                                    <div class="services-three__item__inner">
                                        <div class="services-three__item__icon-box">
                                            <span class="services-three__item__icon"><i class="icon-7"></i></span>
                                        </div><!-- /.services-three__item__icon-box -->
                                        <h3 class="services-three__item__title">
                                            <a href="{{ url("service-d-24-7-important") }}">24/7 <br> Service</a>
                                        </h3><!-- /.services-three__item__title -->
                                    </div><!-- /.services-three__item__inner -->
                                    <span class="services-three__item__number"></span><!-- /.services-three__item__number -->
                                </div><!-- /.services-three__item__content -->
                                <a href="{{ url("service-d-24-7-important") }}" class="services-three__item__btn">
                                    <span class="services-three__item__btn__icon"><i class="icon-right-arrow"></i></span>
                                </a><!-- /.services-three__item__btn -->
                            </div><!-- /.services-three__item -->
                        </div><!-- /.services-three__wrapper -->
                    </div><!-- /.col-xl-6 -->
                </div><!-- /.row gutter-y-40 -->
            </div><!-- /.container -->
        </section><!-- /.services-three section-space -->
        <section class="projects-three section-space" id="projects">
            <div class="projects-three__bg" style="background-image: url(assets/images/shapes/projects-bg-shape-3-1.png);"></div>
            <div class="projects-three__bg-2" style="background-image: url(assets/images/shapes/projects-bg-shape-3-2.png);"></div>
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Latest Project</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-3.png") }}" alt="Latest Project" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">Our recently Completed <br> Latest Projects </h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="projects-three__wrapper">
                    <div class="projects-three__item active">
                        <img src="{{ asset("/assets/images/projects/project-3-1.jpg") }}" alt="project">
                        <div class="projects-three__item__content">
                            <div class="projects-three__item__content__inner">
                                <a href="{{ url("project-details") }}" class="projects-three__item__btn">
                                    <span class="projects-three__item__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a>
                                <p class="projects-three__item__category">Transport</p>
                                <h3 class="projects-three__item__title">
                                    <a href="{{ url("project-details") }}">Logistics Cargo</a>
                                </h3>
                            </div>
                        </div>
                    </div><!-- /.projects-three__item -->
                    <div class="projects-three__item">
                        <img src="{{ asset("/assets/images/projects/project-3-2.jpg") }}" alt="project">
                        <div class="projects-three__item__content">
                            <div class="projects-three__item__content__inner">
                                <a href="{{ url("project-details") }}" class="projects-three__item__btn">
                                    <span class="projects-three__item__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a>
                                <p class="projects-three__item__category">Freight</p>
                                <h3 class="projects-three__item__title">
                                    <a href="{{ url("project-details") }}">Trucking Logistics</a>
                                </h3>
                            </div>
                        </div>
                    </div><!-- /.projects-three__item -->
                    <div class="projects-three__item">
                        <img src="{{ asset("/assets/images/projects/project-3-3.jpg") }}" alt="project">
                        <div class="projects-three__item__content">
                            <div class="projects-three__item__content__inner">
                                <a href="{{ url("project-details") }}" class="projects-three__item__btn">
                                    <span class="projects-three__item__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a>
                                <p class="projects-three__item__category">Sgipping</p>
                                <h3 class="projects-three__item__title">
                                    <a href="{{ url("project-details") }}">Global Plane</a>
                                </h3>
                            </div>
                        </div>
                    </div><!-- /.projects-three__item -->
                </div><!-- /.projects-three__wrapper -->
            </div><!-- /.container -->
            <img src="{{ asset("/assets/images/shapes/projects-shape-3-1.png") }}" alt="shape" class="projects-three__shape-1">
            <img src="{{ asset("/assets/images/shapes/projects-shape-3-2.png") }}" alt="shape" class="projects-three__shape-2">
            <img src="{{ asset("/assets/images/shapes/projects-shape-3-3.png") }}" alt="shape" class="projects-three__shape-3">
            <img src="{{ asset("/assets/images/shapes/projects-shape-3-4.png") }}" alt="shape" class="projects-three__shape-4">
            <img src="{{ asset("/assets/images/shapes/projects-shape-3-5.png") }}" alt="shape" class="projects-three__shape-5">
            <img src="{{ asset("/assets/images/shapes/projects-shape-3-6.png") }}" alt="shape" class="projects-three__shape-6">
        </section><!-- /.projects-three section-space -->
        <section class="testimonials-three section-space" id="testimonials">
            <div class="container">
                <div class="row gutter-y-50 align-items-end">
                    <div class="col-xl-9 col-md-8">
                        <div class="sec-title  wow fadeInUp" data-wow-duration="1500ms">
                            <div class="sec-title__top">
                                <h6 class="sec-title__tagline">Testimoniala</h6><!-- /.sec-title__tagline -->
                                <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-3.png") }}" alt="Testimoniala" class="sec-title__shape">
                            </div><!-- /.sec-title__top -->
                            <h3 class="sec-title__title">See What People are <br> Talking About?</h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                    </div><!-- /.col-xl-9 col-md-8 -->
                    <div class="col-xl-3 col-md-4">
                        <div class="testimonials-three__custome-navs"></div><!-- /.testimonials-three__custome-navs -->
                    </div><!-- /.col-xl-3 col-md-4 -->
                </div><!-- /.row gutter-y-50 -->
            </div><!-- /.container -->
            <div class="testimonials-three__container container">
                <div class="testimonials-three__carousel transwide-owl__carousel owl-theme owl-carousel" data-owl-options='{
                    "items": 1,
                    "margin": 30,
                    "smartSpeed": 700,
                    "loop": true,
                    "autoplay": 600,
                    "nav": false,
                    "dots": false,
                    "navContainer": ".testimonials-three__custome-navs",
                    "navText": ["<i class=\"icon-left-arrow\"></i>","<i class=\"icon-right-arrow\"></i>"],
                    "responsive":{
                        "0":{
                            "items": 1,
                            "margin": 10
                        },
                        "768":{
                            "items": 1.28
                        },
                        "992":{
                            "items": 1.6
                        },
                        "1200":{
                            "items": 1.9
                        },
                        "1300":{
                            "items": 2.15
                        },
                        "1400":{
                            "items": 2.25
                        },
                        "1600":{
                            "items": 2.4
                        },
                        "1800":{
                            "items": 2.6
                        }
                    }
                    }'>
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="testimonial-card-two">
                            <div class="testimonial-card-two__top">
                                <div class="testimonial-card-two__info">
                                    <div class="testimonial-card-two__image">
                                        <img src="{{ asset("/assets/images/testimonials/testimonial-3-1.png") }}" alt="Darlene Robertson">
                                    </div><!-- /.testimonial-card-two__image -->
                                    <div class="testimonial-card-two__identity">
                                        <div class="transwide-ratings">
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                        </div><!-- /.transwide-ratings -->
                                        <h5 class="testimonial-card-two__name">Darlene Robertson</h5>
                                        <p class="testimonial-card-two__designation">Customer</p>
                                    </div><!-- /.testimonial-card-two__identity -->
                                </div><!-- /.testimonial-card-two__info -->
                                <span class="testimonial-card-two__icon"><i class="icon-quote-2"></i></span>
                            </div><!-- /.testimonial-card-two__top -->
                            <p class="testimonial-card-two__quote">
                                Highly satisfied with the support and guidance provided by EliteWave 360. Their team's knowledge professionalism have been instrumental in keeping our business on the cutting edge.
                            </p><!-- /.testimonial-card-two__quote -->
                        </div><!-- /.testimonial-card-two -->
                    </div><!-- /.owl-slide-item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="testimonial-card-two">
                            <div class="testimonial-card-two__top">
                                <div class="testimonial-card-two__info">
                                    <div class="testimonial-card-two__image">
                                        <img src="{{ asset("/assets/images/testimonials/testimonial-3-2.png") }}" alt="Martin Jhon">
                                    </div><!-- /.testimonial-card-two__image -->
                                    <div class="testimonial-card-two__identity">
                                        <div class="transwide-ratings">
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                        </div><!-- /.transwide-ratings -->
                                        <h5 class="testimonial-card-two__name">Martin Jhon</h5>
                                        <p class="testimonial-card-two__designation">Customer</p>
                                    </div><!-- /.testimonial-card-two__identity -->
                                </div><!-- /.testimonial-card-two__info -->
                                <span class="testimonial-card-two__icon"><i class="icon-quote-2"></i></span>
                            </div><!-- /.testimonial-card-two__top -->
                            <p class="testimonial-card-two__quote">
                                Just Photoshop out the dog, add a baby, and make the curtains blue make it pop i was wondering if my cat could be placed over the logo in the flyer, for can you make it look like this.
                            </p><!-- /.testimonial-card-two__quote -->
                        </div><!-- /.testimonial-card-two -->
                    </div><!-- /.owl-slide-item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="testimonial-card-two">
                            <div class="testimonial-card-two__top">
                                <div class="testimonial-card-two__info">
                                    <div class="testimonial-card-two__image">
                                        <img src="{{ asset("/assets/images/testimonials/testimonial-3-3.png") }}" alt="Kevin Martin">
                                    </div><!-- /.testimonial-card-two__image -->
                                    <div class="testimonial-card-two__identity">
                                        <div class="transwide-ratings">
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                        </div><!-- /.transwide-ratings -->
                                        <h5 class="testimonial-card-two__name">Kevin Martin</h5>
                                        <p class="testimonial-card-two__designation">Customer</p>
                                    </div><!-- /.testimonial-card-two__identity -->
                                </div><!-- /.testimonial-card-two__info -->
                                <span class="testimonial-card-two__icon"><i class="icon-quote-2"></i></span>
                            </div><!-- /.testimonial-card-two__top -->
                            <p class="testimonial-card-two__quote">
                                We need to make the new version clean and sexy can you lower the price for the website? make it high quality and please use Laravel can you make the font a bit bigger and change it to times.
                            </p><!-- /.testimonial-card-two__quote -->
                        </div><!-- /.testimonial-card-two -->
                    </div><!-- /.owl-slide-item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="testimonial-card-two">
                            <div class="testimonial-card-two__top">
                                <div class="testimonial-card-two__info">
                                    <div class="testimonial-card-two__image">
                                        <img src="{{ asset("/assets/images/testimonials/testimonial-3-4.png") }}" alt="Jane Cooper">
                                    </div><!-- /.testimonial-card-two__image -->
                                    <div class="testimonial-card-two__identity">
                                        <div class="transwide-ratings">
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                        </div><!-- /.transwide-ratings -->
                                        <h5 class="testimonial-card-two__name">Jane Cooper</h5>
                                        <p class="testimonial-card-two__designation">Customer</p>
                                    </div><!-- /.testimonial-card-two__identity -->
                                </div><!-- /.testimonial-card-two__info -->
                                <span class="testimonial-card-two__icon"><i class="icon-quote-2"></i></span>
                            </div><!-- /.testimonial-card-two__top -->
                            <p class="testimonial-card-two__quote">
                                All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200.
                            </p><!-- /.testimonial-card-two__quote -->
                        </div><!-- /.testimonial-card-two -->
                    </div><!-- /.owl-slide-item -->
                </div><!-- /.testimonials-three__carousel -->
            </div><!-- /.testimonials-three__container container -->
        </section><!-- /.testimonials-three section-space -->
        <section class="why-choose-two why-choose-two--home3 section-space">
            <div class="why-choose-two__bg" style="background-image: url(assets/images/shapes/why-choose-bg-shape-2-1.png);"></div><!-- /.why-choose-two__bg -->
            <div class="container">
                <div class="why-choose-two__inner">
                    <div class="sec-title @@extraClassName wow fadeInUp" data-wow-duration="1500ms">
                        <div class="sec-title__top">
                            <h6 class="sec-title__tagline">Why Choose Us</h6><!-- /.sec-title__tagline -->
                            <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-3.png") }}" alt="Why Choose Us" class="sec-title__shape">
                        </div><!-- /.sec-title__top -->
                        <h3 class="sec-title__title">Why You Should Choose <br> Our EliteWave 360 Agency</h3><!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->
                    <div class="row">
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                            <div class="why-choose-two__card">
                                <div class="why-choose-two__card__icon-box">
                                    <span class="why-choose-two__card__icon"><i class="icon-box"></i></span>
                                </div><!-- /.why-choose-two__card__icon-box -->
                                <h3 class="why-choose-two__card__title">Packaging and <br> Distribution</h3><!-- /.why-choose-two__card__title -->
                                <p class="why-choose-two__card__text">
                                    There are many variations of passages about of Lorem Ipsum.
                                </p><!-- /.why-choose-two__card__text -->
                            </div><!-- /.why-choose-two__card -->
                        </div><!-- /.col-lg-4 col-md-6 -->
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                            <div class="why-choose-two__card">
                                <div class="why-choose-two__card__icon-box">
                                    <span class="why-choose-two__card__icon"><i class="icon-on-time"></i></span>
                                </div><!-- /.why-choose-two__card__icon-box -->
                                <h3 class="why-choose-two__card__title">Delivery On <br> Time</h3><!-- /.why-choose-two__card__title -->
                                <p class="why-choose-two__card__text">
                                    It is a long established fact that a reader will be distracted by.
                                </p><!-- /.why-choose-two__card__text -->
                            </div><!-- /.why-choose-two__card -->
                        </div><!-- /.col-lg-4 col-md-6 -->
                        <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                            <div class="why-choose-two__card">
                                <div class="why-choose-two__card__icon-box">
                                    <span class="why-choose-two__card__icon"><i class="icon-7"></i></span>
                                </div><!-- /.why-choose-two__card__icon-box -->
                                <h3 class="why-choose-two__card__title">24/7 Important <br> Service</h3><!-- /.why-choose-two__card__title -->
                                <p class="why-choose-two__card__text">
                                    We don't need a contract, do we doing some work for us pro.
                                </p><!-- /.why-choose-two__card__text -->
                            </div><!-- /.why-choose-two__card -->
                        </div><!-- /.col-lg-4 col-md-6 -->
                    </div><!-- /.row -->
                </div><!-- /.why-choose-two__inner -->
            </div><!-- /.container -->
            <div class="why-choose-two__image">
                <div class="why-choose-two__image__inner">
                    <img src="{{ asset("/assets/images/resources/why-choose-2-1.jpg") }}" alt="why choose">
                </div><!-- /.why-choose-two__image__inner -->
                <img src="{{ asset("/assets/images/shapes/why-choose-shape-2-1.png") }}" alt="shape" class="why-choose-two__image__shape-1">
                <img src="{{ asset("/assets/images/shapes/why-choose-shape-2-2.png") }}" alt="shape" class="why-choose-two__image__shape-2">
                <img src="{{ asset("/assets/images/shapes/why-choose-shape-2-3.png") }}" alt="shape" class="why-choose-two__image__shape-3">
            </div><!-- /.why-choose-two__image -->
        </section><!-- /.why-choose-two section-space -->
        <section class="quote-request-two quote-request-two--home3 section-space">
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Get Product Quote</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-3.png") }}" alt="Get Product Quote" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">Request A Quote</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="quote-request-two__grid">
                    <div class="quote-request-two__content">
                        <div class="quote-request-two__form wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                            <form action="assets/inc/sendemail.php" class="contact-form-validated form-one">
                                <div class="quote-request-two__form__group">
                                    <h3 class="quote-request-two__form__title">
                                        <img src="{{ asset("/assets/images/shapes/quote-request-form-shape-3-1.png") }}" alt="shape">
                                        Where are you shipping from?
                                    </h3>
                                    <div class="form-one__group">
                                        <div class="form-one__control">
                                            <label>Origin Country</label>
                                            <select class="selectpicker" aria-label="Select Country">
                                                <option selected>Select Country</option>
                                                <option value="1">Bangladesh</option>
                                                <option value="2">Canada</option>
                                                <option value="3">England</option>
                                                <option value="4">Australia</option>
                                            </select>
                                        </div><!-- /.form-one__control -->
                                        <div class="form-one__control">
                                            <label>City</label>
                                            <select class="selectpicker" aria-label="Select City">
                                                <option selected>Select City</option>
                                                <option value="1">Dhaka</option>
                                                <option value="2">London</option>
                                                <option value="3">Canberra</option>
                                                <option value="4">Santiago</option>
                                            </select>
                                        </div><!-- /.form-one__control -->
                                    </div><!-- /.form-one__group -->
                                </div><!-- /.quote-request-two__form__group -->
                                <div class="quote-request-two__form__group">
                                    <h3 class="quote-request-two__form__title">
                                        <img src="{{ asset("/assets/images/shapes/quote-request-form-shape-3-2.png") }}" alt="shape">
                                        Where are you shipping to?
                                    </h3>
                                    <div class="form-one__group">
                                        <div class="form-one__control">
                                            <label>Origin Country</label>
                                            <select class="selectpicker" aria-label="Select Country">
                                                <option selected>Select Country</option>
                                                <option value="1">Bangladesh</option>
                                                <option value="2">Canada</option>
                                                <option value="3">England</option>
                                                <option value="4">Australia</option>
                                            </select>
                                        </div><!-- /.form-one__control -->
                                        <div class="form-one__control">
                                            <label>City</label>
                                            <select class="selectpicker" aria-label="Select City">
                                                <option selected>Select City</option>
                                                <option value="1">Dhaka</option>
                                                <option value="2">London</option>
                                                <option value="3">Canberra</option>
                                                <option value="4">Santiago</option>
                                            </select>
                                        </div><!-- /.form-one__control -->
                                        <div class="form-one__control form-one__control--full">
                                            <div class="distance-slider-top">
                                                <span>Distance ( Miles ):</span>
                                                <span id="distance-slider-value">8000</span>
                                            </div><!-- /.distance-slider-top -->
                                            <div class="distance-slider" id="distance-slider" data-min="0" data-max="10000" data-step="1" data-default="8000">
                                                <div class="distance-slider-bar"></div>
                                                <div class="distance-slider-handle"></div>
                                            </div><!-- /.distance-slider -->
                                        </div><!-- /.form-one__control -->
                                        <div class="form-one__control form-one__control--full">
                                            <button type="submit" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Get A Quote Now</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Get A Quote Now</span>
                                            </button><!-- /.transwide-btn -->
                                        </div><!-- /.form-one__control -->
                                    </div><!-- /.form-one__group -->
                                </div><!-- /.quote-request-two__form__group -->
                            </form><!-- /.form-one -->
                            <div class="result"></div><!-- /.result -->
                        </div><!-- /.quote-request-two__form -->
                    </div><!-- /.quote-request-two__content -->
                    <div class="quote-request-two__image wow fadeInUp" style="background-image: url(assets/images/resources/quote-request-3-1.jpg);" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="quote-request-two__image__content">
                            <h3 class="quote-request-two__image__title">Determined to Strengthen Company Performance</h3>
                            <a href="{{ url("contact") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                            </a>
                        </div><!-- /.quote-request-two__image__content -->
                    </div><!-- /.quote-request-two__image -->
                </div><!-- /.quote-request-two__grid -->
            </div><!-- /.container -->
        </section>
        <div class="blog-three section-space-bottom" id="blog">
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Article</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-3.png") }}" alt="Article" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">Latest News & Articles From <br> The Blog Posts</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="row gutter-y-30">
                    <div class="col-xl-5 col-lg-6">
                        <div class="blog-three__wrapper">
                            <div class="blog-three__card wow fadeInUp" data-wow-duration="1500ms">
                                <img src="{{ asset("/assets/images/blog/blog-3-1.jpg") }}" alt="blog" class="blog-three__card__image">
                                <div class="blog-three__card__content">
                                    <ul class="blog-three__card__meta list-unstyled">
                                        <li>
                                            <span class="blog-three__card__meta__icon"><i class="icon-bubble-chat"></i></span>
                                            <a href="{{ url("blog-details-right") }}">2 Comment</a>
                                        </li>
                                        <li>
                                            <span class="blog-three__card__meta__icon"><i class="icon-clock"></i></span>
                                            26 Mar, 2024
                                        </li>
                                    </ul><!-- /.blog-three__card__meta -->
                                    <h3 class="blog-three__card__title">
                                        <a href="{{ url("blog-details-right") }}">Circle Back, If You Want To Motivate</a>
                                    </h3><!-- /.blog-three__card__title -->
                                </div><!-- /.blog-three__card__content -->
                            </div><!-- /.blog-three__card -->
                            <div class="blog-three__card wow fadeInUp" data-wow-duration="1500ms">
                                <img src="{{ asset("/assets/images/blog/blog-3-2.jpg") }}" alt="blog" class="blog-three__card__image">
                                <div class="blog-three__card__content">
                                    <ul class="blog-three__card__meta list-unstyled">
                                        <li>
                                            <span class="blog-three__card__meta__icon"><i class="icon-bubble-chat"></i></span>
                                            <a href="{{ url("blog-details-right") }}">2 Comment</a>
                                        </li>
                                        <li>
                                            <span class="blog-three__card__meta__icon"><i class="icon-clock"></i></span>
                                            26 Mar, 2024
                                        </li>
                                    </ul><!-- /.blog-three__card__meta -->
                                    <h3 class="blog-three__card__title">
                                        <a href="{{ url("blog-details-right") }}">Nail jelly to the hothouse wall pixel</a>
                                    </h3><!-- /.blog-three__card__title -->
                                </div><!-- /.blog-three__card__content -->
                            </div><!-- /.blog-three__card -->
                            <div class="blog-three__card wow fadeInUp" data-wow-duration="1500ms">
                                <img src="{{ asset("/assets/images/blog/blog-3-3.jpg") }}" alt="blog" class="blog-three__card__image">
                                <div class="blog-three__card__content">
                                    <ul class="blog-three__card__meta list-unstyled">
                                        <li>
                                            <span class="blog-three__card__meta__icon"><i class="icon-bubble-chat"></i></span>
                                            <a href="{{ url("blog-details-right") }}">2 Comment</a>
                                        </li>
                                        <li>
                                            <span class="blog-three__card__meta__icon"><i class="icon-clock"></i></span>
                                            26 Mar, 2024
                                        </li>
                                    </ul><!-- /.blog-three__card__meta -->
                                    <h3 class="blog-three__card__title">
                                        <a href="{{ url("blog-details-right") }}">My Capacity Is Full We're Building</a>
                                    </h3><!-- /.blog-three__card__title -->
                                </div><!-- /.blog-three__card__content -->
                            </div><!-- /.blog-three__card -->
                        </div><!-- /.blog-three__wrapper -->
                    </div><!-- /.col-xl-5 col-lg-6 -->
                    <div class="col-xl-7 col-lg-6">
                        <div class="blog-card-three wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                            <div class="blog-card-three__image">
                                <img src="{{ asset("/assets/images/blog/blog-3-4.jpg") }}" alt="10 Simple Practices that Will Help You Get 1%">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-three__image__link"><span class="sr-only">10 Simple Practices that Will Help You Get 1%</span></a>
                                <div class="blog-card-three__date">
                                    <span class="blog-card-three__date__day">26</span>
                                    <span class="blog-card-three__date__month">August</span>
                                </div><!-- /.blog-card-three__date -->
                            </div><!-- /.blog-card-three__image -->
                            <div class="blog-card-three__content">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-three__comment">
                                    <span class="blog-card-three__comment__icon"><i class="icon-bubble-chat"></i></span>
                                    2 Comment
                                </a>
                                <h3 class="blog-card-three__title"><a href="{{ url("blog-details-right") }}">10 Simple Practices that Will Help You Get 1%</a></h3><!-- /.blog-card-three__title -->
                                <div class="blog-card-three__admin">
                                    <img src="{{ asset("/assets/images/blog/blog-admin-3-1.png") }}" alt="Jerome Bell" class="blog-card-three__admin__image">
                                    <div class="blog-card-three__admin__content">
                                        <h3 class="blog-card-three__admin__name"><a href="{{ url("blog-details-right") }}">Jerome Bell</a></h3>
                                        <p class="blog-card-three__admin__designation">Admin</p>
                                    </div><!-- /.blog-card-three__admin__content -->
                                </div><!-- /.blog-card-three__admin -->
                            </div><!-- /.blog-card-three__content -->
                        </div><!-- /.blog-card-three -->
                    </div><!-- /.col-xl-7 col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </div><!-- /.blog-three section-space-bottom -->

    <x-footerThree />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
