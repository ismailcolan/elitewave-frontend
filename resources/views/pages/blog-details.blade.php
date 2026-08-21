@extends('layouts.layout5')
@php
    $title = 'Blog Details ';
    $subtitle = 'Our blog';
@endphp
@section('title', 'Blog Details  || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

        <section class="blog-details-page section-space">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="blog-details">
                            <div class="blog-card-five">
                                <div class="blog-card-five__image wow fadeInUp" data-wow-duration="1500ms">
                                    <img src="{{ asset("/assets/images/blog/blog-d-1-1.jpg") }}" alt="10 Simple Practices that Will Help You Get 1%">
                                    <div class="blog-card-five__date">
                                        <span class="blog-card-five__date__day">30</span>
                                        <span class="blog-card-five__date__month">June</span>
                                    </div><!-- /.blog-card-five__date -->
                                </div><!-- /.blog-card-five__image -->
                                <div class="blog-card-five__content wow fadeInUp" data-wow-duration="1500ms">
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
                                    <h3 class="blog-card-five__title">10 Simple Practices that Will Help You Get 1%</h3><!-- /.blog-card-five__title -->
                                    <div class="blog-card-five__description">
                                        <p class="blog-card-five__text">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteradution in some form by injected humour, or randomised words which don't look even slightly believable. If you are going There are many variations of passages of lorem Ipsum available, but the majority have suffered alteradution in some form by injected humour, or randomised words which don't look even slightly believable. If you are going.</p>
                                        <p class="blog-card-five__text">Ultimate measure of success you gotta smoke test your hypothesis, nor hire the best slow-walk our commitment. Lean into that problem . Tiger team ultimate measure of success. Let's not solutionize this right now parking lot it low-hanging fruit.</p>
                                    </div><!-- /.blog-card-five__description -->
                                </div><!-- /.blog-card-five__content -->
                            </div><!-- /.blog-card-five -->
                            <div class="blog-details__meta">
                                <div class="blog-details__post wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                    <h4 class="blog-details__meta__title">Post In:</h4><!-- /.blog-details__meta__title -->
                                    <div class="blog-details__post__box">
                                        <a href="{{ url("blog-details-right") }}" class="transwide-btn">
                                            <span class="transwide-btn__text transwide-btn__text--1">Logistic</span>
                                            <span class="transwide-btn__text transwide-btn__text--2">Logistic</span>
                                        </a>
                                        <a href="{{ url("blog-details-right") }}" class="transwide-btn">
                                            <span class="transwide-btn__text transwide-btn__text--1">Transport</span>
                                            <span class="transwide-btn__text transwide-btn__text--2">Transport</span>
                                        </a>
                                    </div><!-- /.blog-details__tag__box-->
                                </div><!-- /.blog-details__post -->
                                <div class="blog-details__tags wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                    <h4 class="blog-details__meta__title">Tags:</h4><!-- /.blog-details__meta__title -->
                                    <div class="blog-details__tags__box">
                                        <a href="{{ url("blog-details-right") }}" class="blog-details__tags__btn">Warehouse</a>
                                        <a href="{{ url("blog-details-right") }}" class="blog-details__tags__btn">Freight</a>
                                    </div><!--blog-details__tags__box -->
                                </div><!-- /.blog-details__tags -->
                            </div><!-- /.blog-details__meta -->
                            <div class="comments-one">
                                <h3 class="comments-one__title wow fadeInUp" data-wow-duration="1500ms">Comments (2)</h3><!-- /.comments-one__title -->
                                <ul class="list-unstyled comments-one__list">
                                    <li class="comments-one__card wow fadeInUp" data-wow-duration="1500ms">
                                        <div class="comments-one__image">
                                            <img src="{{ asset("/assets/images/blog/blog-comment-1-1.jpg") }}" alt="David Shon">
                                        </div><!-- /.comments-one__image -->
                                        <div class="comments-one__content">
                                            <h3 class="comments-one__name">David Shon</h3><!-- /.comments-one__name -->
                                            <p class="comments-one__text">Nam vel lacus eu nisl bibendum accumsan vitae vitae nibh. Nam nec eros id magna hendrerit sagittis. Nullam sed mi non odio feugiat volutpat sit amet nec elit.Nisl bibendum accumsan vitae vitae.</p><!-- /.comments-one__text -->
                                            <button type="button" class="comments-one__reply transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Reply</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Reply</span>
                                            </button><!-- /.comments-one__reply -->
                                        </div><!-- /.comments-one__content -->
                                    </li><!-- /.comments-one__card -->
                                    <li class="comments-one__card wow fadeInUp" data-wow-duration="1500ms">
                                        <div class="comments-one__image">
                                            <img src="{{ asset("/assets/images/blog/blog-comment-1-2.jpg") }}" alt="Jhon Watchson">
                                        </div><!-- /.comments-one__image -->
                                        <div class="comments-one__content">
                                            <h3 class="comments-one__name">Jhon Watchson</h3><!-- /.comments-one__name -->
                                            <p class="comments-one__text">Tbrand terrorists keep it lean mumbo jumbo, but turn the ship, for accountable talk digitalize productize. Make it look like digital this is meaningless, or we've bootstrapped the model.</p><!-- /.comments-one__text -->
                                            <button type="button" class="comments-one__reply transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Reply</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Reply</span>
                                            </button><!-- /.comments-one__reply -->
                                        </div><!-- /.comments-one__content -->
                                    </li><!-- /.comments-one__card -->
                                </ul><!-- /.list-unstyled comments-one__list -->
                            </div><!-- /.comments-one -->
                            <div class="blog-details__form comments-form wow fadeInUp" data-wow-duration="1500ms">
                                <h3 class="blog-details__form__title comments-form__title wow fadeInUp" data-wow-duration="1500ms">Leave a Comment</h3><!-- /.blog-details__form__title -->
                                <form action="assets/inc/sendemail.php" class="blog-details__form__form contact-form-validated form-one">
                                    <div class="form-one__group">
                                        <div class="form-one__control wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                            <input type="text" name="name" placeholder="Your Name">
                                        </div><!-- /.form-one__control -->
                                        <div class="form-one__control wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="20ms">
                                            <input type="email" name="email" placeholder="Email Address">
                                        </div><!-- /.form-one__control -->
                                        <div class="form-one__control form-one__control--full wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="40ms">
                                            <textarea name="message" placeholder="Write Message"></textarea>
                                        </div><!-- /.form-one__control -->
                                        <div class="form-one__control form-one__control--full wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="60ms">
                                            <button type="submit" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Submit a Comment</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Submit a Comment</span>
                                            </button><!-- /.transwide-btn -->
                                        </div><!-- /.form-one__control -->
                                    </div><!-- /.form-one__group -->
                                </form><!-- /.blog-details__form__form -->
                                <div class="result"></div><!-- /.result -->
                            </div><!-- /.blog-details__form -->
                        </div><!-- /.blog-details -->
                    </div><!-- /.col-lg-8 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.blog-details-page -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
