@extends('layouts.layout5')
@php
    $title = 'Cart';
    $subtitle = 'Cart';
@endphp
@section('title', 'Cart || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="cart-page section-space">
        <div class="container">
            <div class="row gutter-y-30">
                <div class="col-xl-12">
                    <div class="table-responsive">
                        <table class="table cart-page__table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Sub Total</th>
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="cart-page__table__meta">
                                            <div class="cart-page__table__meta__img">
                                                <img src="{{ asset("/assets/images/products/cart-1-1.png") }}" alt="Organ Meats">
                                            </div>
                                            <h3 class="cart-page__table__meta__title"><a href="{{ url("product-details") }}">Boss
                                                    Chair</a></h3>
                                        </div>
                                    </td>
                                    <td class="cart-page__table__price">$82.00</td>
                                    <td>
                                        <div class="product-details__quantity">
                                            <div class="quantity-box">
                                                <button type="button" class="quantity-box__btn sub"><i class="fa fa-minus"></i></button>
                                                <input type="number" name="quantity" value="0" class="quantity-box__input">
                                                <button type="button" class="quantity-box__btn add"><i class="fa fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="cart-page__table__total">$82.00</td>
                                    <td>
                                        <a href="{{ url("cart") }}" class="cart-page__table__remove"><i class="icon-close"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="cart-page__table__meta">
                                            <div class="cart-page__table__meta__img">
                                                <img src="{{ asset("/assets/images/products/cart-1-2.png") }}" alt="Game Meat">
                                            </div>
                                            <h3 class="cart-page__table__meta__title"><a href="{{ url("product-details") }}">Round
                                                    Chair</a></h3>
                                        </div>
                                    </td>
                                    <td class="cart-page__table__price">$49.00</td>
                                    <td>
                                        <div class="product-details__quantity">
                                            <div class="quantity-box">
                                                <button type="button" class="quantity-box__btn sub"><i class="fa fa-minus"></i></button>
                                                <input type="number" name="quantity" value="0" class="quantity-box__input">
                                                <button type="button" class="quantity-box__btn add"><i class="fa fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="cart-page__table__total">$49.00</td>
                                    <td>
                                        <a href="{{ url("cart") }}" class="cart-page__table__remove"><i class="icon-close"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div><!-- /.col-xl-12 -->
            </div><!-- /.row -->
            <div class="cart-page__bottom">
                <div class="row gutter-y-50">
                    <div class="col-xl-8 col-lg-7">
                        <div class="cart-page__coupone">
                            <form action="#" class="cart-page__coupone__form">
                                <input type="text" placeholder="Enter Cupon Code" class="cart-cupon__coupone__input">
                                <button type="submit" class="cart-page__btn transwide-btn">
                                    <span class="transwide-btn__text transwide-btn__text--1">Apply Coupon</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Apply Coupon</span>
                                </button>
                            </form><!-- /.cart-page__coupone__form -->
                        </div><!-- /.cart-page__coupone -->
                    </div><!-- /.col-xl-8 col-lg-7 -->
                    <div class="col-xl-4 col-lg-5">
                        <div class="cart-page__cart-checkout">
                            <ul class="cart-page__cart-total list-unstyled">
                                <li class="cart-page__cart-total__amount">
                                    <span class="cart-page__cart-total__amount__title">Subtotal</span>
                                    <span class="cart-page__cart-total__amount__text">$999.00</span>
                                </li>
                                <li class="cart-page__cart-total__amount cart-page__cart-total__amount--shipping">
                                    <span class="cart-page__cart-total__amount__title">Shipping</span>
                                    <span class="cart-page__cart-total__amount__text">$00.00</span>
                                </li>
                                <li class="cart-page__cart-total__amount">
                                    <span class="cart-page__cart-total__amount__title">Total</span>
                                    <span class="cart-page__cart-total__amount__text">$999.00</span>
                                </li>
                            </ul>
                            <div class="cart-page__button">
                                <a href="{{ url("cart") }}" class="transwide-btn transwide-btn--black">
                                    <span class="transwide-btn__text transwide-btn__text--1">Update</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Update</span>
                                </a>
                                <a href="{{ url("checkout") }}" class="transwide-btn">
                                    <span class="transwide-btn__text transwide-btn__text--1">Checkout</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Checkout</span>
                                </a>
                            </div><!-- /.cart-page__button -->
                        </div>
                    </div><!-- /.col-xl-4 col-lg-5 -->
                </div><!-- /.row gutter-y-50 -->
            </div><!-- /.cart-page__bottom -->
        </div><!-- /.container -->
    </section><!-- /.cart-page section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
