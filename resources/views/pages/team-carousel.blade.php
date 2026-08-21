@extends('layouts.layout5')
@php
    $title = 'Team Carousel 01';
    $subtitle = 'Team Carousel';
@endphp
@section('title', 'Team Carousel 01 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="team-page section-space">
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

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
