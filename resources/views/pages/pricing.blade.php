@extends('layouts.layout5')
@php
    $title = 'Pricing Plan';
    $subtitle = 'Our Pricing';
@endphp
@section('title', 'Pricing Plan || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="pricing-one section-space">
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Pricing Plan</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="Pricing Plan" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">Choose Your Plan <br> According To You Need</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="row gutter-y-30">
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="pricing-one__card">
                            <svg class="pricing-one__card__category-bg" viewBox="0 0 311 457" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 0H311V457H45V183.647C45 179.473 42.9954 175.552 39.6114 173.108L5.38862 148.392C2.00456 145.948 0 142.027 0 137.853V0Z" />
                            </svg>
                            <h3 class="pricing-one__card__category">Our Fleet</h3><!-- /.pricing-category -->
                            <div class="pricing-one__card__content">
                                <h2 class="pricing-one__card__price">Right Vehicle</h2><!-- /.pricing-price -->
                               <p class="pricing-one__card__duration"></p> <!-- /.pricing-duration -->
                                <ul class="pricing-one__card__list list-unstyled">
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Single Axle Truck – Capacity up to 7 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Multi Axle Truck (10 MT) – Capacity up to 10 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Multi Axle Truck (14 MT) – Capacity up to 14 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Multi Axle Truck (17 MT) – Capacity up to 17 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        22 Ft Truck – Capacity up to 7 MT
                                    </li>
                                </ul><!-- /.pricing-list -->
                            </div><!-- /.pricing-one__card__content -->
                        </div><!-- /.pricing-card -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="pricing-one__card">
                            <svg class="pricing-one__card__category-bg" viewBox="0 0 311 457" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 0H311V457H45V183.647C45 179.473 42.9954 175.552 39.6114 173.108L5.38862 148.392C2.00456 145.948 0 142.027 0 137.853V0Z" />
                            </svg>
                            <h3 class="pricing-one__card__category">Our Reach</h3><!-- /.pricing-category -->
                            <div class="pricing-one__card__content">
                                <h2 class="pricing-one__card__price">
                                    <!-- <span class="pricing-one__card__price__dollar">$</span>
                                    <span>30.00</span> -->
                                    Right Capacity
                                </h2><!-- /.pricing-price -->
                                <p class="pricing-one__card__duration"></p><!-- /.pricing-duration -->
                                <ul class="pricing-one__card__list list-unstyled">
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        18 Ft Truck – Capacity up to 6 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Eicher 19 Ft (7 MT) – Capacity up to 7 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Eicher 19 Ft (8 MT) – Capacity up to 8 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Eicher 19 Ft (9 MT) – Capacity up to 9 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Eicher 17 Ft – Capacity up to 5 MT
                                    </li>
                                </ul><!-- /.pricing-list -->
                            </div><!-- /.pricing-one__card__content -->
                        </div><!-- /.pricing-card -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="pricing-one__card">
                            <svg class="pricing-one__card__category-bg" viewBox="0 0 311 457" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 0H311V457H45V183.647C45 179.473 42.9954 175.552 39.6114 173.108L5.38862 148.392C2.00456 145.948 0 142.027 0 137.853V0Z" />
                            </svg>
                            <h3 class="pricing-one__card__category">Our Commitment</h3><!-- /.pricing-category -->
                            <div class="pricing-one__card__content">
                                <h2 class="pricing-one__card__price">
                                    <!-- <span class="pricing-one__card__price__dollar">$</span>
                                    <span>60.00</span> -->
                                    Right Delivery
                                </h2><!-- /.pricing-price -->
                                <p class="pricing-one__card__duration"></p><!-- /.pricing-duration -->
                                <ul class="pricing-one__card__list list-unstyled">
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Eicher 14 Ft – Capacity up to 4 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Tata 407 – Capacity up to 2.5 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Mahindra Bolero Pickup – Capacity up to 1.5 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Tata Dost – Capacity up to 1 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Tata Ace (Chota Hathi) – Capacity up to 850 Kgs
                                    </li>
                                </ul><!-- /.pricing-list -->
                            </div><!-- /.pricing-one__card__content -->
                        </div><!-- /.pricing-card -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                </div><!-- /.row gutter-y-30 -->
            </div><!-- /.container -->
        </section><!-- /.pricing-one section-space --><!-- /.pricing-one section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
