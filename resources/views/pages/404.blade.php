@extends('layouts.layout5')
@php
    $title = '404 Error';
    $subtitle = '404 Error';
@endphp
@section('title', '404 Error || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

        <section class="error-404 section-space">
            <div class="container">
                <div class="error-404__content">
                    <img src="{{ asset("/assets/images/shapes/error-404-1-1.png") }}" alt="error 404" class="error-404__image">
                    <h3 class="error-404__title wow fadeInUp" data-wow-duration="1500ms">Oops! Page not Found</h3><!-- /.error-404__title -->
                    <p class="error-404__text wow fadeInUp" data-wow-duration="1500ms">The page you are looking for is not exist.</p><!-- /.error-404__text -->
                    <form action="#" class="error-404__search wow fadeInUp" data-wow-duration="1500ms">
                        <input type="text" id="error-search" placeholder="Type Here" />
                        <button type="submit" aria-label="search submit" class="error-404__search__btn">
                            <i class="icon-search"></i>
                        </button>
                    </form><!-- /.error-404__search -->
                    <div class="error-404__btns wow fadeInUp" data-wow-duration="1500ms">
                        <a href="{{ url("/") }}" class="error-404__btn transwide-btn">
                            <span class="transwide-btn__text transwide-btn__text--1">Back to Home</span>
                            <span class="transwide-btn__text transwide-btn__text--2">Back to Home</span>
                        </a><!-- /.transwide-btn -->
                    </div><!-- /.error-404__btn -->
                </div><!-- /.error-404__content -->
            </div><!-- /.container -->
        </section><!-- /.error-404 section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
