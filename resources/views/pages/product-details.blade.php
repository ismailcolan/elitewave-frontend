@extends('layouts.layout5')
@php
    $title = 'Boss Chair';
    $subtitle = 'Our Shop';
@endphp
@section('title', 'Product Details || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

        <section class="product-details section-space">
            <div class="container">
                <div class="row gutter-y-40">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="product-details__image">
                            <img src="{{ asset("/assets/images/products/product-d-1-1.png") }}" alt="product details">
                        </div><!-- /.product-details__image -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                        <div class="product-details__content">
                            <div class="product-details__top">
                                <h3 class="product-details__name">Boss Chair</h3><!-- /.product-title -->
                                <h4 class="product-details__price">$10.33</h4><!-- /.product-price -->
                            </div>
                            <div class="product-details__review">
                                <div class="transwide-ratings">
                                    <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                    <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                    <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                    <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                    <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                </div><!-- /.transwide-ratings -->
                                <a href="{{ url("product-details") }}">2 customer review</a>
                            </div><!-- /.review-ratings -->
                            <div class="product-details__excerpt">
                                <p class="product-details__excerpt__text">Nam vel lacus eu nisl bibendum accumsan vitae vitae
                                    nibh. Nam nec ers id magna hendrerit sagittis. nullam sed mi non odio feugiat volutpat sit
                                    amet nec elit. maecenas id hendrerit ipsum.</p>
                                <ul class="product-details__excerpt__list list-unstyled">
                                    <li>REF. 305/639</li>
                                    <li>In Stock</li>
                                </ul><!-- /.product-details__excerpt__list -->
                            </div><!-- /.excerp-text -->
                            <div class="product-details__quantity">
                                <h3 class="product-details__quantity__title">Quantity</h3>
                                <div class="quantity-box">
                                    <button type="button" class="quantity-box__btn sub"><i class="fa fa-minus"></i></button>
                                    <input type="number" id="quantity" name="quantity" value="0" class="quantity-box__input">
                                    <button type="button" class="quantity-box__btn add"><i class="fa fa-plus"></i></button>
                                </div>
                            </div><!-- /.quantity -->
                            <div class="product-details__buttons">
                                <a href="{{ url("cart") }}" class="transwide-btn transwide-btn--primary">
                                    <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                                </a><!-- /.transwide-btn -->
                                <a href="{{ url("cart") }}" class="transwide-btn">
                                    <span class="transwide-btn__text transwide-btn__text--1">Add to Wishlist</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Add to Wishlist</span>
                                </a><!-- /.transwide-btn -->
                            </div><!-- /.qty-btn -->
                            <div class="product-details__socials">
                                <h3 class="product-details__socials__title">share with friends</h3>
                                <div class="social-links-two">
                                    <a href="https://www.facebook.com">
                                        <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                        <span class="sr-only">Facebook</span>
                                    </a>
                                    <a href="https://www.x.com">
                                        <i class="fab fa-twitter" aria-hidden="true"></i>
                                        <span class="sr-only">X</span>
                                    </a>
                                    <a href="https://www.pinterest.com/">
                                        <i class="fab fa-pinterest-p" aria-hidden="true"></i>
                                        <span class="sr-only">Pinterest</span>
                                    </a>
                                    <a href="https://www.instagram.com">
                                        <i class="fab fa-instagram" aria-hidden="true"></i>
                                        <span class="sr-only">Instagram</span>
                                    </a>
                                </div><!-- /.social-links-two -->
                            </div><!-- /.product-details__socials -->
                        </div>
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
            <div class="product-details__description-wrapper">
                <div class="container">
                    <div class="product-details__description">
                        <div class="product-details__description__box wow fadeInUp" data-wow-duration="1500ms">
                            <h3 class="product-details__description__title">Description</h3>
                            <p class="product-details__description__text">There are many variations of passages of Lorem Ipsum
                                available, but the majority have suffered alteration in some form, by injected humour, or
                                randomised words which don't look even slightly believable. If you are going to use a passage of
                                Lorem Ipsum. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos
                                himenaeos.</p>
                        </div><!-- /.product-details__description__box -->
                        <ul class="product-details__list list-unstyled wow fadeInUp" data-wow-duration="1500ms">
                            <li>
                                <span class="product-details__list__icon">
                                    <i class="icon-check"></i>
                                </span>
                                Nibh Nam nec eros id magna hendrerit
                            </li>
                            <li>
                                <span class="product-details__list__icon">
                                    <i class="icon-check"></i>
                                </span>
                                Vitae nibh Nam nec eros id magna hendrerit
                            </li>
                            <li>
                                <span class="product-details__list__icon">
                                    <i class="icon-check"></i>
                                </span>
                                Nam nec eros id magna hendrerits
                            </li>
                        </ul><!-- /.product-details__list list-unstyled -->
                        <div class="product-details__description__box wow fadeInUp" data-wow-duration="1500ms">
                            <p class="product-details__description__text">All the Lorem Ipsum generators on the Internet tend to
                                repeat predefined chunks as necessary, making this the first true generator on the Internet. It
                                uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures,
                                to generate Lorem Ipsum which looks reasonable.</p>
                        </div><!-- /.product-details__description__box -->
                    </div><!-- /.product-details__description -->
                </div><!-- /.container -->
            </div><!-- /.product-details__description__wrapper -->
            <div class="container">
                <div class="product-details__comments comments-one">
                    <h3 class="comments-one__title wow fadeInUp" data-wow-duration="1500ms">2 Reviews</h3>
                    <!-- /.comments-one__title -->
                    <ul class="list-unstyled comments-one__list">
                        <li class="comments-one__card wow fadeInUp" data-wow-duration="1500ms">
                            <div class="comments-one__image">
                                <img src="{{ asset("/assets/images/products/product-comment-1-1.jpg") }}" alt="David Shon">
                            </div><!-- /.comments-one__image -->
                            <div class="comments-one__content">
                                <div class="comments-one__top">
                                    <div class="comments-one__left">
                                        <h3 class="comments-one__name">David Shon</h3><!-- /.comments-one__name -->
                                        <p class="comments-one__date">20 Mar, 2024 . 4:00 PM</p>
                                    </div><!-- /.comments-one__left -->
                                    <div class="comments-one__right">
                                        <div class="transwide-ratings">
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                        </div><!-- /.transwide-ratings -->
                                    </div><!-- /.comments-one__right -->
                                </div><!-- /.comments-one__top -->
                                <p class="comments-one__text">Horsehead offer it's about managing expectations, yet guerrilla
                                    marketing. You better eat a reality sandwich before you walk back in that boardroom if you
                                    could do that, that would be great optimize the fireball, and optics, drink the Kool-aid.
                                    This is a no-brainer. Circle back punter, yet data-point, or peel the onion the last person
                                    we talked to said this would be ready, and mumbo jumbo. Blue sky close the loop, and reach
                                    out, yet strategic fit, beef up i dont care.</p><!-- /.comments-one__text -->
                            </div><!-- /.comments-one__content -->
                        </li><!-- /.comments-one__card -->
                        <li class="comments-one__card wow fadeInUp" data-wow-duration="1500ms">
                            <div class="comments-one__image">
                                <img src="{{ asset("/assets/images/products/product-comment-1-2.jpg") }}" alt="Nicolas Shai">
                            </div><!-- /.comments-one__image -->
                            <div class="comments-one__content">
                                <div class="comments-one__top">
                                    <div class="comments-one__left">
                                        <h3 class="comments-one__name">Nicolas Shai</h3><!-- /.comments-one__name -->
                                        <p class="comments-one__date">10 May, 2024 . 9:00 AM</p>
                                    </div><!-- /.comments-one__left -->
                                    <div class="comments-one__right">
                                        <div class="transwide-ratings">
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                            <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                        </div><!-- /.transwide-ratings -->
                                    </div><!-- /.comments-one__right -->
                                </div><!-- /.comments-one__top -->
                                <p class="comments-one__text">We need to harvest synergy effects finance, or let's pressure test
                                    this incentivization, i dont care if you got some copy, why you dont use officeipsumcom or
                                    something like that ?, yet do i have consent to record this meeting, or screw the pooch.
                                    Future-proof usabiltiy, for sorry i was triple muted. That is a good problem to have no need
                                    to talk to users, just base it on the space calculator it is all exactly as i said, but i
                                    don't like it up the flagpole bazooka.</p><!-- /.comments-one__text -->
                            </div><!-- /.comments-one__content -->
                        </li><!-- /.comments-one__card -->
                    </ul><!-- /.list-unstyled comments-one__list -->
                </div><!-- /.product-details__comments comments-one -->
            </div><!-- /.container -->
            <div class="container">
                <div class="product-details__form comments-form">
                    <div class="product-details__form__top wow fadeInUp" data-wow-duration="1500ms">
                        <h3 class="product-details__form__title comments-form__title">Add a Review</h3>
                        <!-- /.comments-form__title -->
                        <div class="product-details__form__ratings">
                            <h5 class="product-details__form__ratings__text">Rate this product</h5>
                            <div class="product-details__ratings">
                                <span class="product-details__ratings__icon"><i class="far fa-star"></i></span>
                                <span class="product-details__ratings__icon"><i class="far fa-star"></i></span>
                                <span class="product-details__ratings__icon"><i class="far fa-star"></i></span>
                                <span class="product-details__ratings__icon"><i class="far fa-star"></i></span>
                                <span class="product-details__ratings__icon"><i class="far fa-star"></i></span>
                            </div><!-- /.product-details__ratings -->
                        </div><!-- /.product-details__form__ratings -->
                    </div><!-- /.product-details__form__top -->
                    <form action="assets/inc/sendemail.php" class="comments-form__form contact-form-validated form-one">
                        <div class="form-one__group">
                            <div class="form-one__control wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                <input type="text" name="name" placeholder="Your Name">
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="50ms">
                                <input type="email" name="email" placeholder="Email Address">
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control form-one__control--full wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                <textarea name="message" placeholder="Write a Message"></textarea>
                            </div><!-- /.form-one__control -->
                            <div class="form-one__control form-one__control--full wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="150ms">
                                <button type="submit" class="transwide-btn">
                                    <span class="transwide-btn__text transwide-btn__text--1">Submit Review</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Submit Review</span>
                                </button><!-- /.transwide-btn -->
                            </div><!-- /.form-one__control -->
                        </div><!-- /.form-one__group -->
                    </form><!-- /.comments-form__form -->
                    <div class="result"></div><!-- /.result -->
                </div><!-- /.comments-form -->
            </div><!-- /.container -->
        </section><!-- /.product-details -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
