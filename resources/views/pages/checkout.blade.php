@extends('layouts.layout5')
@php
    $title = 'Checkout';
    $subtitle = 'Checkout';
@endphp
@section('title', 'Checkout || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="checkout-page section-space">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="checkout-page__billing-address">
                        <p class="notice-box">Have a coupon? <a href="{{ url("#") }}">Click here to enter your code</a></p>
                        <h2 class="checkout-page__title">Billing details</h2>
                        <form class="checkout-page__form form-one">
                            <div class="form-one__group">
                                <div class="form-one__control">
                                    <input type="text" name="f-name" id="f-name" placeholder="First Name" class="form-one__input">
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control">
                                    <input type="text" name="l-name" id="l-name" placeholder="Last Name" class="form-one__input">
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control">
                                    <input type="email" name="email" id="email" placeholder="Email Address" class="form-one__input">
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control">
                                    <input type="tel" name="phone" id="phone" placeholder="Phone Number" class="form-one__input">
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control form-one__control--full">
                                    <input type="text" name="company" id="company" placeholder="Company" class="form-one__input">
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control form-one__control--full">
                                    <input type="text" name="address" id="address" placeholder="Address" class="form-one__input">
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control form-one__control--full">
                                    <input type="text" name="apartment" id="apartment" placeholder="Apartment, Unit, etc(optional)" class="form-one__input">
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control">
                                    <input type="text" name="city" id="city" placeholder="Town/City" class="form-one__input">
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control">
                                    <input type="text" name="state" id="state" placeholder="State" class="form-one__input">
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control">
                                    <input type="text" name="zip-code" id="zip-code" placeholder="Zip Code" class="form-one__input">
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control">
                                    <select class="selectpicker" aria-label="Select Country">
                                        <option selected>Select Country</option>
                                        <option value="1">Bangladesh</option>
                                        <option value="2">Canada</option>
                                        <option value="3">England</option>
                                        <option value="4">Australia</option>
                                    </select>
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control form-one__control--full">
                                    <div class="checkout-page__billing-details">
                                        <h2 class="checkout-page__title">Shipping Details</h2>
                                        <div class="checkout-page__check-box">
                                            <input type="checkbox" name="skipper4" id="skipper4" checked="">
                                            <label for="skipper4">Same as Billing Details<span></span></label>
                                        </div>
                                    </div><!-- /.checkout-page__billing-details -->
                                </div><!-- /.form-one__control -->
                            </div><!-- /.form-one__group -->
                        </form><!-- /.checkout-page__form -->
                    </div><!-- /.checkout-page__billing-address -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="checkout-page__additional-information">
                        <h2 class="checkout-page__title">Additional Information</h2>
                        <form class="checkout-page__form form-one">
                            <div class="row gutter-20">
                                <div class="col-12">
                                    <div class="form-one__control">
                                        <textarea name="form-one-message-input" id="form-one-message-input" cols="30" rows="10" placeholder="Write a Message" class="form-one__message form-one__input" spellcheck="false"></textarea>
                                    </div><!-- /.form-one__control -->
                                </div><!-- /.col-12 -->
                            </div><!-- /.row -->
                        </form><!-- /.checkout-page__form -->
                    </div><!-- /.checkout-page__additional-information -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
            <div class="checkout-page__your-order">
                <h2 class="checkout-page__title">Your order</h2>
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <table class="checkout-page__order-table">
                            <thead class="checkout-page__order-table-head">
                                <tr>
                                    <th>Product</th>
                                    <th class="right">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="pro__title">Product Name</td>
                                    <td class="pro__price">$10.33</td>
                                </tr>
                                <tr>
                                    <td class="pro__title">Subtotal</td>
                                    <td class="pro__price">$10.33</td>
                                </tr>
                                <tr>
                                    <td class="pro__title">Shipping</td>
                                    <td class="pro__price">$0.00</td>
                                </tr>
                                <tr>
                                    <td class="pro__title">Total</td>
                                    <td class="pro__price">$20.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="checkout-page__payment">
                            <div class="checkout-page__payment__item checkout-page__payment__item--active">
                                <h3 class="checkout-page__payment__title">Direct bank transfer</h3>
                                <div class="checkout-page__payment__content" style="display: none;">
                                    <p>
                                        Make your payment directly into our bank account. Please use your Order ID as the
                                        payment reference. Your order will not be shipped until the funds have cleared in
                                        our account.
                                    </p>
                                </div><!-- /.checkout__payment__content -->
                            </div><!-- /.checkout__payment__item -->
                            <div class="checkout-page__payment__item">
                                <h3 class="checkout-page__payment__title">Cash on Delivery</h3>
                                <div class="checkout-page__payment__content" style="display: none;">
                                    <p>
                                        Neque porro est qui dolorem ipsum quia quaed inventor veritatis et quasi architecto
                                        beatae vitae dicta sunt explicabo. Aelltes port lacus quis enim var sed efficitur.
                                    </p>
                                </div><!-- /.checkout__payment__content -->
                            </div><!-- /.checkout__payment__item -->
                        </div><!-- /.checkout__payment -->
                        <div class="checkout-page__payment__btn-box">
                            <a href="{{ url("checkout") }}" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Place Your Order</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Place Your Order</span>
                            </a><!-- /.transwide-btn -->
                        </div><!-- /.checkout-page__payment__btn-box -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.checkout-page__your-order -->
        </div><!-- /.container -->
    </section><!-- /.checkout-page -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
