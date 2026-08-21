        <footer class="main-footer main-footer--two section-space-top">
            <div class="main-footer__bg" style="background-image: url(assets/images/shapes/footer-bg-shape-2-1.png);"></div><!-- /.main-footer__bg -->
            <div class="main-footer__top">
                <div class="container">
                    <div class="row gutter-y-40">
                        <div class="col-xl-4 col-lg-6 col-md-12 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                            <div class="footer-widget footer-widget--about">
                                <div class="footer-widget__logo logo-retina">
                                    <a href="{{ url("/") }}">
                                        <img src="{{ asset("/assets/images/elite-light1-3.png") }}" alt="EliteWave 360" width="149">
                                    </a>
                                </div><!-- /.footer-widget__logo -->
                                <p class="footer-widget__about-text">
                                    There are many variations of passages of Lorem Ip available, but.
                                </p><!-- /.footer-widget__about-text -->
                                {{-- Success & Error Messages --}}
                                @if(session('success'))
                                    <div class="alert alert-success mt-2">{{ session('success') }}</div>
                                @endif

                                @if(session('error'))
                                    <div class="alert alert-danger mt-2">{{ session('error') }}</div>
                                @endif

                                @if($errors->has('email'))
                                    <div class="alert alert-danger mt-2">{{ $errors->first('email') }}</div>
                                @endif
                                <form action="{{ route('newsletter') }}" method="POST" class="footer-widget__newsletter">
                                    @csrf
                                    <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required  class="footer-widget__newsletter__input">
                                    <button type="submit" class="transwide-btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Submit</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Submit</span>
                                    </button>
                                </form><!-- /.footer-widget__newsletter mc-form -->
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-xl-4 col-lg-6 col-md-12 -->
                        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                            <div class="footer-widget footer-widget--links footer-widget--links-1">
                                <h2 class="footer-widget__title">Links</h2><!-- /.footer-widget__title -->
                                <ul class="list-unstyled footer-widget__links">
                                    <li><a href="{{ url("about") }}">About</a></li>
                                    <li><a href="{{ url("about") }}">Our Mission</a></li>
                                    <li><a href="{{ url("team") }}">Meet our team</a></li>
                                    <li><a href="{{ url("projects") }}">Our Project</a></li>
                                    <li><a href="{{ url("contact") }}">Contact</a></li>
                                </ul><!-- /.list-unstyled footer-widget__links -->
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-xl-2 col-lg-3 col-md-4 col-sm-6 -->
                        <div class="col-xl-1 d-none d-xl-block">
                            <div class="footer-widget footer-widget--border"></div><!-- /.footer-widget -->
                        </div><!-- /.col-xl-1 -->
                        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                            <div class="footer-widget footer-widget--links footer-widget--links-2">
                                <h2 class="footer-widget__title">Explore</h2><!-- /.footer-widget__title -->
                                <ul class="list-unstyled footer-widget__links">
                                    <li><a href="{{ url("pricing") }}">What We Offer</a></li>
                                    <li><a href="{{ url("about") }}">Our Story</a></li>
                                    <li><a href="{{ url("blog-grid-right") }}">Latest News</a></li>
                                    <li><a href="{{ url("contact") }}">Help Center</a></li>
                                </ul><!-- /.list-unstyled footer-widget__links -->
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-xl-2 col-lg-3 col-md-4 col-sm-6 -->
                        <div class="col-xl-3 col-lg-4 col-md-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                            <div class="footer-widget footer-widget--contact">
                                <h2 class="footer-widget__title">Contact</h2><!-- /.footer-widget__title -->
                                <ul class="footer-widget__contact list-unstyled">
                                    <li>
                                        <span class="footer-widget__contact__icon">
                                            <i class="icon-phone-2"></i>
                                        </span><!-- /.footer-widget-icon -->
                                        <div class="footer-widget__contact__content">
                                            <h3 class="footer-widget__contact__text"><a href="{{ url("tel:+9238008060") }}">+92 3800 8060</a></h3>
                                            <h3 class="footer-widget__contact__text"><a href="{{ url("tel:+219555-0114") }}">+21 9555-0114</a></h3>
                                        </div><!-- /.footer-widget-content -->
                                    </li>
                                    <li>
                                        <span class="footer-widget__contact__icon">
                                            <i class="icon-glove"></i>
                                        </span><!-- /.footer-widget-icon -->
                                        <div class="footer-widget__contact__content">
                                            <h3 class="footer-widget__contact__text"><a href="{{ url("mailto:mitc@example.com") }}">mitc@example.com</a></h3>
                                            <h3 class="footer-widget__contact__text"><a href="https://themeforest.net/">www.website.com</a></h3>
                                        </div><!-- /.footer-widget-content -->
                                    </li>
                                    <li>
                                        <span class="footer-widget__contact__icon">
                                            <i class="icon-location"></i>
                                        </span><!-- /.footer-widget-icon -->
                                        <div class="footer-widget__contact__content">
                                            <h3 class="footer-widget__contact__text"><a href="https://www.google.com/maps">6391 Elgin St. Delaware <br> New York. USA</a></h3>
                                        </div><!-- /.footer-widget-content -->
                                    </li>
                                </ul><!-- /.footer-widget__contact -->
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-xl-3 col-lg-4 col-md-4 -->
                    </div><!-- /.row gutter-y-40 -->
                    <div class="main-footer__instagram wow fadeInUp" data-wow-duration="1500ms">
                        <div class="main-footer__instagram__grid">
                            <div class="main-footer__instagram__image">
                                <img src="{{ asset("/assets/images/gallery/gallery-instagram-1-1.jpg") }}" alt="instagram">
                                <a href="https://www.instagram.com" class="main-footer__instagram__overlay"></a>
                            </div><!-- /.main-footer__instagram__image -->
                            <div class="main-footer__instagram__image">
                                <img src="{{ asset("/assets/images/gallery/gallery-instagram-1-2.jpg") }}" alt="instagram">
                                <a href="https://www.instagram.com" class="main-footer__instagram__overlay"></a>
                            </div><!-- /.main-footer__instagram__image -->
                            <div class="main-footer__instagram__image">
                                <img src="{{ asset("/assets/images/gallery/gallery-instagram-1-3.jpg") }}" alt="instagram">
                                <a href="https://www.instagram.com" class="main-footer__instagram__overlay"></a>
                            </div><!-- /.main-footer__instagram__image -->
                            <div class="main-footer__instagram__image">
                                <img src="{{ asset("/assets/images/gallery/gallery-instagram-1-4.jpg") }}" alt="instagram">
                                <a href="https://www.instagram.com" class="main-footer__instagram__overlay"></a>
                            </div><!-- /.main-footer__instagram__image -->
                        </div><!-- /.main-footer__instagram__grid -->
                    </div><!-- /.main-footer__instagram -->
                </div><!-- /.container -->
            </div><!-- /.main-footer__top -->
            <div class="main-footer__bottom">
                <div class="container">
                    <div class="main-footer__bottom__inner">
                        <div class="social-links">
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
                        </div><!-- /.social-links -->
                        <p class="main-footer__copyright">
                            &copy; Copyright <span class="dynamic-year"></span> by EliteWave 360.
                        </p>
                    </div><!-- /.main-footer__inner -->
                </div><!-- /.container -->
            </div><!-- /.main-footer__bottom -->
        </footer><!-- /.main-footer -->

</div><!-- /.page-wrapper -->