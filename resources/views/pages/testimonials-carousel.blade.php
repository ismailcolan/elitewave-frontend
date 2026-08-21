@extends('layouts.layout5')
@php
    $title = 'Testimonials Carousel 01';
    $subtitle = 'Our Testimonials';
@endphp
@section('title', 'Testimonials Carousel 01 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

        <section class="testimonials-page section-space">
            <div class="container">
                <div class="testimonials-page__carousel transwide-owl__carousel transwide-owl__carousel--with-shadow transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                        <div class="testimonial-card">
                            <div class="testimonial-card__content">
                                <h3 class="testimonial-card__title">The majority have suffered alteration</h3><!-- /.testimonial-card__title -->
                                <p class="testimonial-card__quote">There are many variations of passages about of Lorem Ipsum avalable, but the majority have suffered alteration free in some form, by injected humour or free randomised words which don't look even slightly free in some form.</p><!-- /.testimonial-card__quote -->
                                <div class="testimonial-card__info">
                                    <div class="testimonial-card__info__inner">
                                        <div class="testimonial-card__image">
                                            <img src="{{ asset("/assets/images/testimonials/testimonial-client-1-1.jpg") }}" alt="Robert Smith">
                                        </div><!-- /.testimonial-card__image -->
                                        <div class="testimonial-card__identity">
                                            <h5 class="testimonial-card__name">Robert Smith</h5>
                                            <p class="testimonial-card__designation">Customer</p>
                                            <div class="transwide-ratings">
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            </div><!-- /.transwide-ratings -->
                                        </div><!-- /.testimonial-card__identity -->
                                    </div><!-- /.testimonial-card__info__inner -->
                                    <div class="testimonial-card__icon-box">
                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                    </div><!-- /.testimonial-card__icon-box -->
                                </div><!-- /.testimonial-card__info -->
                            </div><!-- /.testimonial-card__content -->
                        </div><!-- /.testimonial-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="testimonial-card">
                            <div class="testimonial-card__content">
                                <h3 class="testimonial-card__title">The majority have suffered alteration</h3><!-- /.testimonial-card__title -->
                                <p class="testimonial-card__quote">Just Photoshop out the dog, add a baby, and make the curtains blue make it pop i was wondering if my cat could be placed over the logo in the flyer, for can you make it look like this clipart i found the target audience is makes.</p><!-- /.testimonial-card__quote -->
                                <div class="testimonial-card__info">
                                    <div class="testimonial-card__info__inner">
                                        <div class="testimonial-card__image">
                                            <img src="{{ asset("/assets/images/testimonials/testimonial-client-1-2.jpg") }}" alt="Martin Jhon">
                                        </div><!-- /.testimonial-card__image -->
                                        <div class="testimonial-card__identity">
                                            <h5 class="testimonial-card__name">Martin Jhon</h5>
                                            <p class="testimonial-card__designation">Customer</p>
                                            <div class="transwide-ratings">
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            </div><!-- /.transwide-ratings -->
                                        </div><!-- /.testimonial-card__identity -->
                                    </div><!-- /.testimonial-card__info__inner -->
                                    <div class="testimonial-card__icon-box">
                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                    </div><!-- /.testimonial-card__icon-box -->
                                </div><!-- /.testimonial-card__info -->
                            </div><!-- /.testimonial-card__content -->
                        </div><!-- /.testimonial-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="testimonial-card">
                            <div class="testimonial-card__content">
                                <h3 class="testimonial-card__title">The majority have suffered alteration</h3><!-- /.testimonial-card__title -->
                                <p class="testimonial-card__quote">We need to make the new version clean and sexy can you lower the price for the website? make it high quality and please use Laravel can you make the font a bit bigger and change it to times new roman? jazz it up a little bit make.</p><!-- /.testimonial-card__quote -->
                                <div class="testimonial-card__info">
                                    <div class="testimonial-card__info__inner">
                                        <div class="testimonial-card__image">
                                            <img src="{{ asset("/assets/images/testimonials/testimonial-client-1-3.jpg") }}" alt="Kevin Martin">
                                        </div><!-- /.testimonial-card__image -->
                                        <div class="testimonial-card__identity">
                                            <h5 class="testimonial-card__name">Kevin Martin</h5>
                                            <p class="testimonial-card__designation">Customer</p>
                                            <div class="transwide-ratings">
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            </div><!-- /.transwide-ratings -->
                                        </div><!-- /.testimonial-card__identity -->
                                    </div><!-- /.testimonial-card__info__inner -->
                                    <div class="testimonial-card__icon-box">
                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                    </div><!-- /.testimonial-card__icon-box -->
                                </div><!-- /.testimonial-card__info -->
                            </div><!-- /.testimonial-card__content -->
                        </div><!-- /.testimonial-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="testimonial-card">
                            <div class="testimonial-card__content">
                                <h3 class="testimonial-card__title">The majority have suffered alteration</h3><!-- /.testimonial-card__title -->
                                <p class="testimonial-card__quote">All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model.</p><!-- /.testimonial-card__quote -->
                                <div class="testimonial-card__info">
                                    <div class="testimonial-card__info__inner">
                                        <div class="testimonial-card__image">
                                            <img src="{{ asset("/assets/images/testimonials/testimonial-client-1-4.jpg") }}" alt="Jane Cooper">
                                        </div><!-- /.testimonial-card__image -->
                                        <div class="testimonial-card__identity">
                                            <h5 class="testimonial-card__name">Jane Cooper</h5>
                                            <p class="testimonial-card__designation">Customer</p>
                                            <div class="transwide-ratings">
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            </div><!-- /.transwide-ratings -->
                                        </div><!-- /.testimonial-card__identity -->
                                    </div><!-- /.testimonial-card__info__inner -->
                                    <div class="testimonial-card__icon-box">
                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                    </div><!-- /.testimonial-card__icon-box -->
                                </div><!-- /.testimonial-card__info -->
                            </div><!-- /.testimonial-card__content -->
                        </div><!-- /.testimonial-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="testimonial-card">
                            <div class="testimonial-card__content">
                                <h3 class="testimonial-card__title">The majority have suffered alteration</h3><!-- /.testimonial-card__title -->
                                <p class="testimonial-card__quote">There are many variations of passages about of Lorem Ipsum avalable, but the majority have suffered alteration free in some form, by injected humour or free randomised words which don't look even slightly free in some form.</p><!-- /.testimonial-card__quote -->
                                <div class="testimonial-card__info">
                                    <div class="testimonial-card__info__inner">
                                        <div class="testimonial-card__image">
                                            <img src="{{ asset("/assets/images/testimonials/testimonial-client-1-1.jpg") }}" alt="Robert Smith">
                                        </div><!-- /.testimonial-card__image -->
                                        <div class="testimonial-card__identity">
                                            <h5 class="testimonial-card__name">Robert Smith</h5>
                                            <p class="testimonial-card__designation">Customer</p>
                                            <div class="transwide-ratings">
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            </div><!-- /.transwide-ratings -->
                                        </div><!-- /.testimonial-card__identity -->
                                    </div><!-- /.testimonial-card__info__inner -->
                                    <div class="testimonial-card__icon-box">
                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                    </div><!-- /.testimonial-card__icon-box -->
                                </div><!-- /.testimonial-card__info -->
                            </div><!-- /.testimonial-card__content -->
                        </div><!-- /.testimonial-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="testimonial-card">
                            <div class="testimonial-card__content">
                                <h3 class="testimonial-card__title">The majority have suffered alteration</h3><!-- /.testimonial-card__title -->
                                <p class="testimonial-card__quote">Just Photoshop out the dog, add a baby, and make the curtains blue make it pop i was wondering if my cat could be placed over the logo in the flyer, for can you make it look like this clipart i found the target audience is makes.</p><!-- /.testimonial-card__quote -->
                                <div class="testimonial-card__info">
                                    <div class="testimonial-card__info__inner">
                                        <div class="testimonial-card__image">
                                            <img src="{{ asset("/assets/images/testimonials/testimonial-client-1-2.jpg") }}" alt="Martin Jhon">
                                        </div><!-- /.testimonial-card__image -->
                                        <div class="testimonial-card__identity">
                                            <h5 class="testimonial-card__name">Martin Jhon</h5>
                                            <p class="testimonial-card__designation">Customer</p>
                                            <div class="transwide-ratings">
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            </div><!-- /.transwide-ratings -->
                                        </div><!-- /.testimonial-card__identity -->
                                    </div><!-- /.testimonial-card__info__inner -->
                                    <div class="testimonial-card__icon-box">
                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                    </div><!-- /.testimonial-card__icon-box -->
                                </div><!-- /.testimonial-card__info -->
                            </div><!-- /.testimonial-card__content -->
                        </div><!-- /.testimonial-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="testimonial-card">
                            <div class="testimonial-card__content">
                                <h3 class="testimonial-card__title">The majority have suffered alteration</h3><!-- /.testimonial-card__title -->
                                <p class="testimonial-card__quote">We need to make the new version clean and sexy can you lower the price for the website? make it high quality and please use Laravel can you make the font a bit bigger and change it to times new roman? jazz it up a little bit make.</p><!-- /.testimonial-card__quote -->
                                <div class="testimonial-card__info">
                                    <div class="testimonial-card__info__inner">
                                        <div class="testimonial-card__image">
                                            <img src="{{ asset("/assets/images/testimonials/testimonial-client-1-3.jpg") }}" alt="Kevin Martin">
                                        </div><!-- /.testimonial-card__image -->
                                        <div class="testimonial-card__identity">
                                            <h5 class="testimonial-card__name">Kevin Martin</h5>
                                            <p class="testimonial-card__designation">Customer</p>
                                            <div class="transwide-ratings">
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            </div><!-- /.transwide-ratings -->
                                        </div><!-- /.testimonial-card__identity -->
                                    </div><!-- /.testimonial-card__info__inner -->
                                    <div class="testimonial-card__icon-box">
                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                    </div><!-- /.testimonial-card__icon-box -->
                                </div><!-- /.testimonial-card__info -->
                            </div><!-- /.testimonial-card__content -->
                        </div><!-- /.testimonial-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="testimonial-card">
                            <div class="testimonial-card__content">
                                <h3 class="testimonial-card__title">The majority have suffered alteration</h3><!-- /.testimonial-card__title -->
                                <p class="testimonial-card__quote">All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model.</p><!-- /.testimonial-card__quote -->
                                <div class="testimonial-card__info">
                                    <div class="testimonial-card__info__inner">
                                        <div class="testimonial-card__image">
                                            <img src="{{ asset("/assets/images/testimonials/testimonial-client-1-4.jpg") }}" alt="Jane Cooper">
                                        </div><!-- /.testimonial-card__image -->
                                        <div class="testimonial-card__identity">
                                            <h5 class="testimonial-card__name">Jane Cooper</h5>
                                            <p class="testimonial-card__designation">Customer</p>
                                            <div class="transwide-ratings">
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            </div><!-- /.transwide-ratings -->
                                        </div><!-- /.testimonial-card__identity -->
                                    </div><!-- /.testimonial-card__info__inner -->
                                    <div class="testimonial-card__icon-box">
                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                    </div><!-- /.testimonial-card__icon-box -->
                                </div><!-- /.testimonial-card__info -->
                            </div><!-- /.testimonial-card__content -->
                        </div><!-- /.testimonial-card -->
                    </div><!-- /.item -->
                </div><!-- /.testimonials-page__carousel -->
            </div><!-- /.container -->
        </section><!-- /.testimonials-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
