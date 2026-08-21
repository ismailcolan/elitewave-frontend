@extends('layouts.layout5')
@php
    $title = 'our services';
    $subtitle = 'our services';
@endphp
@section('title', 'Our Services 01 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

        <section class="services-page section-space">
            <div class="container">
                <div class="row gutter-y-30">
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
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
                                <p class="service-card__text">Safety and dependability are fundamental to every service we provide.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-safety-reliable") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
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
                                <p class="service-card__text">Our tracking system improves visibility, enhances planning, and gives peace of mind from pickup to final delivery.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-real-time-tracking") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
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
                                <p class="service-card__text">We carefully plan every shipment to ensure goods reach their destination as scheduled.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-on-time-delivery") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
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
                                <p class="service-card__text">From local distribution to international cargo movement, we coordinate shipments efficiently and professionally. </p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-worldwide-transport") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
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
                                <p class="service-card__text">We simplify logistics by offering a single point of coordination for diverse transportation and supply chain requirements.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-one-step-solutions") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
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
                                <p class="service-card__text">Our support team is available around the clock to assist with shipment updates, service inquiries, and operational coordination.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-24-7-important") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.services-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
