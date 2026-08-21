@extends('layouts.layout5')
@php
    $title = 'Blog grid 02';
    $subtitle = 'Our blog';
@endphp
@section('title', 'Blog Grid 02 || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

        <section class="blog-page section-space">
            <div class="container">
                <div class="row gutter-y-30">
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card-two wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                            <div class="blog-card-two__image">
                                <img src="{{ asset("/assets/images/blog/blog-2-1.jpg") }}" alt="10 Simple Practices that Will Help You Get 1%">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-two__image__link"><span class="sr-only">10 Simple Practices that Will Help You Get 1%</span></a>
                                <div class="blog-card-two__meta">
                                    <div class="blog-card-two__date">
                                        <span class="blog-card-two__date__day">26</span>
                                        <span class="blog-card-two__date__month">August</span>
                                    </div><!-- /.blog-card-two__date -->
                                    <div class="blog-card-two__comment">
                                        <a href="{{ url("blog-details-right") }}" class="blog-card-two__comment__link">
                                            <span class="blog-card-two__comment__icon"><i class="icon-bubble-chat"></i></span>
                                            2 Comment
                                        </a>
                                    </div><!-- /.blog-card-two__comment -->
                                </div><!-- /.blog-card-two__meta -->
                            </div><!-- /.blog-card-two__image -->
                            <div class="blog-card-two__content">
                                <h3 class="blog-card-two__title"><a href="{{ url("blog-details-right") }}">10 Simple Practices that Will Help You Get 1%</a></h3><!-- /.blog-card-two__title -->
                                <p class="blog-card-two__text">There are many variations of passages about of Lorem Ipsum avalable.</p><!-- /.blog-card-two__text -->
                                <div class="blog-card-two__admin">
                                    <img src="{{ asset("/assets/images/blog/blog-admin-1-1.png") }}" alt="Jerome Bell" class="blog-card-two__admin__image">
                                    <div class="blog-card-two__admin__content">
                                        <h3 class="blog-card-two__admin__name"><a href="{{ url("blog-details-right") }}">Jerome Bell</a></h3>
                                        <p class="blog-card-two__admin__designation">Admin</p>
                                    </div><!-- /.blog-card-two__admin__content -->
                                </div><!-- /.blog-card-two__admin -->
                            </div><!-- /.blog-card-two__content -->
                        </div><!-- /.blog-card-two -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card-two wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                            <div class="blog-card-two__image">
                                <img src="{{ asset("/assets/images/blog/blog-2-2.jpg") }}" alt="Today Health insurance Blog off Deductible">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-two__image__link"><span class="sr-only">Today Health insurance Blog off Deductible</span></a>
                                <div class="blog-card-two__meta">
                                    <div class="blog-card-two__date">
                                        <span class="blog-card-two__date__day">10</span>
                                        <span class="blog-card-two__date__month">July</span>
                                    </div><!-- /.blog-card-two__date -->
                                    <div class="blog-card-two__comment">
                                        <a href="{{ url("blog-details-right") }}" class="blog-card-two__comment__link">
                                            <span class="blog-card-two__comment__icon"><i class="icon-bubble-chat"></i></span>
                                            2 Comment
                                        </a>
                                    </div><!-- /.blog-card-two__comment -->
                                </div><!-- /.blog-card-two__meta -->
                            </div><!-- /.blog-card-two__image -->
                            <div class="blog-card-two__content">
                                <h3 class="blog-card-two__title"><a href="{{ url("blog-details-right") }}">Today Health insurance Blog off Deductible</a></h3><!-- /.blog-card-two__title -->
                                <p class="blog-card-two__text">We need to future-proof this please submit the sop and uat files by next.</p><!-- /.blog-card-two__text -->
                                <div class="blog-card-two__admin">
                                    <img src="{{ asset("/assets/images/blog/blog-admin-1-2.png") }}" alt="Bessie Cooper" class="blog-card-two__admin__image">
                                    <div class="blog-card-two__admin__content">
                                        <h3 class="blog-card-two__admin__name"><a href="{{ url("blog-details-right") }}">Bessie Cooper</a></h3>
                                        <p class="blog-card-two__admin__designation">Admin</p>
                                    </div><!-- /.blog-card-two__admin__content -->
                                </div><!-- /.blog-card-two__admin -->
                            </div><!-- /.blog-card-two__content -->
                        </div><!-- /.blog-card-two -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card-two wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                            <div class="blog-card-two__image">
                                <img src="{{ asset("/assets/images/blog/blog-2-3.jpg") }}" alt="Nail jelly to the hothouse wall pixel pushing">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-two__image__link"><span class="sr-only">Nail jelly to the hothouse wall pixel pushing</span></a>
                                <div class="blog-card-two__meta">
                                    <div class="blog-card-two__date">
                                        <span class="blog-card-two__date__day">28</span>
                                        <span class="blog-card-two__date__month">June</span>
                                    </div><!-- /.blog-card-two__date -->
                                    <div class="blog-card-two__comment">
                                        <a href="{{ url("blog-details-right") }}" class="blog-card-two__comment__link">
                                            <span class="blog-card-two__comment__icon"><i class="icon-bubble-chat"></i></span>
                                            2 Comment
                                        </a>
                                    </div><!-- /.blog-card-two__comment -->
                                </div><!-- /.blog-card-two__meta -->
                            </div><!-- /.blog-card-two__image -->
                            <div class="blog-card-two__content">
                                <h3 class="blog-card-two__title"><a href="{{ url("blog-details-right") }}">Nail jelly to the hothouse wall pixel pushing</a></h3><!-- /.blog-card-two__title -->
                                <p class="blog-card-two__text">Agile loop back identify pain points, yet root-and-branch review, yet red.</p><!-- /.blog-card-two__text -->
                                <div class="blog-card-two__admin">
                                    <img src="{{ asset("/assets/images/blog/blog-admin-1-3.png") }}" alt="Jenny Wilson" class="blog-card-two__admin__image">
                                    <div class="blog-card-two__admin__content">
                                        <h3 class="blog-card-two__admin__name"><a href="{{ url("blog-details-right") }}">Jenny Wilson</a></h3>
                                        <p class="blog-card-two__admin__designation">Admin</p>
                                    </div><!-- /.blog-card-two__admin__content -->
                                </div><!-- /.blog-card-two__admin -->
                            </div><!-- /.blog-card-two__content -->
                        </div><!-- /.blog-card-two -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card-two wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                            <div class="blog-card-two__image">
                                <img src="{{ asset("/assets/images/blog/blog-2-4.jpg") }}" alt="My Capacity Is Full We're Building The Plane">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-two__image__link"><span class="sr-only">My Capacity Is Full We're Building The Plane</span></a>
                                <div class="blog-card-two__meta">
                                    <div class="blog-card-two__date">
                                        <span class="blog-card-two__date__day">09</span>
                                        <span class="blog-card-two__date__month">March</span>
                                    </div><!-- /.blog-card-two__date -->
                                    <div class="blog-card-two__comment">
                                        <a href="{{ url("blog-details-right") }}" class="blog-card-two__comment__link">
                                            <span class="blog-card-two__comment__icon"><i class="icon-bubble-chat"></i></span>
                                            2 Comment
                                        </a>
                                    </div><!-- /.blog-card-two__comment -->
                                </div><!-- /.blog-card-two__meta -->
                            </div><!-- /.blog-card-two__image -->
                            <div class="blog-card-two__content">
                                <h3 class="blog-card-two__title"><a href="{{ url("blog-details-right") }}">My Capacity Is Full We're Building The Plane</a></h3><!-- /.blog-card-two__title -->
                                <p class="blog-card-two__text">Closer to the metal crisp ppt. Make it a priority. Marketing, illustration.</p><!-- /.blog-card-two__text -->
                                <div class="blog-card-two__admin">
                                    <img src="{{ asset("/assets/images/blog/blog-admin-1-4.png") }}" alt="Darlene Robertson" class="blog-card-two__admin__image">
                                    <div class="blog-card-two__admin__content">
                                        <h3 class="blog-card-two__admin__name"><a href="{{ url("blog-details-right") }}">Darlene Robertson</a></h3>
                                        <p class="blog-card-two__admin__designation">Admin</p>
                                    </div><!-- /.blog-card-two__admin__content -->
                                </div><!-- /.blog-card-two__admin -->
                            </div><!-- /.blog-card-two__content -->
                        </div><!-- /.blog-card-two -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card-two wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                            <div class="blog-card-two__image">
                                <img src="{{ asset("/assets/images/blog/blog-2-5.jpg") }}" alt="Big data are there any leftovers in the kitchen">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-two__image__link"><span class="sr-only">Big data are there any leftovers in the kitchen</span></a>
                                <div class="blog-card-two__meta">
                                    <div class="blog-card-two__date">
                                        <span class="blog-card-two__date__day">01</span>
                                        <span class="blog-card-two__date__month">April</span>
                                    </div><!-- /.blog-card-two__date -->
                                    <div class="blog-card-two__comment">
                                        <a href="{{ url("blog-details-right") }}" class="blog-card-two__comment__link">
                                            <span class="blog-card-two__comment__icon"><i class="icon-bubble-chat"></i></span>
                                            2 Comment
                                        </a>
                                    </div><!-- /.blog-card-two__comment -->
                                </div><!-- /.blog-card-two__meta -->
                            </div><!-- /.blog-card-two__image -->
                            <div class="blog-card-two__content">
                                <h3 class="blog-card-two__title"><a href="{{ url("blog-details-right") }}">Big data are there any leftovers in the kitchen</a></h3><!-- /.blog-card-two__title -->
                                <p class="blog-card-two__text">High touch client we need to follow protocol. Game-plan one-sheet, yet.</p><!-- /.blog-card-two__text -->
                                <div class="blog-card-two__admin">
                                    <img src="{{ asset("/assets/images/blog/blog-admin-1-5.png") }}" alt="Kristin Watson" class="blog-card-two__admin__image">
                                    <div class="blog-card-two__admin__content">
                                        <h3 class="blog-card-two__admin__name"><a href="{{ url("blog-details-right") }}">Kristin Watson</a></h3>
                                        <p class="blog-card-two__admin__designation">Admin</p>
                                    </div><!-- /.blog-card-two__admin__content -->
                                </div><!-- /.blog-card-two__admin -->
                            </div><!-- /.blog-card-two__content -->
                        </div><!-- /.blog-card-two -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-card-two wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                            <div class="blog-card-two__image">
                                <img src="{{ asset("/assets/images/blog/blog-2-6.jpg") }}" alt="Circle Back, If You Want To Motivate These">
                                <a href="{{ url("blog-details-right") }}" class="blog-card-two__image__link"><span class="sr-only">Circle Back, If You Want To Motivate These</span></a>
                                <div class="blog-card-two__meta">
                                    <div class="blog-card-two__date">
                                        <span class="blog-card-two__date__day">21</span>
                                        <span class="blog-card-two__date__month">May</span>
                                    </div><!-- /.blog-card-two__date -->
                                    <div class="blog-card-two__comment">
                                        <a href="{{ url("blog-details-right") }}" class="blog-card-two__comment__link">
                                            <span class="blog-card-two__comment__icon"><i class="icon-bubble-chat"></i></span>
                                            2 Comment
                                        </a>
                                    </div><!-- /.blog-card-two__comment -->
                                </div><!-- /.blog-card-two__meta -->
                            </div><!-- /.blog-card-two__image -->
                            <div class="blog-card-two__content">
                                <h3 class="blog-card-two__title"><a href="{{ url("blog-details-right") }}">Circle Back, If You Want To Motivate These</a></h3><!-- /.blog-card-two__title -->
                                <p class="blog-card-two__text">My capacity is full all hands on deck, nor feed the algorithm, and due.</p><!-- /.blog-card-two__text -->
                                <div class="blog-card-two__admin">
                                    <img src="{{ asset("/assets/images/blog/blog-admin-1-6.png") }}" alt="Jerome Bell" class="blog-card-two__admin__image">
                                    <div class="blog-card-two__admin__content">
                                        <h3 class="blog-card-two__admin__name"><a href="{{ url("blog-details-right") }}">Jerome Bell</a></h3>
                                        <p class="blog-card-two__admin__designation">Admin</p>
                                    </div><!-- /.blog-card-two__admin__content -->
                                </div><!-- /.blog-card-two__admin -->
                            </div><!-- /.blog-card-two__content -->
                        </div><!-- /.blog-card-two -->
                    </div><!-- /.col-md-6 col-lg-4 -->
                    <div class="col-12">
                        <ul class="post-pagination wow fadeInUp" data-wow-duration="1500ms">
                            <li>
                                <a href="{{ url("#") }}">
                                    <span class="post-pagination__icon">
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url("#") }}">01</a>
                            </li>
                            <li>
                                <a href="{{ url("#") }}">02</a>
                            </li>
                            <li class="active">
                                <a href="{{ url("#") }}">
                                    <span class="post-pagination__icon post-pagination__icon--right">
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                </a>
                            </li>
                        </ul><!-- /.post-pagination -->
                    </div><!-- /.col-12 -->
                </div><!-- /.row gutter-y-30 -->
            </div><!-- /.container -->
        </section><!-- /.blog-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
