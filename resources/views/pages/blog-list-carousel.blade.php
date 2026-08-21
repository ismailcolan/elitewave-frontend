@extends('layouts.layout5')
@php
    $title = 'Blog List Carousel';
    $subtitle = 'Our blog';
@endphp
@section('title', 'Blog List Carousel || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="blog-page section-space">
        <div class="container">
            <div class="blog-page__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                <div class="item">
                    <div class="blog-card-five wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                        <div class="blog-card-five__image">
                            <img src="{{ asset("/assets/images/blog/blog-l-1-1.jpg") }}" alt="10 Simple Practices that Will Help You Get 1%">
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__image__link"><span class="sr-only">10 Simple Practices that Will Help You Get 1%</span></a>
                        </div><!-- /.blog-card-five__image -->
                        <div class="blog-card-five__content">
                            <ul class="blog-card-five__meta list-unstyled">
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-user-2"></i></span>
                                        By Admin
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-bubble-chat"></i></span>
                                        2 Comment
                                    </a>
                                </li>
                            </ul><!-- /.blog-card-five__meta -->
                            <h3 class="blog-card-five__title">
                                <a href="{{ url("blog-details-right") }}">10 Simple Practices that Will Help You Get 1%</a>
                            </h3><!-- /.blog-card-five__title -->
                            <p class="blog-card-five__text">There are many variations of passages of lorem Ipsum available, but the majority have suffered alteradution in some form by injected humour, or randomised words which don't look even slightly believable. If you are going there are many variations of passages of lorem Ipsum available.</p><!-- /.blog-card-five__text -->
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__btn">
                                <span class="blog-card-five__btn__icon"><i class="icon-right-arrow"></i></span>
                            </a><!-- /.blog-card-five__btn -->
                        </div><!-- /.blog-card-five__content -->
                    </div><!-- /.blog-card-five -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="blog-card-five wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                        <div class="blog-card-five__image">
                            <img src="{{ asset("/assets/images/blog/blog-l-1-2.jpg") }}" alt="We Need to Leverage Our Synergies We've.">
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__image__link"><span class="sr-only">We Need to Leverage Our Synergies We've.</span></a>
                        </div><!-- /.blog-card-five__image -->
                        <div class="blog-card-five__content">
                            <ul class="blog-card-five__meta list-unstyled">
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-user-2"></i></span>
                                        By Admin
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-bubble-chat"></i></span>
                                        2 Comment
                                    </a>
                                </li>
                            </ul><!-- /.blog-card-five__meta -->
                            <h3 class="blog-card-five__title">
                                <a href="{{ url("blog-details-right") }}">We Need to Leverage Our Synergies We've.</a>
                            </h3><!-- /.blog-card-five__title -->
                            <p class="blog-card-five__text">We are a non-profit organization. Can you please change the color theme of the website to pink and purple? make the logo a bit smaller because the logo is too big can you link the icons to my social media accounts? oh and please put pictures of cats everywhere.</p><!-- /.blog-card-five__text -->
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__btn">
                                <span class="blog-card-five__btn__icon"><i class="icon-right-arrow"></i></span>
                            </a><!-- /.blog-card-five__btn -->
                        </div><!-- /.blog-card-five__content -->
                    </div><!-- /.blog-card-five -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="blog-card-five wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                        <div class="blog-card-five__image">
                            <img src="{{ asset("/assets/images/blog/blog-l-1-3.jpg") }}" alt="We Should Leverage Existing Asserts That Ladder.">
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__image__link"><span class="sr-only">We Should Leverage Existing Asserts That Ladder.</span></a>
                        </div><!-- /.blog-card-five__image -->
                        <div class="blog-card-five__content">
                            <ul class="blog-card-five__meta list-unstyled">
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-user-2"></i></span>
                                        By Admin
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-bubble-chat"></i></span>
                                        2 Comment
                                    </a>
                                </li>
                            </ul><!-- /.blog-card-five__meta -->
                            <h3 class="blog-card-five__title">
                                <a href="{{ url("blog-details-right") }}">We Should Leverage Existing Asserts That Ladder.</a>
                            </h3><!-- /.blog-card-five__title -->
                            <p class="blog-card-five__text">I have an awesome idea for a startup, i need you to build it for me, nor can you use a high definition screenshot im not sure, try something else, and can you please change the color theme of the website to pink and purple? make the logo a bit smaller.</p><!-- /.blog-card-five__text -->
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__btn">
                                <span class="blog-card-five__btn__icon"><i class="icon-right-arrow"></i></span>
                            </a><!-- /.blog-card-five__btn -->
                        </div><!-- /.blog-card-five__content -->
                    </div><!-- /.blog-card-five -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="blog-card-five wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                        <div class="blog-card-five__image">
                            <img src="{{ asset("/assets/images/blog/blog-l-1-1.jpg") }}" alt="10 Simple Practices that Will Help You Get 1%">
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__image__link"><span class="sr-only">10 Simple Practices that Will Help You Get 1%</span></a>
                        </div><!-- /.blog-card-five__image -->
                        <div class="blog-card-five__content">
                            <ul class="blog-card-five__meta list-unstyled">
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-user-2"></i></span>
                                        By Admin
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-bubble-chat"></i></span>
                                        2 Comment
                                    </a>
                                </li>
                            </ul><!-- /.blog-card-five__meta -->
                            <h3 class="blog-card-five__title">
                                <a href="{{ url("blog-details-right") }}">10 Simple Practices that Will Help You Get 1%</a>
                            </h3><!-- /.blog-card-five__title -->
                            <p class="blog-card-five__text">There are many variations of passages of lorem Ipsum available, but the majority have suffered alteradution in some form by injected humour, or randomised words which don't look even slightly believable. If you are going there are many variations of passages of lorem Ipsum available.</p><!-- /.blog-card-five__text -->
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__btn">
                                <span class="blog-card-five__btn__icon"><i class="icon-right-arrow"></i></span>
                            </a><!-- /.blog-card-five__btn -->
                        </div><!-- /.blog-card-five__content -->
                    </div><!-- /.blog-card-five -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="blog-card-five wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                        <div class="blog-card-five__image">
                            <img src="{{ asset("/assets/images/blog/blog-l-1-2.jpg") }}" alt="We Need to Leverage Our Synergies We've.">
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__image__link"><span class="sr-only">We Need to Leverage Our Synergies We've.</span></a>
                        </div><!-- /.blog-card-five__image -->
                        <div class="blog-card-five__content">
                            <ul class="blog-card-five__meta list-unstyled">
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-user-2"></i></span>
                                        By Admin
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-bubble-chat"></i></span>
                                        2 Comment
                                    </a>
                                </li>
                            </ul><!-- /.blog-card-five__meta -->
                            <h3 class="blog-card-five__title">
                                <a href="{{ url("blog-details-right") }}">We Need to Leverage Our Synergies We've.</a>
                            </h3><!-- /.blog-card-five__title -->
                            <p class="blog-card-five__text">We are a non-profit organization. Can you please change the color theme of the website to pink and purple? make the logo a bit smaller because the logo is too big can you link the icons to my social media accounts? oh and please put pictures of cats everywhere.</p><!-- /.blog-card-five__text -->
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__btn">
                                <span class="blog-card-five__btn__icon"><i class="icon-right-arrow"></i></span>
                            </a><!-- /.blog-card-five__btn -->
                        </div><!-- /.blog-card-five__content -->
                    </div><!-- /.blog-card-five -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="blog-card-five wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                        <div class="blog-card-five__image">
                            <img src="{{ asset("/assets/images/blog/blog-l-1-3.jpg") }}" alt="We Should Leverage Existing Asserts That Ladder.">
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__image__link"><span class="sr-only">We Should Leverage Existing Asserts That Ladder.</span></a>
                        </div><!-- /.blog-card-five__image -->
                        <div class="blog-card-five__content">
                            <ul class="blog-card-five__meta list-unstyled">
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-user-2"></i></span>
                                        By Admin
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url("#") }}">
                                        <span class="blog-card-five__meta__icon"><i class="icon-bubble-chat"></i></span>
                                        2 Comment
                                    </a>
                                </li>
                            </ul><!-- /.blog-card-five__meta -->
                            <h3 class="blog-card-five__title">
                                <a href="{{ url("blog-details-right") }}">We Should Leverage Existing Asserts That Ladder.</a>
                            </h3><!-- /.blog-card-five__title -->
                            <p class="blog-card-five__text">I have an awesome idea for a startup, i need you to build it for me, nor can you use a high definition screenshot im not sure, try something else, and can you please change the color theme of the website to pink and purple? make the logo a bit smaller.</p><!-- /.blog-card-five__text -->
                            <a href="{{ url("blog-details-right") }}" class="blog-card-five__btn">
                                <span class="blog-card-five__btn__icon"><i class="icon-right-arrow"></i></span>
                            </a><!-- /.blog-card-five__btn -->
                        </div><!-- /.blog-card-five__content -->
                    </div><!-- /.blog-card-five -->
                </div><!-- /.item -->
            </div><!-- /.blog-page__carousel -->
        </div><!-- /.container -->
    </section><!-- /.blog-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
