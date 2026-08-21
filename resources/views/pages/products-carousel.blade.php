@extends('layouts.layout5')
@php
    $title = 'Products Carousel';
    $subtitle = 'Our Shop';
@endphp
@section('title', 'Products Carousel || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="product-page section-space">
        <div class="container">
            <div class="product-page__carousel transwide-owl__carousel transwide-owl__carousel--with-shadow transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                    "576": {
                        "items": 2,
                        "margin": 30
                    },
                    "992": {
                        "items": 3,
                        "margin": 30
                    },
                    "1200": {
                        "items": 4,
                        "margin": 30
                    }
                }
            }'>
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-1.png") }}" alt="Boss Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Boss Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$80.00</span>
                                <span class="product__item__price__old">$82.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-2.png") }}" alt="Smart Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Smart Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$75.00</span>
                                <span class="product__item__price__old">$78.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-3.png") }}" alt="Office Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Office Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$30.00</span>
                                <span class="product__item__price__old">$33.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='300ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-4.png") }}" alt="Round Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Round Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$45.00</span>
                                <span class="product__item__price__old">$49.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-5.png") }}" alt="Stool Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Stool Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$29.00</span>
                                <span class="product__item__price__old">$31.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-6.png") }}" alt="Classy Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Classy Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$48.00</span>
                                <span class="product__item__price__old">$50.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-7.png") }}" alt="Sofa Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Sofa Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$78.00</span>
                                <span class="product__item__price__old">$80.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='300ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-8.png") }}" alt="Relax Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Relax Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$65.00</span>
                                <span class="product__item__price__old">$69.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-1.png") }}" alt="Boss Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Boss Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$80.00</span>
                                <span class="product__item__price__old">$82.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-2.png") }}" alt="Smart Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Smart Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$75.00</span>
                                <span class="product__item__price__old">$78.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-3.png") }}" alt="Office Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Office Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$30.00</span>
                                <span class="product__item__price__old">$33.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='300ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-4.png") }}" alt="Round Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Round Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$45.00</span>
                                <span class="product__item__price__old">$49.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-5.png") }}" alt="Stool Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Stool Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$29.00</span>
                                <span class="product__item__price__old">$31.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-6.png") }}" alt="Classy Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Classy Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$48.00</span>
                                <span class="product__item__price__old">$50.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-7.png") }}" alt="Sofa Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Sofa Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$78.00</span>
                                <span class="product__item__price__old">$80.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='300ms'>
                        <div class="product__item__image">
                            <img src="{{ asset("/assets/images/products/product-1-8.png") }}" alt="Relax Chair">
                            <div class="product__item__btn-group">
                                <a href="{{ url("cart") }}"><i class="icon-heart"></i></a>
                                <a href="{{ url("product-details") }}"><i class="icon-eye"></i></a>
                                <a href="{{ url("checkout") }}"><i class="icon-loop"></i></a>
                            </div><!-- /.product-btn-group -->
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <h4 class="product__item__title"><a href="{{ url("product-details") }}">Relax Chair</a></h4><!-- /.product-title -->
                            <p class="product__item__price">
                                <span>$65.00</span>
                                <span class="product__item__price__old">$69.00</span>
                            </p><!-- /.product-price -->
                            <div class="transwide-ratings">
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                            </div><!-- /.transwide-ratings -->
                            <a href="{{ url("cart") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Add to Cart</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Add to Cart</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.item -->
            </div><!-- /.product-page_carousel -->
        </div><!-- /.container -->
    </section><!-- /.product-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
