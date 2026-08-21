@extends('layouts.layout5')
@php
    $title = 'Our Team 02';
    $subtitle = 'Our Team';
@endphp
@section('title', 'Our Team 02 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="team-page section-space">
        <div class="container">
            <div class="row gutter-y-30">
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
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
                </div><!-- /.col-xl-3 col-lg-4 col-md-6 -->
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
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
                </div><!-- /.col-xl-3 col-lg-4 col-md-6 -->
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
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
                </div><!-- /.col-xl-3 col-lg-4 col-md-6 -->
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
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
                </div><!-- /.col-xl-3 col-lg-4 col-md-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.team-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
