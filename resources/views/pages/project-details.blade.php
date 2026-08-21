@extends('layouts.layout5')
@php
    $title = 'Project Details';
    $subtitle = 'Project Details';
@endphp
@section('title', 'Project Details || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')

        <section class="project-details section-space">
            <div class="container">
                <div class="row gutter-y-30">
                    <div class="col-12 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="project-details__top">
                            <div class="project-details__title-box">
                                <h3 class="project-details__title">Logistics Cargo</h3>
                                <p class="project-details__category">Logistics</p><!-- /.project-details__category -->
                            </div><!-- /.project-details__title-box -->
                            <p class="project-details__date">13 Dec 2025</p><!-- /.project-details__date -->
                        </div><!-- /.project-details__top -->
                    </div><!-- /.col-12 -->
                    <div class="col-12 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="project-details__image">
                            <img src="{{ asset("/assets/images/projects/project-d-1-1.jpg") }}" alt="project details">
                        </div><!-- /.project-details__image -->
                    </div><!-- /.col-12 -->
                    <div class="col-lg-8">
                        <div class="project-details__content">
                            <div class="project-details__text-box">
                                <p class="project-details__text wow fadeInUp" data-wow-duration="1500ms">
                                    Nam vel lacus eu nisl bibendum accumsan vitae vitae nibh. Nam nec eros id magna hendrerit sagittis. Nullam sed mi non odio feugiat volutpat sit amet nec elit. Maecenas id hendrerit ipsum. Sed eget auctor metus, ac dapibus dolor. Nam vel lacus eu nisl bibendum accumsan vitae vitae nibh.
                                </p><!-- /.project-details__text -->
                                <p class="project-details__text project-details__text--base wow fadeInUp" data-wow-duration="1500ms">
                                    Please advise soonest cloud strategy the last person we talked to said this would be ready what are the expectations.
                                </p><!-- /.project-details__text -->
                                <p class="project-details__text wow fadeInUp" data-wow-duration="1500ms">
                                    Low engagement my supervisor didn't like the latest revision you gave me can you switch back to the first revision? define the underlying principles that drive decisions and strategy for your design language. Mumbo jumbo meeting assassin powerPointless, for weâ€™re starting to formalize flexible opinions around our foundations land it in region. Work lift and shift, so we need to socialize the comms with the wider stakeholder community.
                                </p><!-- /.project-details__text -->
                                <p class="project-details__text wow fadeInUp" data-wow-duration="1500ms">
                                    Talk to the slides feed the algorithm, so shoot me an email, so if you want to motivate these clowns, try less carrot and more stick clear blue water knowledge process outsourcing. Spinning our wheels streamline, and move the needle, nor lose client to 10:00 meeting nor product management breakout fastworks, so at the end of the day, organic growth. Cross pollination across our domains cross pollination across our domains.
                                </p><!-- /.project-details__text -->
                            </div><!-- /.project-details__text-box -->
                            <h3 class="project-details__title  wow fadeInUp" data-wow-duration="1500ms">Project Challenges</h3><!-- /.project-details__title -->
                            <ul class="project-details__list list-unstyled wow fadeInUp" data-wow-duration="1500ms">
                                <li>
                                    <span class="project-details__list__icon"><i class="icon-check"></i></span>
                                    Many variations of passages ipsum
                                </li>
                                <li>
                                    <span class="project-details__list__icon"><i class="icon-check"></i></span>
                                    Many variations of passages of lorem
                                </li>
                                <li>
                                    <span class="project-details__list__icon"><i class="icon-check"></i></span>
                                    Expert many variations teacher
                                </li>
                            </ul><!-- /project-details__list -->
                            <p class="project-details__text wow fadeInUp" data-wow-duration="1500ms">
                                This is not the hill i want to die on bells and whistles are we in agreeance. Form without content style without meaning game plan create spaces to explore whatâ€™s next. Hit the ground running value prop it is all exactly as i said, but i don't like it can.
                            </p><!-- /.project-details__text -->
                        </div><!-- /.project-details__content -->
                    </div><!-- /.col-lg-8 -->
                    <div class="col-lg-4 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="project-details__info">
                            <div class="project-details__info__inner">
                                <div class="project-details__info__item">
                                    <span class="project-details__info__title">Service:</span>
                                    <p class="project-details__info__text">Logistics Cargo</p>
                                </div><!-- /.project-details__info__item -->
                                <div class="project-details__info__item">
                                    <span class="project-details__info__title">Client:</span>
                                    <p class="project-details__info__text">Mike Hardson</p>
                                </div><!-- /.project-details__info__item -->
                                <div class="project-details__info__item">
                                    <span class="project-details__info__title"></span>
                                    <p class="project-details__info__text"></p>
                                </div><!-- /.project-details__info__item -->
                                <div class="project-details__info__item">
                                    <span class="project-details__info__title">Location:</span>
                                    <p class="project-details__info__text">Broklyn, New York</p>
                                </div><!-- /.project-details__info__item -->
                            </div><!-- /.project-details__info__inner -->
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
                        </div><!-- /.project-details__info -->
                    </div><!-- /.col-lg-4 -->
                    <div class="col-12 wow fadeInUp" data-wow-duration="1500ms">
                        <div class="project-details__pagination">
                            <div class="project-details__pagination__prev">
                                <a href="{{ url("project-details") }}" class="project-details__pagination__btn">
                                    <span class="project-details__pagination__icon"><i class="icon-left-arrow"></i></span>
                                </a><!-- /.project-details__pagination__btn -->
                                <a href="{{ url("project-details") }}" class="project-details__pagination__text">Prev Project</a>
                            </div><!-- /.pagination-box__prev -->
                            <div class="project-details__pagination__next">
                                <a href="{{ url("project-details") }}" class="project-details__pagination__text">Next Project</a>
                                <a href="{{ url("project-details") }}" class="project-details__pagination__btn">
                                    <span class="project-details__pagination__icon"><i class="icon-right-arrow"></i></span>
                                </a><!-- /.project-details__pagination__btn -->
                            </div><!-- /.project-details__pagination__next -->
                        </div><!-- /.project-details__pagination -->
                    </div><!-- /.col-12 -->
                </div><!-- /.row gutter-y-30 -->
            </div><!-- /.container -->
        </section><!-- /.project-details section-space -->

        <section class="projects-one section-space-bottom">
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Latest Project</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="Latest Project" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">Our Recently Completed <br> Latest Projects</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="projects-one__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                        "768": {
                            "items": 2,
                            "margin": 30
                        },
                        "992": {
                            "items": 3,
                            "margin": 30
                        },
                        "1400": {
                            "items": 4,
                            "dots": false,
                            "margin": 30
                        }
                    }
                }'>
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-1.jpg") }}" alt="Global Cargo">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Shipping</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Global Cargo</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-2.jpg") }}" alt="Logistics Cargo">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Logistics</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Logistics Cargo</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-3.jpg") }}" alt="Industrial Worker">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Warehouse</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Industrial Worker</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-4.jpg") }}" alt="Ocean Freight">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Maritime</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Ocean Freight</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-5.jpg") }}" alt="Container Handling">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Port</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Container Handling</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-6.jpg") }}" alt="Trucking Logistics">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Freight</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Trucking Logistics</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-1.jpg") }}" alt="Global Cargo">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Shipping</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Global Cargo</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-2.jpg") }}" alt="Logistics Cargo">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Logistics</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Logistics Cargo</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-3.jpg") }}" alt="Industrial Worker">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Warehouse</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Industrial Worker</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-4.jpg") }}" alt="Ocean Freight">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Maritime</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Ocean Freight</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-5.jpg") }}" alt="Container Handling">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Port</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Container Handling</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="project-card">
                            <div class="project-card__image">
                                <img src="{{ asset("/assets/images/projects/project-1-6.jpg") }}" alt="Trucking Logistics">
                            </div><!-- /.project-card__image -->
                            <div class="project-card__overlay">
                                <a href="{{ url("project-details") }}" class="project-card__btn">
                                    <span class="project-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.project-card__btn -->
                            </div><!-- /.project-card__overlay -->
                            <div class="project-card__content">
                                <div class="project-card__content__inner">
                                    <p class="project-card__category">Freight</p>
                                    <h3 class="project-card__title">
                                        <a href="{{ url("project-details") }}">Trucking Logistics</a>
                                    </h3>
                                </div><!-- /.project-card__content__inner -->
                            </div><!-- /.project-card__content -->
                        </div><!-- /.project-card -->
                    </div><!-- /.item -->
                </div><!-- /.projects-one__carousel -->
            </div><!-- /.container -->
        </section><!-- /.projects-one section-space-bottom -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
