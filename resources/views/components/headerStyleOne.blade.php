        <header class="main-header main-header--one sticky-header sticky-header--normal">
            <!-- <div class="main-header__logo main-header__logo--1 logo-retina">
                <a href="{{ url("/") }}">
                    <img src="{{ asset("/assets/images/elite-light1.png") }}" alt="EliteWave 360" width="149">
                </a>
            </div> -->
            <!-- /.main-header__logo -->
            <div class="container">
                <div class="topbar">
                    <div class="topbar__inner">
                        <ul class="topbar__info list-unstyled">
                            <li>
                                <span class="topbar__info__icon">
                                    <i class="icon-location"></i>
                                </span>
                                <a href="https://maps.app.goo.gl/pbb1F3Cd4zRRVCFk6">#10/35, M.V.Badran Street, "Anaikar Complex",
                                     Naval Hospital Road, Periamet, Chennai - 600 003</a>
                            </li>
                            <li>
                                <span class="topbar__info__icon">
                                    <i class="icon-email"></i>
                                </span>
                                <a href="{{ url("mailto:info@elitewave360.in") }}">info@elitewave360.in</a>
                            </li>
                            <li>
                                <span class="topbar__date__icon">
                                    <i class="icon-clock"></i>
                                </span>
                                <span>Mon to Sat: 8.00 am - 7.00 pm</span>
                            </li>
                        </ul><!-- /.topbar__info list-unstyled -->
                    </div><!-- /.topbar__inner -->
                </div><!-- /.topbar -->
                <div class="main-header__inner">
                    <div class="main-header__logo main-header__logo--2 logo-retina">
                        <a href="{{ url("/") }}">
                            <!-- <img src="{{ asset("/assets/images/logo-dark-2.png") }}" alt="EliteWave 360" width="149"> -->
                        </a>
                    </div><!-- /.main-header__logo -->
                    <div class="main-header__right">
                        <div>
                        <a href="{{ url("/") }}">
                           <img src="{{ asset("/assets/images/elite-nav.png") }}" alt="EliteWave" width="180"  >
                        </a>
                        </div>
                        <nav class="main-header__nav main-menu">
                            <x-menuList/>
                        </nav><!-- /.main-header__nav -->
                        <div class="mobile-nav__btn mobile-nav__toggler">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div><!-- /.mobile-nav__toggler -->
                        <div class="main-header__right__right">
                            <div class="main-header__call">
                                <span class="main-header__call__icon">
                                    <i class="icon-phone"></i>            
                                </span><!-- /.main-header__call__icon -->
                                <div class="main-header__call__content">
                                    <p class="main-header__call__title">Call Anytime</p><!-- /.call__title -->
                                    <h4 class="main-header__call__number">
                                        <a href="{{ url("tel:+91 98408 59711") }}">+91 98408 59711</a>
                                    </h4><!-- /.main-header__call__number -->
                                </div><!-- /.main-header__call__content -->
                            </div>
                            <!-- <div class="main-header__lniks">
                                <a href="{{ url("#") }}" class="main-header__search search-toggler">
                                    <i class="icon-search" aria-hidden="true"></i>
                                    <span class="sr-only">Search</span>
                                </a> -->
                                <!-- /.main-header__search -->
                                <!-- <a href="{{ url("contact") }}" class="main-header__user">
                                    <i class="icon-user" aria-hidden="true"></i>
                                    <span class="sr-only">User</span>
                                </a> -->
                                <!-- /.main-header__user -->
                            <!-- </div> -->
                            <!-- /.main-header__lniks -->
                        </div><!-- /.main-header__right__right -->
                    </div><!-- /.main-header__right -->
                </div><!-- /.main-header__inner -->
            </div><!-- /.container -->
            <div class="main-header__button">
                <a href="{{ url("track-shipment") }}" class="main-header__btn transwide-btn">
                    <span class="transwide-btn__text transwide-btn__text--1">Track Shipment</span>
                    <span class="transwide-btn__text transwide-btn__text--2">Track Shipment</span>
                </a><!-- /.main-header__btn -->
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
            </div><!-- /.main-header__button -->
        </header><!-- /.main-header -->

