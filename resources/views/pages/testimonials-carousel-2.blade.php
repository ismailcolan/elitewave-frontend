@extends('layouts.layout5')
@php
    $title = 'Testimonials Carousel 02';
    $subtitle = 'Our Testimonials';
@endphp
@section('title', 'Testimonials Carousel 02 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="testimonials-page section-space">
        <div class="container">
            <div class="testimonials-page__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                    "992": {
                        "items": 2,
                        "margin": 30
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
                </div><!-- /.item -->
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
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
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
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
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
                </div><!-- /.item -->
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
                </div><!-- /.item -->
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
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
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
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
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
                </div><!-- /.item -->
            </div><!-- /.testimonials-page__carousel -->
        </div><!-- /.container -->
    </section><!-- /.testimonials-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
