@extends('layouts.layout5')
@php
    $title = 'About Us';
    $subtitle = 'About us';
@endphp
@section('title', 'About Us || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')
<style>
    .why-choose-two__card{
        height: 100%;
    }
</style>
    <section class="about-one section-space">
        <div class="container">
            <div class="row gutter-y-50">
                <div class="col-lg-6 wow fadeInUp" data-wow-duration="1500ms">
                    <img src="{{ asset("/assets/images/about/about-4-3.png") }}" alt="about">
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="about-one__content">
                        <div class="sec-title @@extraClassName wow fadeInUp" data-wow-duration="1500ms">
                            <div class="sec-title__top">
                                <h6 class="sec-title__tagline">About Us</h6><!-- /.sec-title__tagline -->
                                <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="About Us" class="sec-title__shape">
                            </div><!-- /.sec-title__top -->
                            <h3 class="sec-title__title">Smart Logistics & Transport Solutions Company</h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="about-one__text wow fadeInUp" data-wow-duration="1500ms">
                            EliteWave360 Logistics is committed to delivering efficient, dependable, and customer-focused logistics solutions for businesses across industries. We specialize in transportation, freight coordination, supply chain support, and logistics management with a strong focus on service quality and operational excellence.
                        </p><!-- /.about-one__text -->
                        <div class="about-one__main-tab-box tabs-box wow fadeInUp" data-wow-duration="1500ms">
                            <ul class="tab-buttons list-unstyled">
                                <li data-tab="#about01" class="transwide-btn tab-btn active-btn">
                                    <span class="transwide-btn__text transwide-btn__text--1">Our Mission</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Our Mission</span>
                                </li>
                                <li data-tab="#about02" class="transwide-btn tab-btn">
                                    <span class="transwide-btn__text transwide-btn__text--1">Our Visions</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Our Visions</span>
                                </li>
                            </ul><!-- /.tab-buttons -->
                            <div class="tabs-content">
                                <div class="tab active-tab fadeInUp animated" data-wow-delay="200ms" id="about01"
                                    style="display: block;">
                                    <ul class="about-one__list list-unstyled">
                                        <li>
                                            <span class="about-one__list__icon">
                                                <i class="icon-check"></i>
                                            </span>
                                            To provide safe, timely, and cost-effective logistics solutions.
                                        </li>
                                        <li>
                                            <span class="about-one__list__icon">
                                                <i class="icon-check"></i>
                                            </span>
                                            To ensure customer satisfaction through dependable service.
                                        </li>
                                        <li>
                                            <span class="about-one__list__icon">
                                                <i class="icon-check"></i>
                                            </span>
                                            To drive growth through technology, teamwork, and continuous improvement.
                                        </li>
                                    </ul><!-- /.about-one__list list-unstyled -->
                                </div><!-- /.about01-tab -->
                                <div class="tab fadeInUp animated" data-wow-delay="200ms" id="about02" style="display: none;">
                                    <ul class="about-one__list list-unstyled">
                                        <li>
                                            <span class="about-one__list__icon">
                                                <i class="icon-check"></i>
                                            </span>
                                            To be a trusted leader in logistics and transportation services.
                                        </li>
                                        <li>
                                            <span class="about-one__list__icon">
                                                <i class="icon-check"></i>
                                            </span>
                                            To simplify supply chains through innovation and efficiency.
                                        </li>
                                        <li>
                                            <span class="about-one__list__icon">
                                                <i class="icon-check"></i>
                                            </span>
                                            To deliver value through reliability, quality, and commitment.
                                        </li>
                                    </ul><!-- /.about-one__list list-unstyled -->
                                </div><!-- /.about02-tab -->
                            </div><!-- /.tab-content -->
                        </div><!-- /.about-one__main-tab-box -->
                        <div class="about-one__info">
                            <div class="about-one__info__item wow fadeInUp" data-wow-duration="1500ms">
                                <div class="about-one__info__icon-box">
                                    <span class="about-one__info__icon"><i class="icon-fast"></i></span>
                                </div><!-- /.about-one__info__icon-box -->
                                <h3 class="about-one__info__title">Fast Reliable <br> Services</h3>
                            </div><!-- /.about-one__info__item -->
                            <div class="about-one__info__item wow fadeInUp" data-wow-duration="1500ms">
                                <div class="about-one__info__icon-box">
                                    <span class="about-one__info__icon"><i class="icon-certificate"></i></span>
                                </div><!-- /.about-one__info__icon-box -->
                                <h3 class="about-one__info__title">Shopping <br> Worldwide</h3>
                            </div><!-- /.about-one__info__item -->
                        </div><!-- /.about-one__info -->
                        <div class="about-one__button wow fadeInUp" data-wow-duration="1500ms">
                            <a href="{{ url("contact") }}" class="transwide-btn transwide-btn--black">
                                <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.about-one__button -->
                    </div><!-- /.about-one__content -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row gutter-y-50 -->
        </div><!-- /.container -->
    </section><!-- /.about-one section-space -->
                            
    <section class="why-choose-two section-space">
        <div class="why-choose-two__bg" style="background-image: url(assets/images/shapes/why-choose-bg-shape-2-2.png);"></div><!-- /.why-choose-two__bg -->
        <div class="container">
            <div class="why-choose-two__inner">
                <div class="sec-title @@extraClassName wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Why Choose Us</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="Why Choose Us" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">Why You Should Choose <br> Our EliteWave 360 Agency</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="row">
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="why-choose-two__card">
                            <div class="why-choose-two__card__icon-box">
                                <span class="why-choose-two__card__icon"><i class="icon-box"></i></span>
                            </div><!-- /.why-choose-two__card__icon-box -->
                            <h3 class="why-choose-two__card__title">Reliable & <br> On-Time Deliveries</h3><!-- /.why-choose-two__card__title -->
                            <p class="why-choose-two__card__text">
                                We ensure every shipment is handled with precision and delivered safely, on time, every time through our trusted logistics network.
                            </p><!-- /.why-choose-two__card__text -->
                        </div><!-- /.why-choose-two__card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="why-choose-two__card">
                            <div class="why-choose-two__card__icon-box">
                                <span class="why-choose-two__card__icon"><i class="icon-on-time"></i></span>
                            </div><!-- /.why-choose-two__card__icon-box -->
                            <h3 class="why-choose-two__card__title">Integrated <br> Logistics Solutions</h3><!-- /.why-choose-two__card__title -->
                            <p class="why-choose-two__card__text">
                                From Air, Rail, and Surface Cargo to Warehousing and Supply Chain Management, we provide end-to-end logistics solutions under one roof.
                            </p><!-- /.why-choose-two__card__text -->
                        </div><!-- /.why-choose-two__card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="why-choose-two__card">
                            <div class="why-choose-two__card__icon-box">
                                <span class="why-choose-two__card__icon"><i class="icon-7"></i></span>
                            </div><!-- /.why-choose-two__card__icon-box -->
                            <h3 class="why-choose-two__card__title">Customer-First <br> Approach</h3><!-- /.why-choose-two__card__title -->
                            <p class="why-choose-two__card__text">
                                Our dedicated team, real-time shipment updates, and responsive support ensure a seamless logistics experience from pickup to delivery.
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
            <img src="{{ asset("/assets/images/shapes/why-choose-shape-2-4.png") }}" alt="shape" class="why-choose-two__image__shape-1">
            <img src="{{ asset("/assets/images/shapes/why-choose-shape-2-5.png") }}" alt="shape" class="why-choose-two__image__shape-2">
            <img src="{{ asset("/assets/images/shapes/why-choose-shape-2-3.png") }}" alt="shape" class="why-choose-two__image__shape-3">
        </div><!-- /.why-choose-two__image -->
    </section><!-- /.why-choose-two section-space -->
                            
                            
    <section class="team-page section-space">
                            <div style="display:flex;justify-content:center;align-items:center;margin-bottom:70px;">
 <h3 class="sec-title__title">Our Team</h3><!-- /.sec-title__title -->
 </div>
        <div class="container">
            <div class="team-page__carousel transwide-owl__carousel transwide-owl__carousel--with-shadow transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-1.jpg") }}" alt="Mike Hardson">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">Mike Hardson</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-2.jpg") }}" alt="christine eve">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">christine eve</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-3.jpg") }}" alt="Robert Fox">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">Robert Fox</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-4.jpg") }}" alt="sarah albert">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">sarah albert</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-5.jpg") }}" alt="Courtney Henry">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">Courtney Henry</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-6.jpg") }}" alt="Jacob Jones">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">Jacob Jones</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-1.jpg") }}" alt="Mike Hardson">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">Mike Hardson</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-2.jpg") }}" alt="christine eve">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">christine eve</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-3.jpg") }}" alt="Robert Fox">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">Robert Fox</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-4.jpg") }}" alt="sarah albert">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">sarah albert</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-5.jpg") }}" alt="Courtney Henry">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">Courtney Henry</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="team-card-two">
                        <div class="team-card-two__image">
                            <img src="{{ asset("/assets/images/team/team-2-6.jpg") }}" alt="Jacob Jones">
                            <div class="team-card-two__identity">
                                <div class="team-card-two__social">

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
                                </div><!-- /.team-card-two__social -->
                                <div class="team-card-two__identity__inner">
                                    <h3 class="team-card-two__name"><a href="{{ url("team-details") }}">Jacob Jones</a></h3><!-- /.team-name -->
                                    <p class="team-card-two__designation">Employee</p><!-- /.team-designation -->
                                </div><!-- /.team-card-two__identity__inner -->
                            </div><!-- /.team-card-two__identity -->
                        </div><!-- /.team-card-two__image -->
                    </div><!-- /.team-card-two -->
                </div><!-- /.item -->
            </div><!-- /.team-page__carousel -->
        </div><!-- /.container -->
    </section><!-- /.team-page -->
                            
    <section class="testimonials-two section-space-top">
        <div class="container">
            <div class="row gutter-y-40">
                <div class="col-xl-5 col-lg-6 wow fadeInUp" data-wow-duration="1500ms">
                    <div class="testimonials-two__image">
                        <img src="{{ asset("/assets/images/testimonials/testimonial-2-4.png") }}" alt="testimonial">
                    </div><!-- /.testimonials-two__image -->
                </div><!-- /.col-xl-5 col-lg-6 -->
                <div class="col-xl-7 col-lg-6">
                    <div class="testimonials-two__content">
                        <div class="sec-title  wow fadeInUp" data-wow-duration="1500ms">
                            <div class="sec-title__top">
                                <h6 class="sec-title__tagline">Testimonials</h6><!-- /.sec-title__tagline -->
                                <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="Testimonials" class="sec-title__shape">
                            </div><!-- /.sec-title__top -->
                            <h3 class="sec-title__title">See what People are <br> Talking About?</h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <div class="testimonials-two__slider wow fadeInUp" data-wow-duration="1500ms">
                            <div class="testimonials-two__thumb" id='testimonials-two__thumb__custom-dots'>
                                <div class="testimonials-two__thumb__item testimonials-two__thumb__item--1 owl-dot">
                                    <img src="{{ asset("/assets/images/testimonials/testimonial-4-1.jpg") }}" alt="Imran Khan">
                                </div>
                                <div class="testimonials-two__thumb__item testimonials-two__thumb__item--2 owl-dot">
                                    <img src="{{ asset("/assets/images/testimonials/testimonial-4-4.png") }}" alt="Sharique">
                                </div>
                                <div class="testimonials-two__thumb__item testimonials-two__thumb__item--3 owl-dot">
                                    <img src="{{ asset("/assets/images/testimonials/testimonial-thumb-2-3.png") }}" alt="David Cooper">
                                </div>
                            </div><!-- /.testimonials-two__thumb -->
                            <div class="testimonials-two__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav transwide-owl__carousel--custom-dots owl-carousel owl-theme" data-thumb-elm="#testimonials-two__thumb__custom-dots"
                                data-owl-options='{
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
                                        <h3 class="testimonials-two__item__title">Reliable & On-Time</h3><!-- /.testimonials-two__item__title -->
                                        <p class="testimonials-two__item__quote">
                                            "EliteWave360 has been a reliable logistics partner for our business. Every shipment arrives safely and on schedule."
                                        </p><!-- /.testimonials-two__item__quote -->
                                        <div class="testimonials-two__item__info">
                                            <div class="testimonials-two__item__identity">
                                                <h3 class="testimonials-two__item__name">Imran Khan</h3>
                                                <p class="testimonials-two__item__designation">Cuir Galerie.com</p>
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
                                        <h3 class="testimonials-two__item__title">Excellent Customer Support</h3><!-- /.testimonials-two__item__title -->
                                        <p class="testimonials-two__item__quote">
                                           "Their team is always responsive and keeps us informed throughout the shipment. A dependable logistics partner."
                                        </p><!-- /.testimonials-two__item__quote -->
                                        <div class="testimonials-two__item__info">
                                            <div class="testimonials-two__item__identity">
                                                <h3 class="testimonials-two__item__name">Sharique</h3>
                                                <p class="testimonials-two__item__designation">SRK Impex</p>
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
                                        <h3 class="testimonials-two__item__title">Smooth Logistics Experience</h3><!-- /.testimonials-two__item__title -->
                                        <p class="testimonials-two__item__quote">
                                            "From pickup to delivery, the entire process was seamless. Professional service with great attention to detail."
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
    </section><!-- /.testimonials-two section-space-top -->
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
                        <img src="{{ asset("/assets/images/customers/client-1.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                        <img src="{{ asset("/assets/images/customers/client-1.jpg") }}" alt="EliteWave 360" class="client-carousel__hover-image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-2.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-3.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                      <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-4.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-26.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-6.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    <!-- /    <img src="{{ asset("/assets/images/brand/brand-1-1-hover.png") }}" alt="EliteWave 360" class="client-carousel__hover-image"> -->
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-7.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-8.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-9.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-10.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-11.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-12.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-13.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-14.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-16.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-17.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-18.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-19.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-20.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-21.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-22.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-5.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-23.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-24.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-25.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-27.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-28.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-29.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-30.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-31.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-32.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-33.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-34.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-35.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-36.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-37.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-38.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-39.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-40.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-41.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
            </div><!-- /.client-carousel__carousel -->
        </div><!-- /.container -->
    </div><!-- /.client-carousel section-space -->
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

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
