@extends('layouts.layout5')
@php
    $title = 'Services Carousel 02';
    $subtitle = 'our services';
@endphp
@section('title', 'Services Carousel 02 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

        <section class="services-page section-space">
            <div class="container">
                <div class="services-page__carousel transwide-owl__carousel transwide-owl__carousel--with-shadow transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                </div><!-- /.services-page__carousel -->
            </div><!-- /.container -->
        </section><!-- /.services-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
