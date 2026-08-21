    <footer class="main-footer main-footer--three section-space-top">
        <div class="main-footer__bg" style="background-image: url(assets/images/backgrounds/footer-bg-2-1.jpg);"></div><!-- /.main-footer__bg -->
        <div class="main-footer__top">
            <div class="container">
                <div class="row gutter-y-40">
                    <div class="col-xl-4 col-lg-4 col-md-7 col-sm-9 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="footer-widget footer-widget--about">
                            <div class="footer-widget__about-bg" style="background-image: url(assets/images/resources/footer-2-1.jpg);"></div>
                            <div class="footer-widget__about-inner">
                                <h2 class="footer-widget__about-title">Let’s <br> Join Us</h2><!-- /.footer-widget__about-title -->
                                <p class="footer-widget__about-text">
                                    There are many variations of passages of Lorem Ip available, but the majority.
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
                                        <button type="submit" class="footer-widget__newsletter__btn">
                                            <span class="footer-widget__newsletter__icon"><i class="icon-right-arrow-up"></i></span>
                                        </button>
                                    </form><!-- /.footer-widget__newsletter mc-form -->
                            </div><!-- /.footer-widget__about-inner -->
                            <img src="{{ asset("/assets/images/shapes/footer-shape-1-1.png") }}" alt="shape" class="footer-widget__about-shape">
                        </div><!-- /.footer-widget -->
                    </div><!-- /.col-xl-4 col-lg-4 col-md-7 col-sm-9 -->
                    <div class="col-xl-8 col-lg-8">
                        <div class="main-footer__right">
                            <div class="row gutter-y-40">
                                <div class="col-xl-4 col-lg-3 col-md-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                    <div class="footer-widget footer-widget--links">
                                        <h2 class="footer-widget__title">Links</h2><!-- /.footer-widget__title -->
                                        <ul class="list-unstyled footer-widget__links">
                                            <li><a href="{{ url("about") }}">About</a></li>
                                            <li><a href="{{ url("about") }}">Our Mission</a></li>
                                            <li><a href="{{ url("team") }}">Meet our team</a></li>
                                            <li><a href="{{ url("projects") }}">Our Project</a></li>
                                            <li><a href="{{ url("contact") }}">Contact</a></li>
                                        </ul><!-- /.list-unstyled footer-widget__links -->
                                    </div><!-- /.footer-widget -->
                                </div><!-- /.col-xl-4 col-lg-3 col-md-3 col-sm-6 -->
                                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                    <div class="footer-widget footer-widget--links">
                                        <h2 class="footer-widget__title">Explore</h2><!-- /.footer-widget__title -->
                                        <ul class="list-unstyled footer-widget__links">
                                            <li><a href="{{ url("pricing") }}">What We Offer</a></li>
                                            <li><a href="{{ url("about") }}">Our Story</a></li>
                                            <li><a href="{{ url("blog-grid-right") }}">Latest News</a></li>
                                            <li><a href="{{ url("contact") }}">Help Center</a></li>
                                        </ul><!-- /.list-unstyled footer-widget__links -->
                                    </div><!-- /.footer-widget -->
                                </div><!-- /.col-xl-3 col-lg-3 col-md-3 col-sm-6 -->
                                <div class="col-xl-5 col-lg-6 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                    <div class="footer-widget footer-widget--blog">
                                        <h2 class="footer-widget__title">Latest Post</h2><!-- /.footer-widget__title -->
                                        <div class="footer-widget__blog">
                                            <div class="footer-widget__blog__item">
                                                <img src="{{ asset("/assets/images/blog/blog-footer-1-1.jpg") }}" alt="blog" class="footer-widget__blog__image">
                                                <h3 class="footer-widget__blog__title">
                                                    <a href="{{ url("blog-details-right") }}">10 Simple Practices that Will Help You Get 1%</a>
                                                </h3><!-- /.footer-widget__blog__title -->
                                            </div><!-- /.footer-widget__blog__item -->
                                            <div class="footer-widget__blog__item">
                                                <img src="{{ asset("/assets/images/blog/blog-footer-1-2.jpg") }}" alt="blog" class="footer-widget__blog__image">
                                                <h3 class="footer-widget__blog__title">
                                                    <a href="{{ url("blog-details-right") }}">10 Simple Practices that Will Help You Get 1%</a>
                                                </h3><!-- /.footer-widget__blog__title -->
                                            </div><!-- /.footer-widget__blog__item -->
                                        </div><!-- /.footer-widget__blog -->
                                    </div><!-- /.footer-widget -->
                                </div><!-- /.col-xl-5 col-lg-6 col-md-6 -->
                                <div class="col-12">
                                    <div class="footer-widget footer-widget--info">
                                        <ul class="footer-widget__info list-unstyled wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                            <li>
                                                <span class="footer-widget__info__icon"><i class="icon-phone-2"></i></span>
                                                <a href="{{ url("tel:(303)555-0105") }}">(303) 555-0105</a>
                                            </li>
                                            <li>
                                                <span class="footer-widget__info__icon"><i class="icon-email"></i></span>
                                                <a href="{{ url("mailto:michael.mitc@example.com") }}">michael.mitc@example.com</a>
                                            </li>
                                            <li>
                                                <span class="footer-widget__info__icon"><i class="icon-location"></i></span>
                                                <a href="https://www.google.com/maps">6391 Elgin St. Delaware New York. USA</a>
                                            </li>
                                        </ul><!-- /.footer-widget__info -->
                                        <div class="social-links wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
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
                                    </div><!-- /.footer-widget -->
                                </div><!-- /.col-12 -->
                            </div><!-- /.row gutter-y-40 -->
                        </div><!-- /.main-footer__right -->
                    </div><!-- /.col-xl-8 col-lg-8 -->
                </div><!-- /.row gutter-y-40 -->
            </div><!-- /.container -->
        </div><!-- /.main-footer__top -->
        <div class="main-footer__bottom">
            <div class="container">
                <div class="main-footer__bottom__inner">
                    <p class="main-footer__copyright">
                        &copy; Copyright <span class="dynamic-year"></span> by EliteWave 360.
                    </p>
                </div><!-- /.main-footer__inner -->
            </div><!-- /.container -->
        </div><!-- /.main-footer__bottom -->
        <img src="{{ asset("/assets/images/shapes/footer-shaoe-3-1.png") }}" alt="shape" class="main-footer__shape">
    </footer><!-- /.main-footer -->

</div><!-- /.page-wrapper -->