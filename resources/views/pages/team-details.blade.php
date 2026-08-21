@extends('layouts.layout5')
@php
    $title = 'Team Details';
    $subtitle = 'Team Details';
@endphp
@section('title', 'Team Details || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="team-details section-space">
        <div class="container">
            <div class="row gutter-y-40">
                <div class="col-image wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="team-details__image">
                        <img src="{{ asset("/assets/images/team/team-d-1.jpg") }}" alt="christine eve">
                    </div><!-- /.team-details__image -->
                </div><!-- /.col-image -->
                <div class="col-content wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="team-details__content">
                        <div class="team-details__about">
                            <p class="team-details__designation">Employee</p><!-- /.team-details__designation -->
                            <h3 class="team-details__name">christine eve</h3><!-- /.team-details__name -->
                            <p class="team-details__text">
                                There are many variations of passages of Lorem Ipsum have avagtilable, but the majority suffered alteration in some form, by injected hudfdfmour, or randomised words which don't look.
                            </p><!-- /.team-details__text -->
                        </div><!-- /.team-details__about -->
                        <div class="team-details__text-box">
                            <p class="team-details__text-box__text">
                                The generated Lorem Ipsum is therefore always free from repetition, injected humour.
                            </p><!-- /.team-details__text-box__text -->
                            <img src="{{ asset("/assets/images/shapes/team-details-shape-1-1.png") }}" alt="shape" class="team-details__text-box__shape">
                        </div><!-- /.team-details__text-box -->
                        <ul class="team-details__info list-unstyled">
                            <li>
                                <span class="team-details__info__icon">
                                    <i class="icon-portfolio"></i>
                                </span>
                                <div class="team-details__info__content">
                                    <span class="team-details__info__title">Experience:</span>
                                    <span class="team-details__info__text">23 Years</span>
                                </div>
                            </li>
                            <li>
                                <span class="team-details__info__icon">
                                    <i class="icon-email"></i>
                                </span>
                                <div class="team-details__info__content">
                                    <span class="team-details__info__title">Email:</span>
                                    <a href="{{ url("mailto:demo@gmail.com") }}" class="team-details__info__text team-details__info__text--link">demo@gmail.com</a>
                                </div>
                            </li>
                            <li>
                                <span class="team-details__info__icon">
                                    <i class="icon-phone-2"></i>
                                </span>
                                <div class="team-details__info__content">
                                    <span class="team-details__info__title">Phone:</span>
                                    <a href="{{ url("tel:+(684)555-0102") }}" class="team-details__info__text team-details__info__text--link">+(684) 555-0102</a>
                                </div>
                            </li>
                        </ul><!-- /.team-details__info list-unstyled -->
                        <div class="team-details__skill">
                            <div class="progress-box">
                                <h4 class="progress-box__title">Sea Freight</h4>
                                <div class="progress-box__bar">
                                    <div class="progress-box__bar__inner count-bar" data-percent="80%">
                                        <div class="progress-box__number count-text">80%</div>
                                    </div>
                                </div>
                            </div><!-- /.skills-item -->
                            <div class="progress-box">
                                <h4 class="progress-box__title">Port Operations</h4>
                                <div class="progress-box__bar">
                                    <div class="progress-box__bar__inner count-bar" data-percent="90%">
                                        <div class="progress-box__number count-text">90%</div>
                                    </div>
                                </div>
                            </div><!-- /.skills-item -->
                        </div><!-- /.team-details__skill -->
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
                    </div><!-- /.team-details__content -->
                </div><!-- /.col-content -->
            </div><!-- /.row gutter-y-40 -->
        </div><!-- /.container -->
    </section><!-- /.team-details section-space -->

    <section class="team-education section-space">
        <div class="container">
            <div class="row gutter-y-40">
                <div class="col-lg-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="team-education__content">
                        <h3 class="team-education__sec-title">Certificates & Education</h3><!-- /.team-education__sec-title -->
                        <p class="team-education__sec-text">
                            There are many variations of passages of Lorem Ipsum avagtilable, but the majority have suffered alteration in some form.
                        </p><!-- /.team-education__sec-text -->
                    </div><!-- /.team-education__content -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="team-education__certificate">
                        <img src="{{ asset("/assets/images/team/team-certificate-1-1.png") }}" alt="certificate">
                        <img src="{{ asset("/assets/images/team/team-certificate-1-2.png") }}" alt="certificate">
                        <img src="{{ asset("/assets/images/team/team-certificate-1-3.png") }}" alt="certificate">
                    </div><!-- /.team-education__certificate -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row gutter-y-40 -->
            <div class="team-education__list list-unstyled">
                <div class="team-education__list__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <p class="team-education__year">July 2018</p>
                    <h3 class="team-education__title">Computer science</h3>
                    <p class="team-education__text">Canadian National University</p>
                </div><!-- /.team-education__list__item -->
                <div class="team-education__list__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <p class="team-education__year">April 2019</p>
                    <h3 class="team-education__title">Artist</h3>
                    <p class="team-education__text">Canadian National University</p>
                </div><!-- /.team-education__list__item -->
                <div class="team-education__list__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <p class="team-education__year">May 2020</p>
                    <h3 class="team-education__title">Master Degree</h3>
                    <p class="team-education__text">Canadian National University</p>
                </div><!-- /.team-education__list__item -->
                <div class="team-education__list__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                    <p class="team-education__year">June 2024</p>
                    <h3 class="team-education__title">Ms, Technolgy</h3>
                    <p class="team-education__text">Canadian National University</p>
                </div><!-- /.team-education__list__item -->
            </div><!-- /.team-education__list -->
        </div><!-- /.container -->
    </section><!-- /.team-education section-space -->

    <section class="contact-one section-space">
        <div class="container">
            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                <div class="sec-title__top">
                    <h6 class="sec-title__tagline">How We Work</h6><!-- /.sec-title__tagline -->
                    <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="How We Work" class="sec-title__shape">
                </div><!-- /.sec-title__top -->
                <h3 class="sec-title__title">Feel Free to Write us Anytime</h3><!-- /.sec-title__title -->
            </div><!-- /.sec-title -->
            <div class="contact-one__form wow fadeInUp" data-wow-duration="1500ms">
                <form action="assets/inc/sendemail.php" class="contact-form-validated form-one">
                    <div class="form-one__group">
                        <div class="form-one__control">
                            <input type="text" name="name" placeholder="Your Name">
                        </div><!-- /.form-one__control -->
                        <div class="form-one__control">
                            <input type="email" name="email" placeholder="Email Address">
                        </div><!-- /.form-one__control -->
                        <div class="form-one__control">
                            <input type="tel" name="tel" placeholder="Phone">
                        </div><!-- /.form-one__control -->
                        <div class="form-one__control">
                            <select class="selectpicker" aria-label="Select Country">
                                <option selected>Subject</option>
                                <option value="1">Warehouse</option>
                                <option value="2">Sea Freight</option>
                                <option value="3">Port Operations</option>
                                <option value="4">Logistic</option>
                            </select>
                        </div><!-- /.form-one__control -->
                        <div class="form-one__control form-one__control--full">
                            <textarea name="message" placeholder="Write Message"></textarea>
                        </div><!-- /.form-one__control -->
                        <div class="contact-one__form__btn form-one__control form-one__control--full">
                            <button type="submit" class="transwide-btn">
                                <span class="transwide-btn__text transwide-btn__text--1">Send a Message</span>
                                <span class="transwide-btn__text transwide-btn__text--2">Send a Message</span>
                            </button><!-- /.transwide-btn -->
                        </div><!-- /.form-one__control -->
                    </div><!-- /.form-one__group -->
                </form><!-- /.form-one -->
                <div class="result"></div><!-- /.result -->
            </div><!-- /.contact-one__form -->
        </div><!-- /.container -->
        <img src="{{ asset("/assets/images/shapes/contac-shape-1-1.png") }}" alt="shape" class="contact-one__shape-1">
        <img src="{{ asset("/assets/images/shapes/contac-shape-1-2.png") }}" alt="shape" class="contact-one__shape-2">
    </section><!-- /.contact-one section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
