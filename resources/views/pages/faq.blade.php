@extends('layouts.layout5')
@php
    $title = 'FAQS';
    $subtitle = 'FAQS';
@endphp
@section('title', 'FAQS || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

    <section class="faq-one section-space">
        <div class="container">
            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                <div class="sec-title__top">
                    <h6 class="sec-title__tagline">FAQS</h6><!-- /.sec-title__tagline -->
                    <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="FAQS" class="sec-title__shape">
                </div><!-- /.sec-title__top -->
                <h3 class="sec-title__title">Have Questions in Your <br> Mind? Get the Answers Now</h3><!-- /.sec-title__title -->
            </div><!-- /.sec-title -->
            <div class="row gutter-y-40">
                <div class="col-lg-6">
                    <div class="faq-one__accordion">
                        <div class="faq-accordion transwide-accordion" data-grp-name="transwide-accordion">
                            <div class="accordion wow fadeInUp" data-wow-duration="1500ms">
                                <div class="accordion-title">
                                    <h4>
                                        Is my technology allowed on tech?
                                        <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                    </h4>
                                </div><!-- /.accordion-title -->
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward, a new normal that has evolved from generation X is on.</p>
                                    </div><!-- /.inner -->
                                </div><!-- /.accordion-content -->
                            </div><!-- /.accordion-item -->
                            <div class="accordion active wow fadeInUp" data-wow-duration="1500ms">
                                <div class="accordion-title">
                                    <h4>
                                        How to soft launch your business?
                                        <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                    </h4>
                                </div><!-- /.accordion-title -->
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteradution in some form by injected humour, or randomised words which don't look even slightly believable. If you are going.</p>
                                    </div><!-- /.inner -->
                                </div><!-- /.accordion-content -->
                            </div><!-- /.accordion-item -->
                            <div class="accordion wow fadeInUp" data-wow-duration="1500ms">
                                <div class="accordion-title">
                                    <h4>
                                        How to turn visitors into contributors?
                                        <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                    </h4>
                                </div><!-- /.accordion-title -->
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text</p>
                                    </div><!-- /.inner -->
                                </div><!-- /.accordion-content -->
                            </div><!-- /.accordion-item -->
                            <div class="accordion wow fadeInUp" data-wow-duration="1500ms">
                                <div class="accordion-title">
                                    <h4>
                                        How can I find my solution?
                                        <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                    </h4>
                                </div><!-- /.accordion-title -->
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>Prior to joining company, she spent 20+ years at Inmosys, where he held a wide range of global leadership roles, from services to products, and across operations and.</p>
                                    </div><!-- /.inner -->
                                </div><!-- /.accordion-content -->
                            </div><!-- /.accordion-item -->
                        </div><!-- /.faq-accordion -->
                    </div><!-- /.faq-one__accordion -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="faq-one__content">
                        <img src="{{ asset("/assets/images/resources/faq-1-2.jpg") }}" alt="faq" class="faq-one__image">
                        <div class="faq-one__info">
                            <div class="faq-one__info__logo">
                                <img src="{{ asset("/assets/images/shapes/faq-logo-1-1.png") }}" alt="logo">
                            </div><!-- /.faq-one__info__logo -->
                            <div class="faq-one__info__shape">
                                <img src="{{ asset("/assets/images/shapes/faq-shape-1-1.png") }}" alt="shape">
                            </div><!-- /.faq-one__info__shape -->
                            <div class="faq-one__info__call">
                                <span class="faq-one__info__call__icon">
                                    <i class="icon-phone"></i>
                                </span><!-- /.faq-one__info__call__icon -->
                                <div class="faq-one__info__call__content">
                                    <p class="faq-one__info__call__title">Know More!</p><!-- /.call__title -->
                                    <h4 class="faq-one__info__call__number">
                                        <a href="{{ url("tel:+(303)555-0105") }}">(303) 555-0105</a>
                                    </h4><!-- /.faq-one__info__call__number -->
                                </div><!-- /.faq-one__info__call__content -->
                            </div><!-- /.faq-one__call -->
                        </div><!-- /.faq-one__info -->
                    </div><!-- /.faq-one__content -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row gutter-y-40 -->
        </div><!-- /.container -->
    </section><!-- /.faq-one section-space -->
    <section class="faq-contact">
        <div class="container">
            <div class="faq-contact__grid wow fadeInUp" data-wow-duration="1500ms">
                <div class="faq-contact__left">
                    <div class="faq-contact__info">
                        <div class="faq-contact__info__icon-box">
                            <span class="faq-contact__info__icon">
                                <i class="icon-phone-2"></i>
                            </span>
                        </div><!-- /.faq-contact__info__icon-box -->
                        <div class="faq-contact__info__content">
                            <h3 class="faq-contact__info__title">Still have Questions? Call Now!</h3>
                            <a href="{{ url("tel:+9238008060") }}" class="faq-contact__info__text">+92 3800 8060</a>
                        </div><!-- /.faq-contact__info -->
                    </div><!-- /.faq-contact__info__content -->
                    <img src="{{ asset("/assets/images/shapes/faq-contact-shape-1-1.png") }}" alt="faq" class="faq-contact__shape">
                </div><!-- /.faq-contact__left -->
                <div class="faq-contact__right">
                    <div class="faq-contact__info">
                        <div class="faq-contact__info__icon-box">
                            <span class="faq-contact__info__icon">
                                <i class="icon-email"></i>
                            </span>
                        </div><!-- /.faq-contact__info__icon-box -->
                        <div class="faq-contact__info__content">
                            <h3 class="faq-contact__info__title">Ask the Help Community Write Now!</h3>
                            <a href="{{ url("mailto:needhelp@company.com") }}" class="faq-contact__info__text">needhelp@company.com</a>
                        </div><!-- /.faq-contact__info__content -->
                    </div><!-- /.faq-contact__info -->
                    <img src="{{ asset("/assets/images/shapes/faq-contact-shape-1-1.png") }}" alt="faq" class="faq-contact__shape">
                </div><!-- /.faq-contact__right -->
            </div><!-- /.faq-contact__grid -->
        </div><!-- /.container -->
    </section><!-- /.faq-contact -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
