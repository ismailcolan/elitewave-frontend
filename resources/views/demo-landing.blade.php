
@extends('layouts.layout-landing')
@section('content')

        <section class="hero-section">
            <div class="hero-section__bg" style="background-image: url(assets/images/transwide-landing/hero-bg-1-1.png);">
            </div>
            <!-- /.hero-section__bg -->
            <div class="container">
                <div class="hero-section__content">
                    <a href="{{ url("/") }}" class="hero-section__logo">
                        <img src="{{ asset("/assets/images/transwide-landing/main-logo-1-1.png") }}" width="200" height="54" alt="EliteWave 360">
                    </a>
                    <h1 class="hero-section__title">Creative.
                        Powerful. <br>
                        Customizable.</h1><!-- /.hero-section__title -->
                    <p class="hero-section__text">Building a website with the transwide Laravel <br>
                        Template is super fast and easy.</p><!-- /.hero-section__text -->
                    <a rel="noreferrer" href="{{ url("#") }}" target="_blank" class="transwide-btn">
                        <span class="transwide-btn__text transwide-btn__text--1">Purchase Template</span>
                        <span class="transwide-btn__text transwide-btn__text--2">Purchase Template</span>
                    </a>
                </div><!-- /.hero-section__content -->
            </div><!-- /.container -->
            <div class="hero-section__arrow"></div><!-- /.hero-section__arrow -->
            <div class="hero-section__badge"></div><!-- /.hero-section__badge -->
            <div class="hero-section__images">
                <img src="{{ asset("/assets/images/transwide-landing/hero-img-1-4.png") }}" alt="home four" width="520" height="800" class="wow fadeInRight" data-wow-delay="900ms">
                <img src="{{ asset("/assets/images/transwide-landing/hero-img-1-3.png") }}" alt="home three" width="660" height="600" class="wow fadeInRight" data-wow-delay="600ms">
                <img src="{{ asset("/assets/images/transwide-landing/hero-img-1-2.png") }}" alt="home two" width="800" height="400" class="wow fadeInRight" data-wow-delay="300ms">
                <img src="{{ asset("/assets/images/transwide-landing/hero-img-1-1.png") }}" alt="home one" width="940" height="200" class="wow fadeInRight" data-wow-delay="00ms">
            </div><!-- /.hero-section__images -->
        </section><!-- /.hero-section -->

        <section class="features-two">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-lg-3">
                        <div class="features-two__box">
                            <img src="{{ asset("/assets/images/transwide-landing/feature-2-1.png") }}" width="64" height="52" alt="5000+ Clients Trust Us">
                            <h2 class="features-two__title">
                                20 000+ Clients<br> Trust Us
                            </h2>
                        </div><!-- /.features-two__box -->
                    </div><!-- /.col-md-6 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="features-two__box">
                            <img src="{{ asset("/assets/images/transwide-landing/feature-2-2.png") }}" width="64" height="52" alt="Exentsive Documentation Clean Code">
                            <h2 class="features-two__title">Exentsive Documentation <br> Clean Code</h2>
                        </div><!-- /.features-two__box -->
                    </div><!-- /.col-md-6 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="features-two__box">
                            <img src="{{ asset("/assets/images/transwide-landing/feature-2-3.png") }}" width="64" height="52" alt="Free Lifetime Updates">
                            <h2 class="features-two__title">Free Lifetime <br> Updates</h2>
                        </div><!-- /.features-two__box -->
                    </div><!-- /.col-md-6 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="features-two__box">
                            <img src="{{ asset("/assets/images/transwide-landing/feature-2-4.png") }}" width="64" height="52" alt="Get Professional Support">
                            <h2 class="features-two__title">Get Professional <br> Support</h2>
                        </div><!-- /.features-two__box -->
                    </div><!-- /.col-md-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.features-two -->

        <section class="demos-one">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <div class="demos-one__single">
                            <div class="demos-one__image">
                                <img width="370" height="431" src="{{ asset("/assets/images/transwide-landing/home-1.jpg") }}" alt="Home Page 01">
                                <div class="demos-one__buttons">
                                    <a href="{{ url("/") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Multi Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Multi Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                    <a href="{{ url("index-one-page") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">One Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">One Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                </div><!-- /.demos-one__buttons -->
                            </div><!-- /.demos-one__image -->
                            <div class="demos-one__text">
                                <h3 class="demos-one__text__title">Home Page 01</h3>
                            </div><!-- /.demos-one__text -->
                        </div><!-- /.demos-one__single -->
                    </div><!-- /.col-md-6 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="demos-one__single">
                            <div class="demos-one__image">
                                <img width="370" height="431" src="{{ asset("/assets/images/transwide-landing/home-2.jpg") }}" alt="Home Page 02">
                                <div class="demos-one__buttons">
                                    <a href="{{ url("index-2") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Multi Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Multi Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                    <a href="{{ url("index-2-one-page") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">One Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">One Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                </div><!-- /.demos-one__buttons -->
                            </div><!-- /.demos-one__image -->
                            <div class="demos-one__text">
                                <h3 class="demos-one__text__title">Home Page 02</h3>
                            </div><!-- /.demos-one__text -->
                        </div><!-- /.demos-one__single -->
                    </div><!-- /.col-md-6 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="demos-one__single">
                            <div class="demos-one__image">
                                <img width="370" height="431" src="{{ asset("/assets/images/transwide-landing/home-3.jpg") }}" alt="Home Page 03">
                                <div class="demos-one__buttons">
                                    <a href="{{ url("index-3") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Multi Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Multi Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                    <a href="{{ url("index-3-one-page") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">One Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">One Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                </div><!-- /.demos-one__buttons -->
                            </div><!-- /.demos-one__image -->
                            <div class="demos-one__text">
                                <h3 class="demos-one__text__title">Home Page 03</h3>
                            </div><!-- /.demos-one__text -->
                        </div><!-- /.demos-one__single -->
                    </div><!-- /.col-md-6 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="demos-one__single">
                            <div class="demos-one__image">
                                <img width="370" height="431" src="{{ asset("/assets/images/transwide-landing/home-4.jpg") }}" alt="Home Page 05">
                                <div class="demos-one__buttons">
                                    <a href="{{ url("index-4") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Multi Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Multi Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                    <a href="{{ url("index-4-one-page") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">One Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">One Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                </div><!-- /.demos-one__buttons -->
                            </div><!-- /.demos-one__image -->
                            <div class="demos-one__text">
                                <h3 class="demos-one__text__title">Home Page 04</h3>
                            </div><!-- /.demos-one__text -->
                        </div><!-- /.demos-one__single -->
                    </div><!-- /.col-md-6 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="demos-one__single">
                            <div class="demos-one__image">
                                <img width="370" height="431" src="{{ asset("/assets/images/transwide-landing/home-dark.jpg") }}" alt="Home Dark">
                                <div class="demos-one__buttons">
                                    <a href="{{ url("index-dark") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">View Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">View Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                </div><!-- /.demos-one__buttons -->
                            </div><!-- /.demos-one__image -->
                            <div class="demos-one__text">
                                <h3 class="demos-one__text__title">Home Dark</h3>
                            </div><!-- /.demos-one__text -->
                        </div><!-- /.demos-one__single -->
                    </div><!-- /.col-md-6 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="demos-one__single">
                            <div class="demos-one__image">
                                <img width="370" height="431" src="{{ asset("/assets/images/transwide-landing/home-boxed.jpg") }}" alt="Home Boxed">
                                <div class="demos-one__buttons">
                                    <a href="{{ url("index-boxed") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">View Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">View Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                </div><!-- /.demos-one__buttons -->
                            </div><!-- /.demos-one__image -->
                            <div class="demos-one__text">
                                <h3 class="demos-one__text__title">Home Boxed</h3>
                            </div><!-- /.demos-one__text -->
                        </div><!-- /.demos-one__single -->
                    </div><!-- /.col-md-6 -->
                    <div class="col-md-6 col-lg-4">
                        <div class="demos-one__single">
                            <div class="demos-one__image">
                                <img width="370" height="431" src="{{ asset("/assets/images/transwide-landing/home-rtl.jpg") }}" alt="Home RTL">
                                <div class="demos-one__buttons">
                                    <a href="{{ url("index-rtl#googtrans(en%7car)") }}" class="transwide-btn demo-one__btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">View Page</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">View Page</span>
                                    </a><!-- /.transwide-btn demo-one__btn -->
                                </div><!-- /.demos-one__buttons -->
                            </div><!-- /.demos-one__image -->
                            <div class="demos-one__text">
                                <h3 class="demos-one__text__title">Home RTL</h3>
                            </div><!-- /.demos-one__text -->
                        </div><!-- /.demos-one__single -->
                    </div><!-- /.col-md-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.demos-one -->

        <section class="features-one">
            <div class="container">
                <h2 class="features-one__title">Amazing Features</h2><!-- /.features-one__title -->
                <div class="features-one__grid">
                    <div class="features-one__box" hidden>
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-1.png") }}" alt="Customizer
								Kirki Framework">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Customizer <br>
                            Kirki Framework</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box" hidden>
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-2.png") }}" alt="Elementor Page Builder">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Elementor <br>
                            Page Builder</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-3.png") }}" alt="Woocommerce
								Support">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Shop <br>
                            Support</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-4.png") }}" alt="RTL + LTR
								Support">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">RTL + LTR <br>
                            Support</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box" hidden>
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-5.png") }}" alt="One Click
								Demo Import">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">One Click <br>
                            Demo Import</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-6.png") }}" alt="CSS3
								Animation">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">CSS3 <br>
                            Animation</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-7.png") }}" alt="Bootstrap
								5">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Bootstrap <br>
                            5</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-8.png") }}" alt="Mailchimp">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Mailchimp</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-9.png") }}" alt="Color
							Schemes">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Color <br>
                            Schemes</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-10.png") }}" alt="Google
							Fonts">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Google <br>
                            Fonts</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-11.png") }}" alt="Parallax
							Backgrounds">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Parallax <br>
                            Backgrounds</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-12.png") }}" alt="Fully
							Responsive">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Fully <br>
                            Responsive</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-13.png") }}" alt="W3C
							Validation">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">W3C <br>
                            Validation</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-14.png") }}" alt="Cross
							Browser">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Cross <br>
                            Browser</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-15.png") }}" alt="Speed
							Optimized">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Speed <br>
                            Optimized</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                    <div class="features-one__box">
                        <div class="features-one__box__image">
                            <img width="121" height="121" src="{{ asset("/assets/images/transwide-landing/feature-i-1-16.png") }}" alt="Exentsive
							Documentation">
                        </div><!-- /.features-one__box__image -->
                        <h3 class="features-one__box__title">Exentsive <br>
                            Documentation</h3><!-- /.features-one__box__title -->
                    </div><!-- /.features-one__box -->
                </div><!-- /.features-one__grid -->
            </div><!-- /.container -->
        </section><!-- /.features-one -->

<x-landing-footer />
@endsection