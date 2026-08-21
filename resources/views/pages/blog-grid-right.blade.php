@extends('layouts.layout5')
@php
    $title = 'Blog Grid Right Sidebar';
    $subtitle = 'Our blog';
@endphp
@section('title', 'Blog Grid Right || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

        <section class="blog-page blog-page--grid blog-page--sidebar section-space">
            <div class="container">
                <div class="row gutter-y-60">
                    <div class="col-xl-8 col-lg-7">
                        <div class="row gutter-y-30">
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                                    <div class="blog-card__image">
                                        <div class="blog-card__image__inner blog-card__image__inner--1">
                                            <img src="{{ asset("/assets/images/blog/blog-1-1.jpg") }}" alt="10 Simple Practices that Will Help You Get 1%">
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__image__inner blog-card__image__inner--2">
                                            <img src="{{ asset("/assets/images/blog/blog-1-1.jpg") }}" alt="10 Simple Practices that Will Help You Get 1%">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__image__link"><span class="sr-only">10 Simple Practices that Will Help You Get 1%</span></a>
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__date">
                                            <span class="blog-card__date__day">26</span>
                                            <span class="blog-card__date__month">August</span>
                                        </div><!-- /.blog-card__date -->
                                    </div><!-- /.blog-card__image -->
                                    <div class="blog-card__content">
                                        <div class="blog-card__inner">
                                            <ul class="blog-card__meta list-unstyled">
                                                <li>
                                                    <a href="{{ url("#") }}">
                                                        <span class="blog-card__meta__icon"><i class="icon-bubble-chat"></i></span>
                                                        2 Comment
                                                    </a>
                                                </li>
                                            </ul><!-- /.blog-card__meta -->
                                            <h3 class="blog-card__title"><a href="{{ url("blog-details-right") }}">10 Simple Practices that Will Help You Get 1%</a></h3><!-- /.blog-card__title -->
                                        </div><!-- /.blog-card__inner -->
                                        <div class="blog-card__bottom">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__btn">
                                                <i class="icon-right-arrow-up"></i>
                                            </a><!-- /.blog-card__btn -->
                                            <div class="blog-card__admin">
                                                <img src="{{ asset("/assets/images/blog/blog-admin-1-1.png") }}" alt="Jerome Bell" class="blog-card__admin__image">
                                                <div class="blog-card__admin__content">
                                                    <h3 class="blog-card__admin__name"><a href="{{ url("blog-details-right") }}">Jerome Bell</a></h3>
                                                    <p class="blog-card__admin__designation">Admin</p>
                                                </div><!-- /.blog-card__admin__content -->
                                            </div><!-- /.blog-card__admin -->
                                        </div><!-- /.blog-card__bottom -->
                                    </div><!-- /.blog-card__content -->
                                </div><!-- /.blog-card -->
                            </div><!-- /.col-xl-6 col-lg-12 col-md-6 -->
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                                    <div class="blog-card__image">
                                        <div class="blog-card__image__inner blog-card__image__inner--1">
                                            <img src="{{ asset("/assets/images/blog/blog-1-2.jpg") }}" alt="Today Health insurance Blog off Deductible">
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__image__inner blog-card__image__inner--2">
                                            <img src="{{ asset("/assets/images/blog/blog-1-2.jpg") }}" alt="Today Health insurance Blog off Deductible">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__image__link"><span class="sr-only">Today Health insurance Blog off Deductible</span></a>
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__date">
                                            <span class="blog-card__date__day">10</span>
                                            <span class="blog-card__date__month">July</span>
                                        </div><!-- /.blog-card__date -->
                                    </div><!-- /.blog-card__image -->
                                    <div class="blog-card__content">
                                        <div class="blog-card__inner">
                                            <ul class="blog-card__meta list-unstyled">
                                                <li>
                                                    <a href="{{ url("#") }}">
                                                        <span class="blog-card__meta__icon"><i class="icon-bubble-chat"></i></span>
                                                        2 Comment
                                                    </a>
                                                </li>
                                            </ul><!-- /.blog-card__meta -->
                                            <h3 class="blog-card__title"><a href="{{ url("blog-details-right") }}">Today Health insurance Blog off Deductible</a></h3><!-- /.blog-card__title -->
                                        </div><!-- /.blog-card__inner -->
                                        <div class="blog-card__bottom">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__btn">
                                                <i class="icon-right-arrow-up"></i>
                                            </a><!-- /.blog-card__btn -->
                                            <div class="blog-card__admin">
                                                <img src="{{ asset("/assets/images/blog/blog-admin-1-2.png") }}" alt="Bessie Cooper" class="blog-card__admin__image">
                                                <div class="blog-card__admin__content">
                                                    <h3 class="blog-card__admin__name"><a href="{{ url("blog-details-right") }}">Bessie Cooper</a></h3>
                                                    <p class="blog-card__admin__designation">Admin</p>
                                                </div><!-- /.blog-card__admin__content -->
                                            </div><!-- /.blog-card__admin -->
                                        </div><!-- /.blog-card__bottom -->
                                    </div><!-- /.blog-card__content -->
                                </div><!-- /.blog-card -->
                            </div><!-- /.col-xl-6 col-lg-12 col-md-6 -->
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                                    <div class="blog-card__image">
                                        <div class="blog-card__image__inner blog-card__image__inner--1">
                                            <img src="{{ asset("/assets/images/blog/blog-1-3.jpg") }}" alt="Nail jelly to the hothouse wall pixel pushing">
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__image__inner blog-card__image__inner--2">
                                            <img src="{{ asset("/assets/images/blog/blog-1-3.jpg") }}" alt="Nail jelly to the hothouse wall pixel pushing">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__image__link"><span class="sr-only">Nail jelly to the hothouse wall pixel pushing</span></a>
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__date">
                                            <span class="blog-card__date__day">28</span>
                                            <span class="blog-card__date__month">June</span>
                                        </div><!-- /.blog-card__date -->
                                    </div><!-- /.blog-card__image -->
                                    <div class="blog-card__content">
                                        <div class="blog-card__inner">
                                            <ul class="blog-card__meta list-unstyled">
                                                <li>
                                                    <a href="{{ url("#") }}">
                                                        <span class="blog-card__meta__icon"><i class="icon-bubble-chat"></i></span>
                                                        2 Comment
                                                    </a>
                                                </li>
                                            </ul><!-- /.blog-card__meta -->
                                            <h3 class="blog-card__title"><a href="{{ url("blog-details-right") }}">Nail jelly to the hothouse wall pixel pushing</a></h3><!-- /.blog-card__title -->
                                        </div><!-- /.blog-card__inner -->
                                        <div class="blog-card__bottom">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__btn">
                                                <i class="icon-right-arrow-up"></i>
                                            </a><!-- /.blog-card__btn -->
                                            <div class="blog-card__admin">
                                                <img src="{{ asset("/assets/images/blog/blog-admin-1-3.png") }}" alt="Jenny Wilson" class="blog-card__admin__image">
                                                <div class="blog-card__admin__content">
                                                    <h3 class="blog-card__admin__name"><a href="{{ url("blog-details-right") }}">Jenny Wilson</a></h3>
                                                    <p class="blog-card__admin__designation">Admin</p>
                                                </div><!-- /.blog-card__admin__content -->
                                            </div><!-- /.blog-card__admin -->
                                        </div><!-- /.blog-card__bottom -->
                                    </div><!-- /.blog-card__content -->
                                </div><!-- /.blog-card -->
                            </div><!-- /.col-xl-6 col-lg-12 col-md-6 -->
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                                    <div class="blog-card__image">
                                        <div class="blog-card__image__inner blog-card__image__inner--1">
                                            <img src="{{ asset("/assets/images/blog/blog-1-4.jpg") }}" alt="My Capacity Is Full We're Building The Plane">
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__image__inner blog-card__image__inner--2">
                                            <img src="{{ asset("/assets/images/blog/blog-1-4.jpg") }}" alt="My Capacity Is Full We're Building The Plane">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__image__link"><span class="sr-only">My Capacity Is Full We're Building The Plane</span></a>
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__date">
                                            <span class="blog-card__date__day">09</span>
                                            <span class="blog-card__date__month">March</span>
                                        </div><!-- /.blog-card__date -->
                                    </div><!-- /.blog-card__image -->
                                    <div class="blog-card__content">
                                        <div class="blog-card__inner">
                                            <ul class="blog-card__meta list-unstyled">
                                                <li>
                                                    <a href="{{ url("#") }}">
                                                        <span class="blog-card__meta__icon"><i class="icon-bubble-chat"></i></span>
                                                        2 Comment
                                                    </a>
                                                </li>
                                            </ul><!-- /.blog-card__meta -->
                                            <h3 class="blog-card__title"><a href="{{ url("blog-details-right") }}">My Capacity Is Full We're Building The Plane</a></h3><!-- /.blog-card__title -->
                                        </div><!-- /.blog-card__inner -->
                                        <div class="blog-card__bottom">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__btn">
                                                <i class="icon-right-arrow-up"></i>
                                            </a><!-- /.blog-card__btn -->
                                            <div class="blog-card__admin">
                                                <img src="{{ asset("/assets/images/blog/blog-admin-1-4.png") }}" alt="Darlene Robertson" class="blog-card__admin__image">
                                                <div class="blog-card__admin__content">
                                                    <h3 class="blog-card__admin__name"><a href="{{ url("blog-details-right") }}">Darlene Robertson</a></h3>
                                                    <p class="blog-card__admin__designation">Admin</p>
                                                </div><!-- /.blog-card__admin__content -->
                                            </div><!-- /.blog-card__admin -->
                                        </div><!-- /.blog-card__bottom -->
                                    </div><!-- /.blog-card__content -->
                                </div><!-- /.blog-card -->
                            </div><!-- /.col-xl-6 col-lg-12 col-md-6 -->
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                                    <div class="blog-card__image">
                                        <div class="blog-card__image__inner blog-card__image__inner--1">
                                            <img src="{{ asset("/assets/images/blog/blog-1-5.jpg") }}" alt="Big data are there any leftovers in the kitchen">
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__image__inner blog-card__image__inner--2">
                                            <img src="{{ asset("/assets/images/blog/blog-1-5.jpg") }}" alt="Big data are there any leftovers in the kitchen">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__image__link"><span class="sr-only">Big data are there any leftovers in the kitchen</span></a>
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__date">
                                            <span class="blog-card__date__day">01</span>
                                            <span class="blog-card__date__month">April</span>
                                        </div><!-- /.blog-card__date -->
                                    </div><!-- /.blog-card__image -->
                                    <div class="blog-card__content">
                                        <div class="blog-card__inner">
                                            <ul class="blog-card__meta list-unstyled">
                                                <li>
                                                    <a href="{{ url("#") }}">
                                                        <span class="blog-card__meta__icon"><i class="icon-bubble-chat"></i></span>
                                                        2 Comment
                                                    </a>
                                                </li>
                                            </ul><!-- /.blog-card__meta -->
                                            <h3 class="blog-card__title"><a href="{{ url("blog-details-right") }}">Big data are there any leftovers in the kitchen</a></h3><!-- /.blog-card__title -->
                                        </div><!-- /.blog-card__inner -->
                                        <div class="blog-card__bottom">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__btn">
                                                <i class="icon-right-arrow-up"></i>
                                            </a><!-- /.blog-card__btn -->
                                            <div class="blog-card__admin">
                                                <img src="{{ asset("/assets/images/blog/blog-admin-1-5.png") }}" alt="Kristin Watson" class="blog-card__admin__image">
                                                <div class="blog-card__admin__content">
                                                    <h3 class="blog-card__admin__name"><a href="{{ url("blog-details-right") }}">Kristin Watson</a></h3>
                                                    <p class="blog-card__admin__designation">Admin</p>
                                                </div><!-- /.blog-card__admin__content -->
                                            </div><!-- /.blog-card__admin -->
                                        </div><!-- /.blog-card__bottom -->
                                    </div><!-- /.blog-card__content -->
                                </div><!-- /.blog-card -->
                            </div><!-- /.col-xl-6 col-lg-12 col-md-6 -->
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                                    <div class="blog-card__image">
                                        <div class="blog-card__image__inner blog-card__image__inner--1">
                                            <img src="{{ asset("/assets/images/blog/blog-1-6.jpg") }}" alt="Circle Back, If You Want To Motivate These">
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__image__inner blog-card__image__inner--2">
                                            <img src="{{ asset("/assets/images/blog/blog-1-6.jpg") }}" alt="Circle Back, If You Want To Motivate These">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__image__link"><span class="sr-only">Circle Back, If You Want To Motivate These</span></a>
                                        </div><!-- /.blog-card__image__inner -->
                                        <div class="blog-card__date">
                                            <span class="blog-card__date__day">21</span>
                                            <span class="blog-card__date__month">May</span>
                                        </div><!-- /.blog-card__date -->
                                    </div><!-- /.blog-card__image -->
                                    <div class="blog-card__content">
                                        <div class="blog-card__inner">
                                            <ul class="blog-card__meta list-unstyled">
                                                <li>
                                                    <a href="{{ url("#") }}">
                                                        <span class="blog-card__meta__icon"><i class="icon-bubble-chat"></i></span>
                                                        2 Comment
                                                    </a>
                                                </li>
                                            </ul><!-- /.blog-card__meta -->
                                            <h3 class="blog-card__title"><a href="{{ url("blog-details-right") }}">Circle Back, If You Want To Motivate These</a></h3><!-- /.blog-card__title -->
                                        </div><!-- /.blog-card__inner -->
                                        <div class="blog-card__bottom">
                                            <a href="{{ url("blog-details-right") }}" class="blog-card__btn">
                                                <i class="icon-right-arrow-up"></i>
                                            </a><!-- /.blog-card__btn -->
                                            <div class="blog-card__admin">
                                                <img src="{{ asset("/assets/images/blog/blog-admin-1-6.png") }}" alt="Jerome Bell" class="blog-card__admin__image">
                                                <div class="blog-card__admin__content">
                                                    <h3 class="blog-card__admin__name"><a href="{{ url("blog-details-right") }}">Jerome Bell</a></h3>
                                                    <p class="blog-card__admin__designation">Admin</p>
                                                </div><!-- /.blog-card__admin__content -->
                                            </div><!-- /.blog-card__admin -->
                                        </div><!-- /.blog-card__bottom -->
                                    </div><!-- /.blog-card__content -->
                                </div><!-- /.blog-card -->
                            </div><!-- /.col-xl-6 col-lg-12 col-md-6 -->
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
                        </div><!-- /.row -->
                    </div><!-- /.col-xl-8 col-lg-7 -->
                    <div class="col-xl-4 col-lg-5">
                        <div class="sidebar">
                            <aside class="widget-area">
                                <div class="sidebar__form sidebar__single wow fadeInRight" data-wow-duration="1500ms">
                                    <form action="#" class="sidebar__search">
                                        <input type="text" placeholder="Type Here" />
                                        <button type="submit" aria-label="search submit" class="sidebar__search__icon">
                                            <i class="icon-search"></i>
                                        </button>
                                    </form><!-- /.sidebar__search -->
                                </div><!-- /.sidebar__form sidebar__single -->
                                <div class="sidebar__posts-wrapper sidebar__single wow fadeInRight" data-wow-duration="1500ms">
                                    <h4 class="sidebar__posts-title sidebar__title">Latest Post</h4><!-- /.sidebar__title -->
                                    <ul class="sidebar__posts list-unstyled">
                                        <li class="sidebar__posts__item">
                                            <div class="sidebar__posts__image">
                                                <img src="{{ asset("/assets/images/blog/blog-lp-1-1.jpg") }}" alt="latest post">
                                            </div><!-- /.sidebar__posts__image -->
                                            <div class="sidebar__posts__content">
                                                <div class="sidebar__posts__meta">
                                                    <span class="sidebar__posts__meta__icon">
                                                        <i class="icon-clock-2"></i>
                                                    </span><!-- /.sidebar__posts__meta__icon -->
                                                    Agu 10, 2023
                                                </div><!-- /.sidebar__posts__date -->
                                                <h4 class="sidebar__posts__title"><a href="{{ url("blog-details-right") }}">Journeys are Best Measured
                                                        with Friends</a></h4><!-- /.sidebar__posts__title -->
                                            </div><!-- /.sidebar__posts__content -->
                                        </li>
                                        <li class="sidebar__posts__item">
                                            <div class="sidebar__posts__image">
                                                <img src="{{ asset("/assets/images/blog/blog-lp-1-2.jpg") }}" alt="latest post">
                                            </div><!-- /.sidebar__posts__image -->
                                            <div class="sidebar__posts__content">
                                                <div class="sidebar__posts__meta">
                                                    <span class="sidebar__posts__meta__icon">
                                                        <i class="icon-clock-2"></i>
                                                    </span><!-- /.sidebar__posts__meta__icon -->
                                                    Jan 15, 2024
                                                </div><!-- /.sidebar__posts__date -->
                                                <h4 class="sidebar__posts__title"><a href="{{ url("blog-details-right") }}">Those Options Are Already
                                                        Baked</a></h4><!-- /.sidebar__posts__title -->
                                            </div><!-- /.sidebar__posts__content -->
                                        </li>
                                        <li class="sidebar__posts__item">
                                            <div class="sidebar__posts__image">
                                                <img src="{{ asset("/assets/images/blog/blog-lp-1-3.jpg") }}" alt="latest post">
                                            </div><!-- /.sidebar__posts__image -->
                                            <div class="sidebar__posts__content">
                                                <div class="sidebar__posts__meta">
                                                    <span class="sidebar__posts__meta__icon">
                                                        <i class="icon-clock-2"></i>
                                                    </span><!-- /.sidebar__posts__meta__icon -->
                                                    Jan 10, 2024
                                                </div><!-- /.sidebar__posts__date -->
                                                <h4 class="sidebar__posts__title"><a href="{{ url("blog-details-right") }}">Spinning Our Wheels Product
                                                        Market</a></h4><!-- /.sidebar__posts__title -->
                                            </div><!-- /.sidebar__posts__content -->
                                        </li>
                                    </ul><!-- /.sidebar__posts list-unstyled -->
                                </div><!-- /.sidebar__posts-wrapper sidebar__single -->
                                <div class="sidebar__categories-wrapper sidebar__single wow fadeInRight" data-wow-duration="1500ms">
                                    <h4 class="sidebar__categories-title sidebar__title">Categories</h4><!-- /.sidebar__title -->
                                    <ul class="sidebar__categories list-unstyled">
                                        <li>
                                            <a href="{{ url("blog-details-right") }}">
                                                <span class="sidebar__categories__icon">
                                                    <i class="icon-right-arrow"></i>
                                                </span>
                                                Logistic
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ url("blog-details-right") }}">
                                                <span class="sidebar__categories__icon">
                                                    <i class="icon-right-arrow"></i>
                                                </span>
                                                Warehouse
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ url("blog-details-right") }}">
                                                <span class="sidebar__categories__icon">
                                                    <i class="icon-right-arrow"></i>
                                                </span>
                                                Freight
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ url("blog-details-right") }}">
                                                <span class="sidebar__categories__icon">
                                                    <i class="icon-right-arrow"></i>
                                                </span>
                                                Port Operations
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ url("blog-details-right") }}">
                                                <span class="sidebar__categories__icon">
                                                    <i class="icon-right-arrow"></i>
                                                </span>
                                                Solution
                                            </a>
                                        </li>
                                    </ul><!-- /.sidebar__categories list-unstyled -->
                                </div><!-- /.sidebar__categories-wrapper sidebar__single -->
                                <div class="sidebar__tags-wrapper sidebar__single wow fadeInRight" data-wow-duration="1500ms">
                                    <h4 class="sidebar__tags-title sidebar__title">Tags</h4><!-- /.sidebar__title -->
                                    <div class="sidebar__tags">
                                        <a href="{{ url("blog-details-right") }}" class="transwide-btn">
                                            <span class="transwide-btn__text transwide-btn__text--1">Logistic</span>
                                            <span class="transwide-btn__text transwide-btn__text--2">Logistic</span>
                                        </a>
                                        <a href="{{ url("blog-details-right") }}" class="transwide-btn">
                                            <span class="transwide-btn__text transwide-btn__text--1">Warehouse</span>
                                            <span class="transwide-btn__text transwide-btn__text--2">Warehouse</span>
                                        </a>
                                        <a href="{{ url("blog-details-right") }}" class="transwide-btn">
                                            <span class="transwide-btn__text transwide-btn__text--1">Solution</span>
                                            <span class="transwide-btn__text transwide-btn__text--2">Solution</span>
                                        </a>
                                        <a href="{{ url("blog-details-right") }}" class="transwide-btn">
                                            <span class="transwide-btn__text transwide-btn__text--1">Freight</span>
                                            <span class="transwide-btn__text transwide-btn__text--2">Freight</span>
                                        </a>
                                        <a href="{{ url("blog-details-right") }}" class="transwide-btn">
                                            <span class="transwide-btn__text transwide-btn__text--1">Transport</span>
                                            <span class="transwide-btn__text transwide-btn__text--2">Transport</span>
                                        </a>
                                    </div><!-- /.sidebar__tags -->
                                </div><!-- /.sidebar__tags-wrapper sidebar__single -->
                                <div class="sidebar__comments-wrapper sidebar__single wow fadeInRight" data-wow-duration="1500ms">
                                    <h4 class="sidebar__title">Comments</h4><!-- /.sidebar__title -->
                                    <ul class="sidebar__comments list-unstyled">
                                        <li>
                                            <span class="sidebar__comments__icon">
                                                <i class="icon-bubble-chat"></i>
                                            </span><!-- /.sidebar__comments__icon -->
                                            <h6 class="sidebar__comments__title"><a href="{{ url("blog-details-right") }}">There are maniey free good
                                                    variations lorem ispum is available</a></h6><!-- /.sidebar__comments__title -->
                                        </li>
                                        <li>
                                            <span class="sidebar__comments__icon">
                                                <i class="icon-bubble-chat"></i>
                                            </span><!-- /.sidebar__comments__icon -->
                                            <h6 class="sidebar__comments__title"><a href="{{ url("blog-details-right") }}">I need to pee and then go to
                                                    another meeting we just need</a></h6><!-- /.sidebar__comments__title -->
                                        </li>
                                        <li>
                                            <span class="sidebar__comments__icon">
                                                <i class="icon-bubble-chat"></i>
                                            </span><!-- /.sidebar__comments__icon -->
                                            <h6 class="sidebar__comments__title"><a href="{{ url("blog-details-right") }}">A tentative event rundown is
                                                    attached for your reference</a></h6><!-- /.sidebar__comments__title -->
                                        </li>
                                        <li>
                                            <span class="sidebar__comments__icon">
                                                <i class="icon-bubble-chat"></i>
                                            </span><!-- /.sidebar__comments__icon -->
                                            <h6 class="sidebar__comments__title"><a href="{{ url("blog-details-right") }}">Neque porro est qui dolorem
                                                    ipsum quia quaed inventor</a></h6><!-- /.sidebar__comments__title -->
                                        </li>
                                    </ul><!-- /.sidebar__comments list-unstyled -->
                                </div><!-- /.sidebar__comments-wrapper sidebar__single -->
                            </aside><!-- /.widget-area -->
                        </div><!-- /.sidebar -->
                    </div><!-- /.col-xl-4 col-lg-5 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section>

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
