@extends('layouts.layout2onepage')
@section('title', 'Home Two Onepage || Elite Wave 360 || Professional Transportation & Logistics')
@php
    $css = '<link rel="stylesheet" href="' . asset('assets/css/color.css') . '"/>';
            
@endphp

@section('content')

        <div class="topbar topbar--two">
            <div class="container">
                <div class="topbar__inner">
                    <ul class="topbar__info list-unstyled">
                        <li>
                            <span class="topbar__info__icon">
                                <i class="icon-location"></i>
                            </span>
                            <a href="https://www.google.com/maps">30 Commercial Road Fratton, Australia 1</a>
                        </li>
                        <li>
                            <span class="topbar__info__icon">
                                <i class="icon-email"></i>
                            </span>
                            <a href="{{ url("mailto:needhelp@company.com") }}">needhelp@company.com</a>
                        </li>
                    </ul><!-- /.topbar__info list-unstyled -->
                    <ul class="topbar__date list-unstyled">
                        <li>
                            <span class="topbar__date__icon">
                                <i class="icon-clock"></i>
                            </span>
                            <span>Mon to Sat: 8.00 am - 7.00 pm</span>
                        </li>
                    </ul><!-- /.topbar__date list-unstyled -->
                </div><!-- /.topbar__inner -->
            </div><!-- /.container -->
        </div><!-- /.topbar -->
        <section class="main-slider-two" id="home">
            <div class="main-slider-two__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
                "items": 1,
                "margin": 0,
                "animateIn": "fadeIn",
                "animateOut": "fadeOut",
                "loop": true,
                "smartSpeed": 700,
                "nav": true,
                "dots": false,
                "autoplay": true,
                "navText": ["<i class=\"fas fa-chevron-left\"></i>","<i class=\"fas fa-chevron-right\"></i>"]
            }'>
                <div class="main-slider-two__item">
                    <div class="main-slider-two__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-2-1.jpg);"></div><!-- /.main-slider-two__bg -->
                    <div class="main-slider-two__overlay"></div><!-- /.main-slider-two__overlay -->
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xl-8 col-lg-11">
                                <div class="main-slider-two__content">
                                    <div class="main-slider-two__top">
                                        <h6 class="main-slider-two__tagline">Transport & Logistic Company</h6>
                                    </div><!-- /.tagline -->
                                    <h2 class="main-slider-two__title">
                                        <span class="main-slider-two__title__inner">
                                            Scalable Logistics <br> <span class="main-slider-two__title__highlight">& Shipping for</span> <br> Businesses
                                        </span>
                                    </h2><!-- /.title -->
                                    <div class="main-slider-two__button">
                                        <div class="main-slider-two__button__inner">
                                            <a href="{{ url("about") }}" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                                            </a><!-- /.transwide-btn -->
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                    <div class="main-slider-two__content__shape"></div><!-- /.content-shape -->
                                </div><!-- /.main-slider-two__content -->
                            </div><!-- /.col-xl-8 col-lg-11 -->
                        </div><!-- /.row gutter-y-60 -->
                        <div class="satisfied-customers">
                            <div class="satisfied-customers__inner">
                                <div class="satisfied-customers__image">
                                    <img src="{{ asset("/assets/images/resources/customer-1-1.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-2.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-3.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-4.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-5.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-6.png") }}" alt="customer">
                                </div><!-- /.satisfied-customers__image -->
                                <h3 class="satisfied-customers__count count-box">
                                    <span class="count-text" data-stop="5" data-speed="1500">0</span>
                                    <span>K+</span>
                                </h3><!-- /.satisfied-customers__count -->
                            </div><!-- /.satisfied-customers__inner -->
                            <h3 class="satisfied-customers__title">Satisfied Customers</h3><!-- /.satisfied-customers__title -->
                        </div><!-- /.satisfied-customers -->
                    </div><!-- /.container -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-2-1.png") }}" alt="shape" class="main-slider-two__shape-1">
                    <div class="main-slider-two__shape-2"></div>
                </div><!-- /.main-slider-two__item -->
                <div class="main-slider-two__item">
                    <div class="main-slider-two__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-2-2.jpg);"></div><!-- /.main-slider-two__bg -->
                    <div class="main-slider-two__overlay"></div><!-- /.main-slider-two__overlay -->
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xl-8 col-lg-11">
                                <div class="main-slider-two__content">
                                    <div class="main-slider-two__top">
                                        <h6 class="main-slider-two__tagline">Transport & Logistic Company</h6>
                                    </div><!-- /.tagline -->
                                    <h2 class="main-slider-two__title">
                                        <span class="main-slider-two__title__inner">
                                            Scalable Logistics <br> <span class="main-slider-two__title__highlight">& Shipping for</span> <br> Businesses
                                        </span>
                                    </h2><!-- /.title -->
                                    <div class="main-slider-two__button">
                                        <div class="main-slider-two__button__inner">
                                            <a href="{{ url("about") }}" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                                            </a><!-- /.transwide-btn -->
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                    <div class="main-slider-two__content__shape"></div><!-- /.content-shape -->
                                </div><!-- /.main-slider-two__content -->
                            </div><!-- /.col-xl-8 col-lg-11 -->
                        </div><!-- /.row gutter-y-60 -->
                        <div class="satisfied-customers">
                            <div class="satisfied-customers__inner">
                                <div class="satisfied-customers__image">
                                    <img src="{{ asset("/assets/images/resources/customer-1-1.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-2.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-3.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-4.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-5.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-6.png") }}" alt="customer">
                                </div><!-- /.satisfied-customers__image -->
                                <h3 class="satisfied-customers__count count-box">
                                    <span class="count-text" data-stop="5" data-speed="1500">0</span>
                                    <span>K+</span>
                                </h3><!-- /.satisfied-customers__count -->
                            </div><!-- /.satisfied-customers__inner -->
                            <h3 class="satisfied-customers__title">Satisfied Customers</h3><!-- /.satisfied-customers__title -->
                        </div><!-- /.satisfied-customers -->
                    </div><!-- /.container -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-2-1.png") }}" alt="shape" class="main-slider-two__shape-1">
                    <div class="main-slider-two__shape-2"></div>
                </div><!-- /.main-slider-two__item -->
                <div class="main-slider-two__item">
                    <div class="main-slider-two__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-2-3.jpg);"></div><!-- /.main-slider-two__bg -->
                    <div class="main-slider-two__overlay"></div><!-- /.main-slider-two__overlay -->
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xl-8 col-lg-11">
                                <div class="main-slider-two__content">
                                    <div class="main-slider-two__top">
                                        <h6 class="main-slider-two__tagline">Transport & Logistic Company</h6>
                                    </div><!-- /.tagline -->
                                    <h2 class="main-slider-two__title">
                                        <span class="main-slider-two__title__inner">
                                            Scalable Logistics <br> <span class="main-slider-two__title__highlight">& Shipping for</span> <br> Businesses
                                        </span>
                                    </h2><!-- /.title -->
                                    <div class="main-slider-two__button">
                                        <div class="main-slider-two__button__inner">
                                            <a href="{{ url("about") }}" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                                            </a><!-- /.transwide-btn -->
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                    <div class="main-slider-two__content__shape"></div><!-- /.content-shape -->
                                </div><!-- /.main-slider-two__content -->
                            </div><!-- /.col-xl-8 col-lg-11 -->
                        </div><!-- /.row gutter-y-60 -->
                        <div class="satisfied-customers">
                            <div class="satisfied-customers__inner">
                                <div class="satisfied-customers__image">
                                    <img src="{{ asset("/assets/images/resources/customer-1-1.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-2.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-3.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-4.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-5.png") }}" alt="customer">
                                    <img src="{{ asset("/assets/images/resources/customer-1-6.png") }}" alt="customer">
                                </div><!-- /.satisfied-customers__image -->
                                <h3 class="satisfied-customers__count count-box">
                                    <span class="count-text" data-stop="5" data-speed="1500">0</span>
                                    <span>K+</span>
                                </h3><!-- /.satisfied-customers__count -->
                            </div><!-- /.satisfied-customers__inner -->
                            <h3 class="satisfied-customers__title">Satisfied Customers</h3><!-- /.satisfied-customers__title -->
                        </div><!-- /.satisfied-customers -->
                    </div><!-- /.container -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-2-1.png") }}" alt="shape" class="main-slider-two__shape-1">
                    <div class="main-slider-two__shape-2"></div>
                </div><!-- /.main-slider-two__item -->
            </div><!-- /.main-slider-two__carousel -->
        </section><!-- /.main-slider-two -->
        <section class="about-two section-space" id="about">
            <div class="container">
                <div class="row gutter-y-50">
                    <div class="col-lg-6">
                        <div class="row gutter-y-30 align-items-center">
                            <div class="col-xl-6 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                <div class="about-two__image about-two__image--1">
                                    <img src="{{ asset("/assets/images/about/about-2-1.jpg") }}" alt="about">
                                </div><!-- /.about-two__image -->
                            </div><!-- /.col-xl-6 col-md-6 -->
                            <div class="col-xl-6 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                <div class="about-two__image about-two__image--2">
                                    <img src="{{ asset("/assets/images/about/about-2-2.jpg") }}" alt="about">
                                    <img src="{{ asset("/assets/images/shapes/about-shape-2-1.png") }}" alt="about" class="about-two__image__shape">
                                </div><!-- /.about-two__image -->
                            </div><!-- /.col-xl-6 col-md-6 -->
                            <div class="col-lg-12 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                <div class="about-two__image">
                                    <img src="{{ asset("/assets/images/about/about-2-3.jpg") }}" alt="about">
                                </div><!-- /.about-two__image -->
                            </div><!-- /.col-lg-12 -->
                        </div><!-- /.row gutter-y-30 -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="about-two__content">
                            <div class="sec-title @@extraClassName wow fadeInUp" data-wow-duration="1500ms">
                                <div class="sec-title__top">
                                    <h6 class="sec-title__tagline">About Us</h6><!-- /.sec-title__tagline -->
                                    <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-2.png") }}" alt="About Us" class="sec-title__shape">
                                </div><!-- /.sec-title__top -->
                                <h3 class="sec-title__title">Smart Logistics & Transport Solutions Company</h3><!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <p class="about-two__text wow fadeInUp" data-wow-duration="1500ms">
                                There are many variations of passages about of Lorem Ipsum avalable, but the majority have suffered alteration free in some form, by injected humour or free randomised words which don't look even slightly.
                            </p><!-- /.about-two__text -->
                            <div class="about-two__info">
                                <div class="about-two__info__item wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="about-two__info__icon-box">
                                        <span class="about-two__info__icon"><i class="icon-delivery-truck"></i></span>
                                    </div><!-- /.about-two__info__icon-box -->
                                    <div class="about-two__info__content">
                                        <h3 class="about-two__info__title">Transport <br> Worldwide</h3>
                                    </div><!-- /.about-two__info__content -->
                                </div><!-- /.about-two__info__item -->
                                <div class="about-two__info__item wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="about-two__info__icon-box">
                                        <span class="about-two__info__icon"><i class="icon-7"></i></span>
                                    </div><!-- /.about-two__info__icon-box -->
                                    <div class="about-two__info__content">
                                        <h3 class="about-two__info__title">24/7 Important <br> Service </h3>
                                    </div><!-- /.about-two__info__content -->
                                </div><!-- /.about-two__info__item -->
                            </div><!-- /.about-two__info -->
                            <ul class="about-two__list list-unstyled wow fadeInUp" data-wow-duration="1500ms">
                                <li>
                                    <span class="about-two__list__icon">
                                        <i class="icon-check"></i>
                                    </span>
                                    There are many variations of passages about.
                                </li>
                                <li>
                                    <span class="about-two__list__icon">
                                        <i class="icon-check"></i>
                                    </span>
                                    That is a good problem to have target rich environment.
                                </li>
                                <li>
                                    <span class="about-two__list__icon">
                                        <i class="icon-check"></i>
                                    </span>
                                    Commitment to the cause both the angel on.
                                </li>
                                <li>
                                    <span class="about-two__list__icon">
                                        <i class="icon-check"></i>
                                    </span>
                                    Expert many variations teacher.
                                </li>
                            </ul><!-- /.about-two__list list-unstyled -->
                            <div class="about-two__button wow fadeInUp" data-wow-duration="1500ms">
                                <a href="{{ url("contact") }}" class="transwide-btn transwide-btn--black">
                                    <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                                </a><!-- /.transwide-btn -->
                            </div><!-- /.about-two__button -->
                        </div><!-- /.about-two__content -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row gutter-y-50 -->
            </div><!-- /.container -->
        </section><!-- /.about-two section-space -->
        <section class="services-two section-space" id="services">
            <div class="services-two__bg">
                <div class="services-two__bg__inner" style="background-image: url(assets/images/shapes/services-shape-2-1.png);"></div>
            </div><!-- /.services-two__bg -->
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Our Services</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-2.png") }}" alt="Our Services" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">We’re Providing Best <br> Service To Clients</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="services-two__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav transwide-owl__carousel--with-shadow owl-carousel owl-theme" data-owl-options='{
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
                            "dots": false,
                            "margin": 30
                        }
                    }
                }'>
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="service-card-two">
                            <div class="service-card-two__image">
                                <div class="service-card-two__image__inner">
                                    <img src="{{ asset("/assets/images/services/service-1-1.jpg") }}" alt="Real Time <br> Tracking System">
                                    <a href="{{ url("service-d-real-time-tracking") }}" class="service-card-two__image__overlay"></a>
                                    <a href="{{ url("service-d-real-time-tracking") }}" class="service-card-two__btn">
                                        <span class="service-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                    </a><!-- /.service-card-two__btn -->
                                </div><!-- /.service-card-two__image__inner -->
                                <div class="service-card-two__image__shape"></div><!-- /.service-card-two__image__shape -->
                            </div><!-- /.service-card-two__image -->
                            <div class="service-card-two__content">
                                <div class="service-card-two__content__inner">
                                    <h3 class="service-card-two__title">
                                        <a href="{{ url("service-d-real-time-tracking") }}">Real Time <br> Tracking System</a>
                                    </h3><!-- /.service-card-two__title -->
                                    <p class="service-card-two__text">Mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account.</p><!-- /.service-card-two__text -->
                                </div><!-- /.service-card-two__content__inner -->
                                <div class="service-card-two__bottom">
                                    <div class="service-card-two__icon-box">
                                        <span class="service-card-two__icon"><i class="icon-order-tracking"></i></span>
                                    </div><!-- /.service-card-two__icon-box -->
                                    <div class="service-card-two__shape-box">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape.png") }}" alt="shape" class="service-card-two__shape-1">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape-2-1.png") }}" alt="shape" class="service-card-two__shape-2">
                                    </div><!-- /.service-card-two__shape-box -->
                                </div><!-- /.service-card-two__bottom -->
                            </div><!-- /.service-card-two__content -->
                        </div><!-- /.service-card-two -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-card-two">
                            <div class="service-card-two__image">
                                <div class="service-card-two__image__inner">
                                    <img src="{{ asset("/assets/images/services/service-1-2.jpg") }}" alt="Safety & Reliable <br> Service">
                                    <a href="{{ url("service-d-safety-reliable") }}" class="service-card-two__image__overlay"></a>
                                    <a href="{{ url("service-d-safety-reliable") }}" class="service-card-two__btn">
                                        <span class="service-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                    </a><!-- /.service-card-two__btn -->
                                </div><!-- /.service-card-two__image__inner -->
                                <div class="service-card-two__image__shape"></div><!-- /.service-card-two__image__shape -->
                            </div><!-- /.service-card-two__image -->
                            <div class="service-card-two__content">
                                <div class="service-card-two__content__inner">
                                    <h3 class="service-card-two__title">
                                        <a href="{{ url("service-d-safety-reliable") }}">Safety & Reliable <br> Service</a>
                                    </h3><!-- /.service-card-two__title -->
                                    <p class="service-card-two__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p><!-- /.service-card-two__text -->
                                </div><!-- /.service-card-two__content__inner -->
                                <div class="service-card-two__bottom">
                                    <div class="service-card-two__icon-box">
                                        <span class="service-card-two__icon"><i class="icon-package-2"></i></span>
                                    </div><!-- /.service-card-two__icon-box -->
                                    <div class="service-card-two__shape-box">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape.png") }}" alt="shape" class="service-card-two__shape-1">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape-2-2.png") }}" alt="shape" class="service-card-two__shape-2">
                                    </div><!-- /.service-card-two__shape-box -->
                                </div><!-- /.service-card-two__bottom -->
                            </div><!-- /.service-card-two__content -->
                        </div><!-- /.service-card-two -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-card-two">
                            <div class="service-card-two__image">
                                <div class="service-card-two__image__inner">
                                    <img src="{{ asset("/assets/images/services/service-1-3.jpg") }}" alt="On-Time <br> Delivery Service">
                                    <a href="{{ url("service-d-on-time-delivery") }}" class="service-card-two__image__overlay"></a>
                                    <a href="{{ url("service-d-on-time-delivery") }}" class="service-card-two__btn">
                                        <span class="service-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                    </a><!-- /.service-card-two__btn -->
                                </div><!-- /.service-card-two__image__inner -->
                                <div class="service-card-two__image__shape"></div><!-- /.service-card-two__image__shape -->
                            </div><!-- /.service-card-two__image -->
                            <div class="service-card-two__content">
                                <div class="service-card-two__content__inner">
                                    <h3 class="service-card-two__title">
                                        <a href="{{ url("service-d-on-time-delivery") }}">On-Time <br> Delivery Service</a>
                                    </h3><!-- /.service-card-two__title -->
                                    <p class="service-card-two__text">Expound the actual teachings of the great explorer of the truth, the master-builder of human happiness.</p><!-- /.service-card-two__text -->
                                </div><!-- /.service-card-two__content__inner -->
                                <div class="service-card-two__bottom">
                                    <div class="service-card-two__icon-box">
                                        <span class="service-card-two__icon"><i class="icon-picup"></i></span>
                                    </div><!-- /.service-card-two__icon-box -->
                                    <div class="service-card-two__shape-box">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape.png") }}" alt="shape" class="service-card-two__shape-1">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape-2-3.png") }}" alt="shape" class="service-card-two__shape-2">
                                    </div><!-- /.service-card-two__shape-box -->
                                </div><!-- /.service-card-two__bottom -->
                            </div><!-- /.service-card-two__content -->
                        </div><!-- /.service-card-two -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="service-card-two">
                            <div class="service-card-two__image">
                                <div class="service-card-two__image__inner">
                                    <img src="{{ asset("/assets/images/services/service-1-4.jpg") }}" alt="Worldwide <br> Transport">
                                    <a href="{{ url("service-d-worldwide-transport") }}" class="service-card-two__image__overlay"></a>
                                    <a href="{{ url("service-d-worldwide-transport") }}" class="service-card-two__btn">
                                        <span class="service-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                    </a><!-- /.service-card-two__btn -->
                                </div><!-- /.service-card-two__image__inner -->
                                <div class="service-card-two__image__shape"></div><!-- /.service-card-two__image__shape -->
                            </div><!-- /.service-card-two__image -->
                            <div class="service-card-two__content">
                                <div class="service-card-two__content__inner">
                                    <h3 class="service-card-two__title">
                                        <a href="{{ url("service-d-worldwide-transport") }}">Worldwide <br> Transport</a>
                                    </h3><!-- /.service-card-two__title -->
                                    <p class="service-card-two__text">It is pleasure, but because those who do not know how to pursue pleasure rationally encounter consequences.</p><!-- /.service-card-two__text -->
                                </div><!-- /.service-card-two__content__inner -->
                                <div class="service-card-two__bottom">
                                    <div class="service-card-two__icon-box">
                                        <span class="service-card-two__icon"><i class="icon-worldwide"></i></span>
                                    </div><!-- /.service-card-two__icon-box -->
                                    <div class="service-card-two__shape-box">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape.png") }}" alt="shape" class="service-card-two__shape-1">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape-2-4.png") }}" alt="shape" class="service-card-two__shape-2">
                                    </div><!-- /.service-card-two__shape-box -->
                                </div><!-- /.service-card-two__bottom -->
                            </div><!-- /.service-card-two__content -->
                        </div><!-- /.service-card-two -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-card-two">
                            <div class="service-card-two__image">
                                <div class="service-card-two__image__inner">
                                    <img src="{{ asset("/assets/images/services/service-1-5.jpg") }}" alt="One Step <br> Solutions">
                                    <a href="{{ url("service-d-one-step-solutions") }}" class="service-card-two__image__overlay"></a>
                                    <a href="{{ url("service-d-one-step-solutions") }}" class="service-card-two__btn">
                                        <span class="service-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                    </a><!-- /.service-card-two__btn -->
                                </div><!-- /.service-card-two__image__inner -->
                                <div class="service-card-two__image__shape"></div><!-- /.service-card-two__image__shape -->
                            </div><!-- /.service-card-two__image -->
                            <div class="service-card-two__content">
                                <div class="service-card-two__content__inner">
                                    <h3 class="service-card-two__title">
                                        <a href="{{ url("service-d-one-step-solutions") }}">One Step <br> Solutions</a>
                                    </h3><!-- /.service-card-two__title -->
                                    <p class="service-card-two__text">Continually myocardinate holistic mindshare with client-based web services assertively e-enable catalysts.</p><!-- /.service-card-two__text -->
                                </div><!-- /.service-card-two__content__inner -->
                                <div class="service-card-two__bottom">
                                    <div class="service-card-two__icon-box">
                                        <span class="service-card-two__icon"><i class="icon-solution"></i></span>
                                    </div><!-- /.service-card-two__icon-box -->
                                    <div class="service-card-two__shape-box">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape.png") }}" alt="shape" class="service-card-two__shape-1">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape-2-5.png") }}" alt="shape" class="service-card-two__shape-2">
                                    </div><!-- /.service-card-two__shape-box -->
                                </div><!-- /.service-card-two__bottom -->
                            </div><!-- /.service-card-two__content -->
                        </div><!-- /.service-card-two -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-card-two">
                            <div class="service-card-two__image">
                                <div class="service-card-two__image__inner">
                                    <img src="{{ asset("/assets/images/services/service-1-6.jpg") }}" alt="24/7 Important <br> Service">
                                    <a href="{{ url("service-d-24-7-important") }}" class="service-card-two__image__overlay"></a>
                                    <a href="{{ url("service-d-24-7-important") }}" class="service-card-two__btn">
                                        <span class="service-card-two__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                    </a><!-- /.service-card-two__btn -->
                                </div><!-- /.service-card-two__image__inner -->
                                <div class="service-card-two__image__shape"></div><!-- /.service-card-two__image__shape -->
                            </div><!-- /.service-card-two__image -->
                            <div class="service-card-two__content">
                                <div class="service-card-two__content__inner">
                                    <h3 class="service-card-two__title">
                                        <a href="{{ url("service-d-24-7-important") }}">24/7 Important <br> Service</a>
                                    </h3><!-- /.service-card-two__title -->
                                    <p class="service-card-two__text">Phosfluorescently maintain wireless scenarios after intermandated applications conveniently predominate.</p><!-- /.service-card-two__text -->
                                </div><!-- /.service-card-two__content__inner -->
                                <div class="service-card-two__bottom">
                                    <div class="service-card-two__icon-box">
                                        <span class="service-card-two__icon"><i class="icon-7"></i></span>
                                    </div><!-- /.service-card-two__icon-box -->
                                    <div class="service-card-two__shape-box">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape.png") }}" alt="shape" class="service-card-two__shape-1">
                                        <img src="{{ asset("/assets/images/shapes/service-card-shape-2-6.png") }}" alt="shape" class="service-card-two__shape-2">
                                    </div><!-- /.service-card-two__shape-box -->
                                </div><!-- /.service-card-two__bottom -->
                            </div><!-- /.service-card-two__content -->
                        </div><!-- /.service-card-two -->
                    </div><!-- /.item -->
                </div><!-- /.services-two__carousel -->
            </div><!-- /.container -->
        </section><!-- /.services-two section-space -->
        <section class="video-one">
            <div class="container">
                <div class="video-one__inner">
                    <div class="video-one__bg transwide-jarallax" data-jarallax data-speed="0.3s" style="background-image: url(assets/images/backgrounds/video-bg-1-1.jpg);"></div><!-- /.video-one__bg -->
                    <div class="video-one__overlay"></div><!-- /.video-one__overlay -->
                    <div class="video-one__shape"></div><!-- /.video-one__shape -->
                    <div class="video-one__content">
                        <a href="https://www.youtube.com/watch?v=h9MbznbxlLc" class="video-btn video-popup">
                            <i class="fas fa-play"></i>
                            <span class="video-btn__ripple"></span>
                        </a><!-- /.video-btn -->
                        <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                            <h3 class="sec-title__title">Let’s Watch Our Warehouse <br> Process by a Video</h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <div class="video-one__button wow fadeInUp" data-wow-duration="1500ms">
                            <a href="{{ url("contact") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Get In Touch</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Get In Touch</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.video-one__button -->
                        <div class="video-one__image">
                            <img src="{{ asset("/assets/images/resources/video-1-1.png") }}" alt="video">
                        </div><!-- /.video-one__image -->
                    </div><!-- /.video-one__content -->
                </div><!-- /.video-one__inner -->
            </div><!-- /.container -->
        </section><!-- /.video-one -->
        <section class="projects-two section-space-top" id="projects">
            <div class="projects-two__bg">
                <div class="projects-two__bg__main" style="background-image: url(assets/images/shapes/ptojects-bg-shape-2-1.png);"></div>
            </div><!-- /.projects-two__bg -->
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Latest Project</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-2.png") }}" alt="Latest Project" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">Our Recently Completed <br> Latest Projects</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="projects-two__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
                    "items": 1,
                    "margin": 10,
                    "stagePadding": 75,
                    "loop": true,
                    "smartSpeed": 700,
                    "nav": false,
                    "dots": false,
                    "navText": ["<i class=\"icon-left-arrow\"></i>","<i class=\"icon-right-arrow\"></i>"],
                    "autoplay": true,
                    "responsive": {
                        "0": {
                            "items": 1,
                            "nav": true,
                            "dots": false,
                            "margin": 10,
                            "stagePadding": 0
                        },
                        "576": {
                            "items": 1,
                            "margin": 30,
                            "stagePadding": 80
                        },
                        "768": {
                            "items": 1,
                            "margin": 30,
                            "stagePadding": 170
                        },
                        "992": {
                            "items": 2,
                            "margin": 30,
                            "stagePadding": 80
                        },
                        "1200": {
                            "items": 2,
                            "margin": 30,
                            "stagePadding": 200
                        },
                        "1400": {
                            "items": 2,
                            "margin": 30,
                            "stagePadding": 280
                        },
                        "1600": {
                            "items": 2,
                            "margin": 30,
                            "stagePadding": 380
                        },
                        "1800": {
                            "items": 2,
                            "margin": 30,
                            "stagePadding": 466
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
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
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
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="400ms">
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
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="500ms">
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
                </div><!-- /.projects-two__carousel -->
            </div><!-- /.container -->
        </section><!-- /.projects-two section-space-top -->
        <section class="testimonials-two section-space-top" id="testimonials">
            <div class="container">
                <div class="row gutter-y-40">
                    <div class="col-xl-5 col-lg-6 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="testimonials-two__image">
                            <img src="{{ asset("/assets/images/testimonials/testimonial-2-1.jpg") }}" alt="testimonial">
                        </div><!-- /.testimonials-two__image -->
                    </div><!-- /.col-xl-5 col-lg-6 -->
                    <div class="col-xl-7 col-lg-6">
                        <div class="testimonials-two__content">
                            <div class="sec-title  wow fadeInUp" data-wow-duration="1500ms">
                                <div class="sec-title__top">
                                    <h6 class="sec-title__tagline">Testimoniala</h6><!-- /.sec-title__tagline -->
                                    <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-2.png") }}" alt="Testimoniala" class="sec-title__shape">
                                </div><!-- /.sec-title__top -->
                                <h3 class="sec-title__title">See What People are <br> Talking About?</h3><!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <div class="testimonials-two__slider wow fadeInUp" data-wow-duration="1500ms">
                                <div class="testimonials-two__thumb" id='testimonials-two__thumb__custom-dots'>
                                    <div class="testimonials-two__thumb__item testimonials-two__thumb__item--1 owl-dot">
                                        <img src="{{ asset("/assets/images/testimonials/testimonial-thumb-2-1.png") }}" alt="Robert Smith">
                                    </div>
                                    <div class="testimonials-two__thumb__item testimonials-two__thumb__item--2 owl-dot">
                                        <img src="{{ asset("/assets/images/testimonials/testimonial-thumb-2-2.png") }}" alt="Mike Hardson">
                                    </div>
                                    <div class="testimonials-two__thumb__item testimonials-two__thumb__item--3 owl-dot">
                                        <img src="{{ asset("/assets/images/testimonials/testimonial-thumb-2-3.png") }}" alt="David Cooper">
                                    </div>
                                </div><!-- /.testimonials-two__thumb -->
                                <div class="testimonials-two__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav transwide-owl__carousel--custom-dots owl-carousel owl-theme" data-thumb-elm="#testimonials-two__thumb__custom-dots" data-owl-options='{
                            "items": 1,
                            "margin": 10,
                            "loop": false,
                            "smartSpeed": 700,
                            "nav": false,
                            "dots": false,
                            "autoplay": true,
                            "navText": ["<i class=\"icon-left-arrow\"></i>","<i class=\"icon-right-arrow\"></i>"]
                        }'>
                                    <div class="item">
                                        <div class="testimonials-two__item">
                                            <h3 class="testimonials-two__item__title">The majority have suffered alteration</h3><!-- /.testimonials-two__item__title -->
                                            <p class="testimonials-two__item__quote">
                                                There are many variations of passages about of Lorem Ipsum avalable, but the majority have suffered alteration free in some form, by injected humour or free randomised.
                                            </p><!-- /.testimonials-two__item__quote -->
                                            <div class="testimonials-two__item__info">
                                                <div class="testimonials-two__item__identity">
                                                    <h3 class="testimonials-two__item__name">Robert Smith</h3>
                                                    <p class="testimonials-two__item__designation">Customer</p>
                                                </div><!-- /.testimonials-two__item__identity -->
                                                <div class="testimonials-two__item__ratings">
                                                    <div class="transwide-ratings">
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                    </div><!-- /.transwide-ratings -->
                                                </div><!-- /.testimonials-two__item__ratings -->
                                            </div><!-- /.testimonials-two__item__info -->
                                        </div><!-- /.testimonials-two__item -->
                                    </div><!-- /.item -->
                                    <div class="item">
                                        <div class="testimonials-two__item">
                                            <h3 class="testimonials-two__item__title">The majority have suffered alteration</h3><!-- /.testimonials-two__item__title -->
                                            <p class="testimonials-two__item__quote">
                                                It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has.
                                            </p><!-- /.testimonials-two__item__quote -->
                                            <div class="testimonials-two__item__info">
                                                <div class="testimonials-two__item__identity">
                                                    <h3 class="testimonials-two__item__name">Mike Hardson</h3>
                                                    <p class="testimonials-two__item__designation">Customer</p>
                                                </div><!-- /.testimonials-two__item__identity -->
                                                <div class="testimonials-two__item__ratings">
                                                    <div class="transwide-ratings">
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                    </div><!-- /.transwide-ratings -->
                                                </div><!-- /.testimonials-two__item__ratings -->
                                            </div><!-- /.testimonials-two__item__info -->
                                        </div><!-- /.testimonials-two__item -->
                                    </div><!-- /.item -->
                                    <div class="item">
                                        <div class="testimonials-two__item">
                                            <h3 class="testimonials-two__item__title">The majority have suffered alteration</h3><!-- /.testimonials-two__item__title -->
                                            <p class="testimonials-two__item__quote">
                                                Thanks for taking the time to make the website, but i already made it in wix labrador. What is a hamburger menu the target audience is makes and famles aged zero and up.
                                            </p><!-- /.testimonials-two__item__quote -->
                                            <div class="testimonials-two__item__info">
                                                <div class="testimonials-two__item__identity">
                                                    <h3 class="testimonials-two__item__name">David Cooper</h3>
                                                    <p class="testimonials-two__item__designation">Customer</p>
                                                </div><!-- /.testimonials-two__item__identity -->
                                                <div class="testimonials-two__item__ratings">
                                                    <div class="transwide-ratings">
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                        <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                    </div><!-- /.transwide-ratings -->
                                                </div><!-- /.testimonials-two__item__ratings -->
                                            </div><!-- /.testimonials-two__item__info -->
                                        </div><!-- /.testimonials-two__item -->
                                    </div><!-- /.item -->
                                </div><!-- /.testimonials-two__carousel -->
                            </div><!-- /.testimonials-two__slider -->
                        </div><!-- /.testimonials-two__content -->
                    </div><!-- /.col-xl-7 col-lg-6 -->
                </div><!-- /.row gutter-y-40 -->
            </div><!-- /.container -->
            <img src="{{ asset("/assets/images/shapes/testimonials-shape-2-1.png") }}" alt="shape" class="testimonials-two__shape">
        </section><!-- /.testimonials-two section-space-top -->
        <section class="funfact-one section-space-top">
            <div class="container">
                <div class="row gutter-y-30">
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="funfact-one__card">
                            <div class="funfact-one__card__icon-box">
                                <span class="funfact-one__card__icon"><i class="icon-logistic-1"></i></span>
                            </div><!-- /.funfact-one__card__icon-box -->
                            <div class="funfact-one__card__content">
                                <h3 class="funfact-one__card__title">Branch <br> Over the world</h3>
                                <h4 class="funfact-one__card__count count-box">
                                    <span class="count-text" data-stop="430" data-speed="1500">0</span>
                                </h4>
                            </div><!-- /.funfact-one__card__content -->
                        </div><!-- /.funfact-one__card -->
                    </div><!-- /.col-lg-3 col-sm-6 -->
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="funfact-one__card">
                            <div class="funfact-one__card__icon-box">
                                <span class="funfact-one__card__icon"><i class="icon-multiple-people"></i></span>
                            </div><!-- /.funfact-one__card__icon-box -->
                            <div class="funfact-one__card__content">
                                <h3 class="funfact-one__card__title">Our <br> Team</h3>
                                <h4 class="funfact-one__card__count count-box">
                                    <span class="count-text" data-stop="600" data-speed="1500">0</span>
                                </h4>
                            </div><!-- /.funfact-one__card__content -->
                        </div><!-- /.funfact-one__card -->
                    </div><!-- /.col-lg-3 col-sm-6 -->
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="funfact-one__card">
                            <div class="funfact-one__card__icon-box">
                                <span class="funfact-one__card__icon"><i class="icon-portfolio"></i></span>
                            </div><!-- /.funfact-one__card__icon-box -->
                            <div class="funfact-one__card__content">
                                <h3 class="funfact-one__card__title">Year <br> Experiece</h3>
                                <h4 class="funfact-one__card__count count-box">
                                    <span class="count-text" data-stop="20" data-speed="1500">0</span>
                                    <span>+</span>
                                </h4>
                            </div><!-- /.funfact-one__card__content -->
                        </div><!-- /.funfact-one__card -->
                    </div><!-- /.col-lg-3 col-sm-6 -->
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="funfact-one__card">
                            <div class="funfact-one__card__icon-box">
                                <span class="funfact-one__card__icon"><i class="icon-box"></i></span>
                            </div><!-- /.funfact-one__card__icon-box -->
                            <div class="funfact-one__card__content">
                                <h3 class="funfact-one__card__title">Product <br> Transport</h3>
                                <h4 class="funfact-one__card__count count-box">
                                    <span class="count-text" data-stop="230" data-speed="1500">0</span>
                                    <span>K</span>
                                </h4>
                            </div><!-- /.funfact-one__card__content -->
                        </div><!-- /.funfact-one__card -->
                    </div><!-- /.col-lg-3 col-sm-6 -->
                </div><!-- /.row gutter-y-30 -->
            </div><!-- /.container -->
            <img src="{{ asset("/assets/images/shapes/funfact-shape-1-1.png") }}" alt="shape" class="funfact-one__shape-1">
            <img src="{{ asset("/assets/images/shapes/funfact-shape-1-2.png") }}" alt="shape" class="funfact-one__shape-2">
        </section><!-- /.funfact-one section-space-top -->
        <section class="team-one section-space" id="team">
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Our Team Member</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-2.png") }}" alt="Our Team Member" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">Meet Our Experienced <br> Team People</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="team-one__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                        "576": {
                            "items": 2,
                            "margin": 30
                        },
                        "992": {
                            "items": 3,
                            "margin": 30
                        },
                        "1200": {
                            "items": 4,
                            "dots": false,
                            "margin": 30
                        }
                    }
                }'>
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="team-card">
                            <div class="team-card__image">
                                <img src="{{ asset("/assets/images/team/team-1-1.jpg") }}" alt="Jacob Jones">
                            </div><!-- /.team-card__image -->
                            <div class="team-card__inner">
                                <div class="team-card__social">
                                    <span class="team-card__social__icon">
                                        <i class="fas fa-share-alt"></i>
                                    </span><!-- /.team-card__social__icon -->
                                    <div class="team-card__social__links">

                                        <a href="https://www.youtube.com">
                                            <i class="fab fa-youtube" aria-hidden="true"></i>
                                            <span class="sr-only">Youtube</span>
                                        </a>
                                        <a href="https://www.pinterest.com/">
                                            <i class="fab fa-pinterest-p" aria-hidden="true"></i>
                                            <span class="sr-only">Pinterest</span>
                                        </a>
                                        <a href="https://www.x.com">
                                            <i class="fab fa-twitter" aria-hidden="true"></i>
                                            <span class="sr-only">X</span>
                                        </a>
                                        <a href="https://www.facebook.com">
                                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                            <span class="sr-only">Facebook</span>
                                        </a>
                                    </div><!-- /.team-card__social__links -->
                                </div><!-- /.team-card__social -->
                                <div class="team-card__identity">
                                    <h3 class="team-card__name"><a href="{{ url("team-details") }}">Jacob Jones</a></h3><!-- /.team-name -->
                                    <p class="team-card__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card__identity -->
                            </div><!-- /.team-card__inner -->
                        </div><!-- /.team-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="team-card">
                            <div class="team-card__image">
                                <img src="{{ asset("/assets/images/team/team-1-2.jpg") }}" alt="christine eve">
                            </div><!-- /.team-card__image -->
                            <div class="team-card__inner">
                                <div class="team-card__social">
                                    <span class="team-card__social__icon">
                                        <i class="fas fa-share-alt"></i>
                                    </span><!-- /.team-card__social__icon -->
                                    <div class="team-card__social__links">

                                        <a href="https://www.youtube.com">
                                            <i class="fab fa-youtube" aria-hidden="true"></i>
                                            <span class="sr-only">Youtube</span>
                                        </a>
                                        <a href="https://www.pinterest.com/">
                                            <i class="fab fa-pinterest-p" aria-hidden="true"></i>
                                            <span class="sr-only">Pinterest</span>
                                        </a>
                                        <a href="https://www.x.com">
                                            <i class="fab fa-twitter" aria-hidden="true"></i>
                                            <span class="sr-only">X</span>
                                        </a>
                                        <a href="https://www.facebook.com">
                                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                            <span class="sr-only">Facebook</span>
                                        </a>
                                    </div><!-- /.team-card__social__links -->
                                </div><!-- /.team-card__social -->
                                <div class="team-card__identity">
                                    <h3 class="team-card__name"><a href="{{ url("team-details") }}">christine eve</a></h3><!-- /.team-name -->
                                    <p class="team-card__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card__identity -->
                            </div><!-- /.team-card__inner -->
                        </div><!-- /.team-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="team-card">
                            <div class="team-card__image">
                                <img src="{{ asset("/assets/images/team/team-1-3.jpg") }}" alt="Mike Hardson">
                            </div><!-- /.team-card__image -->
                            <div class="team-card__inner">
                                <div class="team-card__social">
                                    <span class="team-card__social__icon">
                                        <i class="fas fa-share-alt"></i>
                                    </span><!-- /.team-card__social__icon -->
                                    <div class="team-card__social__links">

                                        <a href="https://www.youtube.com">
                                            <i class="fab fa-youtube" aria-hidden="true"></i>
                                            <span class="sr-only">Youtube</span>
                                        </a>
                                        <a href="https://www.pinterest.com/">
                                            <i class="fab fa-pinterest-p" aria-hidden="true"></i>
                                            <span class="sr-only">Pinterest</span>
                                        </a>
                                        <a href="https://www.x.com">
                                            <i class="fab fa-twitter" aria-hidden="true"></i>
                                            <span class="sr-only">X</span>
                                        </a>
                                        <a href="https://www.facebook.com">
                                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                            <span class="sr-only">Facebook</span>
                                        </a>
                                    </div><!-- /.team-card__social__links -->
                                </div><!-- /.team-card__social -->
                                <div class="team-card__identity">
                                    <h3 class="team-card__name"><a href="{{ url("team-details") }}">Mike Hardson</a></h3><!-- /.team-name -->
                                    <p class="team-card__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card__identity -->
                            </div><!-- /.team-card__inner -->
                        </div><!-- /.team-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="team-card">
                            <div class="team-card__image">
                                <img src="{{ asset("/assets/images/team/team-1-4.jpg") }}" alt="sarah albert">
                            </div><!-- /.team-card__image -->
                            <div class="team-card__inner">
                                <div class="team-card__social">
                                    <span class="team-card__social__icon">
                                        <i class="fas fa-share-alt"></i>
                                    </span><!-- /.team-card__social__icon -->
                                    <div class="team-card__social__links">

                                        <a href="https://www.youtube.com">
                                            <i class="fab fa-youtube" aria-hidden="true"></i>
                                            <span class="sr-only">Youtube</span>
                                        </a>
                                        <a href="https://www.pinterest.com/">
                                            <i class="fab fa-pinterest-p" aria-hidden="true"></i>
                                            <span class="sr-only">Pinterest</span>
                                        </a>
                                        <a href="https://www.x.com">
                                            <i class="fab fa-twitter" aria-hidden="true"></i>
                                            <span class="sr-only">X</span>
                                        </a>
                                        <a href="https://www.facebook.com">
                                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                            <span class="sr-only">Facebook</span>
                                        </a>
                                    </div><!-- /.team-card__social__links -->
                                </div><!-- /.team-card__social -->
                                <div class="team-card__identity">
                                    <h3 class="team-card__name"><a href="{{ url("team-details") }}">sarah albert</a></h3><!-- /.team-name -->
                                    <p class="team-card__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card__identity -->
                            </div><!-- /.team-card__inner -->
                        </div><!-- /.team-card -->
                    </div><!-- /.item -->
                </div><!-- /.team-one__carousel -->
            </div><!-- /.container -->
            <img src="{{ asset("/assets/images/shapes/team-shape-1-1.png") }}" alt="shape" class="team-one__shape-1">
            <img src="{{ asset("/assets/images/shapes/team-shape-1-2.png") }}" alt="shape" class="team-one__shape-2">
        </section><!-- /.team-one section-space -->
        <section class="quote-request-two section-space">
            <div class="container">
                <div class="quote-request-two__grid">
                    <div class="quote-request-two__content">
                        <div class="sec-title @@extraClassName wow fadeInUp" data-wow-duration="1500ms">
                            <div class="sec-title__top">
                                <h6 class="sec-title__tagline">Get Product Quote</h6><!-- /.sec-title__tagline -->
                                <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-2.png") }}" alt="Get Product Quote" class="sec-title__shape">
                            </div><!-- /.sec-title__top -->
                            <h3 class="sec-title__title">Request A Quote</h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <div class="quote-request-two__form wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                            <form action="assets/inc/sendemail.php" class="contact-form-validated form-one">
                                <div class="quote-request-two__form__group">
                                    <h3 class="quote-request-two__form__title">
                                        <img src="{{ asset("/assets/images/shapes/quote-request-form-shape-2-1.png") }}" alt="shape">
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
                                        <img src="{{ asset("/assets/images/shapes/quote-request-form-shape-2-2.png") }}" alt="shape">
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
                    <div class="quote-request-two__video wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="quote-request-two__video__image">
                            <img src="{{ asset("/assets/images/resources/quote-request-2-1.jpg") }}" alt="quote-request">
                        </div><!-- /.quote-request-two__video__image -->
                        <div class="quote-request-two__video__text">
                            <a href="https://www.youtube.com/watch?v=h9MbznbxlLc" class="video-btn video-popup">
                                <i class="fas fa-play"></i>
                                <span class="video-btn__ripple"></span>
                            </a><!-- /.video-btn -->
                            <h3 class="quote-request-two__video__title">A guide line How to Send Product to the Right Places</h3>
                        </div><!-- /.quote-request-two__video__text -->
                    </div><!-- /.quote-request-two__video -->
                </div><!-- /.quote-request-two__grid -->
                <img src="{{ asset("/assets/images/shapes/quote-request-shape-2-1.png") }}" alt="shape" class="quote-request-two__shape-1">
            </div><!-- /.container -->
            <div class="quote-request-two__bg-1">
                <div class="quote-request-two__bg-1__main" style="background-image: url(assets/images/resources/quote-request-2-2.jpg);"></div>
            </div><!-- /.quote-request-two__bg-1 -->
            <div class="quote-request-two__bg-2">
                <div class="quote-request-two__bg-2__main" style="background-image: url(assets/images/shapes/quote-request-shape-2-2.png);"></div>
            </div><!-- /.quote-request-two__bg-2 -->
        </section><!-- /.quote-request-two section-space -->
        <div class="blog-two section-space" id="blog">
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Article</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-2.png") }}" alt="Article" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">Latest News & Articles From <br> The Blog Posts</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="row gutter-y-30">
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card-two wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                            <div class="blog-card-two__image">
                                <img src="{{ asset("/assets/images/blog/blog-2-1.jpg") }}" alt="10 Simple Practices that Will Help You Get 1%">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-two__image__link"><span class="sr-only">10 Simple Practices that Will Help You Get 1%</span></a>
                                <div class="blog-card-two__meta">
                                    <div class="blog-card-two__date">
                                        <span class="blog-card-two__date__day">26</span>
                                        <span class="blog-card-two__date__month">August</span>
                                    </div><!-- /.blog-card-two__date -->
                                    <div class="blog-card-two__comment">
                                        <a href="{{ url("blog-details-right") }}" class="blog-card-two__comment__link">
                                            <span class="blog-card-two__comment__icon"><i class="icon-bubble-chat"></i></span>
                                            2 Comment
                                        </a>
                                    </div><!-- /.blog-card-two__comment -->
                                </div><!-- /.blog-card-two__meta -->
                            </div><!-- /.blog-card-two__image -->
                            <div class="blog-card-two__content">
                                <h3 class="blog-card-two__title"><a href="{{ url("blog-details-right") }}">10 Simple Practices that Will Help You Get 1%</a></h3><!-- /.blog-card-two__title -->
                                <p class="blog-card-two__text">There are many variations of passages about of Lorem Ipsum avalable.</p><!-- /.blog-card-two__text -->
                                <div class="blog-card-two__admin">
                                    <img src="{{ asset("/assets/images/blog/blog-admin-1-1.png") }}" alt="Jerome Bell" class="blog-card-two__admin__image">
                                    <div class="blog-card-two__admin__content">
                                        <h3 class="blog-card-two__admin__name"><a href="{{ url("blog-details-right") }}">Jerome Bell</a></h3>
                                        <p class="blog-card-two__admin__designation">Admin</p>
                                    </div><!-- /.blog-card-two__admin__content -->
                                </div><!-- /.blog-card-two__admin -->
                            </div><!-- /.blog-card-two__content -->
                        </div><!-- /.blog-card-two -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card-two wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                            <div class="blog-card-two__image">
                                <img src="{{ asset("/assets/images/blog/blog-2-2.jpg") }}" alt="Today Health insurance Blog off Deductible">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-two__image__link"><span class="sr-only">Today Health insurance Blog off Deductible</span></a>
                                <div class="blog-card-two__meta">
                                    <div class="blog-card-two__date">
                                        <span class="blog-card-two__date__day">10</span>
                                        <span class="blog-card-two__date__month">July</span>
                                    </div><!-- /.blog-card-two__date -->
                                    <div class="blog-card-two__comment">
                                        <a href="{{ url("blog-details-right") }}" class="blog-card-two__comment__link">
                                            <span class="blog-card-two__comment__icon"><i class="icon-bubble-chat"></i></span>
                                            2 Comment
                                        </a>
                                    </div><!-- /.blog-card-two__comment -->
                                </div><!-- /.blog-card-two__meta -->
                            </div><!-- /.blog-card-two__image -->
                            <div class="blog-card-two__content">
                                <h3 class="blog-card-two__title"><a href="{{ url("blog-details-right") }}">Today Health insurance Blog off Deductible</a></h3><!-- /.blog-card-two__title -->
                                <p class="blog-card-two__text">We need to future-proof this please submit the sop and uat files by next.</p><!-- /.blog-card-two__text -->
                                <div class="blog-card-two__admin">
                                    <img src="{{ asset("/assets/images/blog/blog-admin-1-2.png") }}" alt="Bessie Cooper" class="blog-card-two__admin__image">
                                    <div class="blog-card-two__admin__content">
                                        <h3 class="blog-card-two__admin__name"><a href="{{ url("blog-details-right") }}">Bessie Cooper</a></h3>
                                        <p class="blog-card-two__admin__designation">Admin</p>
                                    </div><!-- /.blog-card-two__admin__content -->
                                </div><!-- /.blog-card-two__admin -->
                            </div><!-- /.blog-card-two__content -->
                        </div><!-- /.blog-card-two -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card-two wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                            <div class="blog-card-two__image">
                                <img src="{{ asset("/assets/images/blog/blog-2-3.jpg") }}" alt="Nail jelly to the hothouse wall pixel pushing">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-two__image__link"><span class="sr-only">Nail jelly to the hothouse wall pixel pushing</span></a>
                                <div class="blog-card-two__meta">
                                    <div class="blog-card-two__date">
                                        <span class="blog-card-two__date__day">28</span>
                                        <span class="blog-card-two__date__month">June</span>
                                    </div><!-- /.blog-card-two__date -->
                                    <div class="blog-card-two__comment">
                                        <a href="{{ url("blog-details-right") }}" class="blog-card-two__comment__link">
                                            <span class="blog-card-two__comment__icon"><i class="icon-bubble-chat"></i></span>
                                            2 Comment
                                        </a>
                                    </div><!-- /.blog-card-two__comment -->
                                </div><!-- /.blog-card-two__meta -->
                            </div><!-- /.blog-card-two__image -->
                            <div class="blog-card-two__content">
                                <h3 class="blog-card-two__title"><a href="{{ url("blog-details-right") }}">Nail jelly to the hothouse wall pixel pushing</a></h3><!-- /.blog-card-two__title -->
                                <p class="blog-card-two__text">Agile loop back identify pain points, yet root-and-branch review, yet red.</p><!-- /.blog-card-two__text -->
                                <div class="blog-card-two__admin">
                                    <img src="{{ asset("/assets/images/blog/blog-admin-1-3.png") }}" alt="Jenny Wilson" class="blog-card-two__admin__image">
                                    <div class="blog-card-two__admin__content">
                                        <h3 class="blog-card-two__admin__name"><a href="{{ url("blog-details-right") }}">Jenny Wilson</a></h3>
                                        <p class="blog-card-two__admin__designation">Admin</p>
                                    </div><!-- /.blog-card-two__admin__content -->
                                </div><!-- /.blog-card-two__admin -->
                            </div><!-- /.blog-card-two__content -->
                        </div><!-- /.blog-card-two -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </div><!-- /.blog-two section-space -->
        <section class="cta-one">
            <div class="container">
                <div class="cta-one__inner">
                    <div class="row gutter-y-30 align-items-center">
                        <div class="col-lg-7">
                            <div class="sec-title  wow fadeInUp" data-wow-duration="1500ms">
                                <div class="sec-title__top">
                                    <h6 class="sec-title__tagline">Send parcel</h6><!-- /.sec-title__tagline -->
                                    <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-5.png") }}" alt="Send parcel" class="sec-title__shape">
                                </div><!-- /.sec-title__top -->
                                <h3 class="sec-title__title">Send Your Packages Swiftly with Us</h3><!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                        </div><!-- /.col-lg-7 -->
                        <div class="col-lg-5 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                            <div class="cta-one__button">
                                <a href="{{ url("contact") }}" class="transwide-btn">
                                    <span class="transwide-btn__text transwide-btn__text--1">Get In Touch</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Get In Touch</span>
                                </a><!-- /.transwide-btn -->
                            </div><!-- /.cta-one__button -->
                        </div><!-- /.col-lg-5 -->
                    </div><!-- /.row gutter-y-30 -->
                    <img src="{{ asset("/assets/images/resources/cta-1-1.png") }}" alt="cta" class="cta-one__image">
                    <img src="{{ asset("/assets/images/shapes/cta-shape-1-1.png") }}" alt="shape" class="cta-one__shape">
                </div><!-- /.cta-one__inner -->
            </div><!-- /.container -->
        </section><!-- /.cta-one -->

    <x-footerTwo />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
