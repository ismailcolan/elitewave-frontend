@extends('layouts.layout5')
@php
    $title = 'Services Carousel 01';
    $subtitle = 'our services';
@endphp
@section('title', 'Services Carousel 01 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="services-page section-space">
        <div class="container">
            <div class="services-page__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                    <div class="service-card">
                        <a href="{{ url("service-d-safety-reliable") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-1.jpg") }}" alt="Safety & Reliable Service">
                            <img src="{{ asset("/assets/images/services/service-1-1.jpg") }}" alt="Safety & Reliable Service">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-package-2"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-safety-reliable") }}">Safety & Reliable Service</a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-safety-reliable") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-real-time-tracking") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-2.jpg") }}" alt="Real Time Tracking System">
                            <img src="{{ asset("/assets/images/services/service-1-2.jpg") }}" alt="Real Time Tracking System">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-order-tracking"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-real-time-tracking") }}">Real Time Tracking System</a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">Mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-real-time-tracking") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-on-time-delivery") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-3.jpg") }}" alt="On-Time Delivery Service">
                            <img src="{{ asset("/assets/images/services/service-1-3.jpg") }}" alt="On-Time Delivery Service">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-picup"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-on-time-delivery") }}">On-Time Delivery Service</a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">Expound the actual teachings of the great explorer of the truth, the master-builder of human happiness.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-on-time-delivery") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-worldwide-transport") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-4.jpg") }}" alt="Worldwide Transport">
                            <img src="{{ asset("/assets/images/services/service-1-4.jpg") }}" alt="Worldwide Transport">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-worldwide"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-worldwide-transport") }}">Worldwide Transport</a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">It is pleasure, but because those who do not know how to pursue pleasure rationally encounter consequences.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-worldwide-transport") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-one-step-solutions") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-5.jpg") }}" alt="One Step Solutions">
                            <img src="{{ asset("/assets/images/services/service-1-5.jpg") }}" alt="One Step Solutions">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-solution"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-one-step-solutions") }}">One Step Solutions</a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">Continually myocardinate holistic mindshare with client-based web services assertively e-enable catalysts.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-one-step-solutions") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-24-7-important") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-6.jpg") }}" alt="24/7 Important Service ">
                            <img src="{{ asset("/assets/images/services/service-1-6.jpg") }}" alt="24/7 Important Service ">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-7"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-24-7-important") }}">24/7 Important Service </a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">Phosfluorescently maintain wireless scenarios after intermandated applications conveniently predominate.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-24-7-important") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-safety-reliable") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-1.jpg") }}" alt="Safety & Reliable Service">
                            <img src="{{ asset("/assets/images/services/service-1-1.jpg") }}" alt="Safety & Reliable Service">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-package-2"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-safety-reliable") }}">Safety & Reliable Service</a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-safety-reliable") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-real-time-tracking") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-2.jpg") }}" alt="Real Time Tracking System">
                            <img src="{{ asset("/assets/images/services/service-1-2.jpg") }}" alt="Real Time Tracking System">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-order-tracking"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-real-time-tracking") }}">Real Time Tracking System</a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">Mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-real-time-tracking") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-on-time-delivery") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-3.jpg") }}" alt="On-Time Delivery Service">
                            <img src="{{ asset("/assets/images/services/service-1-3.jpg") }}" alt="On-Time Delivery Service">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-picup"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-on-time-delivery") }}">On-Time Delivery Service</a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">Expound the actual teachings of the great explorer of the truth, the master-builder of human happiness.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-on-time-delivery") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-worldwide-transport") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-4.jpg") }}" alt="Worldwide Transport">
                            <img src="{{ asset("/assets/images/services/service-1-4.jpg") }}" alt="Worldwide Transport">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-worldwide"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-worldwide-transport") }}">Worldwide Transport</a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">It is pleasure, but because those who do not know how to pursue pleasure rationally encounter consequences.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-worldwide-transport") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-one-step-solutions") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-5.jpg") }}" alt="One Step Solutions">
                            <img src="{{ asset("/assets/images/services/service-1-5.jpg") }}" alt="One Step Solutions">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-solution"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-one-step-solutions") }}">One Step Solutions</a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">Continually myocardinate holistic mindshare with client-based web services assertively e-enable catalysts.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-one-step-solutions") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="service-card">
                        <a href="{{ url("service-d-24-7-important") }}" class="service-card__image">
                            <img src="{{ asset("/assets/images/services/service-1-6.jpg") }}" alt="24/7 Important Service ">
                            <img src="{{ asset("/assets/images/services/service-1-6.jpg") }}" alt="24/7 Important Service ">
                        </a><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__top">
                                <div class="service-card__icon-box">
                                    <span class="service-card__icon"><i class="icon-7"></i></span>
                                </div><!-- /.service-card__icon-box -->
                                <h3 class="service-card__title">
                                    <a href="{{ url("service-d-24-7-important") }}">24/7 Important Service </a>
                                </h3><!-- /.service-card__title -->
                                <div class="service-card__shape"></div><!-- /.service-card__shape -->
                            </div><!-- /.service-card__top -->
                            <p class="service-card__text">Phosfluorescently maintain wireless scenarios after intermandated applications conveniently predominate.</p><!-- /.service-card__text -->
                            <a href="{{ url("service-d-24-7-important") }}" class="service-card__btn">
                                <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
            </div><!-- /.services-page__carousel -->
        </div><!-- /.container -->
    </section><!-- /.services-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
