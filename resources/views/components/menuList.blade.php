    <ul class="main-menu__list">

  

        <li>
            <a href="{{ url("/") }}">Home</a>
        </li>
        

        <li>
            <a href="{{ url("about") }}">About Us</a>
        </li>
        <li class="dropdown">
            <a href="{{ url("services") }}">Services</a>
            <ul>
                <li><a href="{{ route('transport.road') }}">Road Transport</a></li>
                <li><a href="{{ route('transport.rail') }}">Rail Transport</a></li>
                <li><a href="{{ route('transport.air') }}">Air Transport</a></li>
                <li><a href="{{ url("service-d-safety-reliable") }}">Safety & Reliable Service</a></li>
                <li><a href="{{ url("service-d-real-time-tracking") }}">Real Time Tracking System</a></li>
                <li><a href="{{ url("service-d-on-time-delivery") }}">On-Time Delivery Service</a></li>
                <li><a href="{{ url("service-d-worldwide-transport") }}">Worldwide Transport</a></li>
                <li><a href="{{ url("service-d-one-step-solutions") }}">One Step Solutions</a></li>
                <li><a href="{{ url("service-d-24-7-important") }}">24/7 Important Service</a></li>
            </ul>
        </li>
        <!-- <li class="dropdown">
            <a href="{{ url("#") }}">Pages</a>
            <ul>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Our Projects</a>
                    <ul>
                        <li><a href="{{ url("projects") }}">Our Projects 01</a></li>
                        <li><a href="{{ url("projects-2") }}">Our Projects 02</a></li>
                        <li><a href="{{ url("projects-3") }}">Our Projects 03</a></li>
                        <li><a href="{{ url("projects-carousel") }}">Projects Carousel 01</a></li>
                        <li><a href="{{ url("projects-carousel-2") }}">Projects Carousel 02</a></li>
                        <li><a href="{{ url("projects-carousel-3") }}">Projects Carousel 03</a></li>
                    </ul>
                </li>
                <li><a href="{{ url("project-details") }}">Project Details</a></li>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Our Team</a>
                    <ul>
                        <li><a href="{{ url("team") }}">Our Team 01</a></li>
                        <li><a href="{{ url("team-2") }}">Our Team 02</a></li>
                        <li><a href="{{ url("team-carousel") }}">Team Carousel 01</a></li>
                        <li><a href="{{ url("team-carousel-2") }}">Team Carousel 02</a></li>
                        <li><a href="{{ url("team-details") }}">Team Details</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Our Testimonials</a>
                    <ul>
                        <li><a href="{{ url("testimonials") }}">Testimonials Grid 01</a></li>
                        <li><a href="{{ url("testimonials-2") }}">Testimonials Grid 02</a></li>
                        <li><a href="{{ url("testimonials-carousel") }}">Testimonials Carousel 01</a></li>
                        <li><a href="{{ url("testimonials-carousel-2") }}">Testimonials Carousel 02</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="{{ url("gallery") }}">Gallery</a>
                    <ul>
                        <li><a href="{{ url("gallery") }}">Gallery masonry</a></li>
                        <li><a href="{{ url("gallery-filter") }}">Gallery filter</a></li>
                        <li><a href="{{ url("gallery-grid") }}">Gallery Grid</a></li>
                        <li><a href="{{ url("gallery-carousel") }}">Gallery Carousel</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Pricing Plan</a>
                    <ul>
                        <li><a href="{{ url("pricing") }}">Pricing Plan Grid</a></li>
                        <li><a href="{{ url("pricing-carousel") }}">Pricing Plan Carousel</a></li>
                    </ul>
                </li>
                <li><a href="{{ url("faq") }}">Faq's</a></li>
                <li><a href="{{ url("404") }}">404 Error</a></li>
            </ul>
        </li> -->
        <!-- <li class="dropdown">
            <a href="{{ url("#") }}">Shop</a>
            <ul>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Products</a>
                    <ul>
                        <li><a href="{{ url("products") }}">No sidebar</a></li>
                        <li><a href="{{ url("products-left") }}">Left sidebar</a></li>
                        <li><a href="{{ url("products-right") }}">Right sidebar</a></li>
                    </ul>
                </li>
                <li><a href="{{ url("products-carousel") }}">Products carousel</a></li>
                <li><a href="{{ url("product-details") }}">Product details</a></li>
                <li><a href="{{ url("cart") }}">Cart</a></li>
                <li><a href="{{ url("checkout") }}">Checkout</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="{{ url("#") }}">Blog</a>
            <ul>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Blog grid 01</a>
                    <ul>
                        <li><a href="{{ url("blog-grid") }}">No sidebar</a></li>
                        <li><a href="{{ url("blog-grid-left") }}">Left sidebar</a></li>
                        <li><a href="{{ url("blog-grid-right") }}">Right sidebar</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Blog grid 02</a>
                    <ul>
                        <li><a href="{{ url("blog-grid-2") }}">No sidebar</a></li>
                        <li><a href="{{ url("blog-grid-2-left") }}">Left sidebar</a></li>
                        <li><a href="{{ url("blog-grid-2-right") }}">Right sidebar</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Blog grid 03</a>
                    <ul>
                        <li><a href="{{ url("blog-grid-3") }}">No sidebar</a></li>
                        <li><a href="{{ url("blog-grid-3-left") }}">Left sidebar</a></li>
                        <li><a href="{{ url("blog-grid-3-right") }}">Right sidebar</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Blog grid 04</a>
                    <ul>
                        <li><a href="{{ url("blog-grid-4") }}">No sidebar</a></li>
                        <li><a href="{{ url("blog-grid-4-left") }}">Left sidebar</a></li>
                        <li><a href="{{ url("blog-grid-4-right") }}">Right sidebar</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Blog carousel</a>
                    <ul>
                        <li><a href="{{ url("blog-carousel") }}">Blog carousel 01</a></li>
                        <li><a href="{{ url("blog-carousel-2") }}">Blog carousel 02</a></li>
                        <li><a href="{{ url("blog-carousel-3") }}">Blog carousel 03</a></li>
                        <li><a href="{{ url("blog-carousel-4") }}">Blog carousel 04</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Blog list</a>
                    <ul>
                        <li><a href="{{ url("blog-list") }}">No sidebar</a></li>
                        <li><a href="{{ url("blog-list-left") }}">Left sidebar</a></li>
                        <li><a href="{{ url("blog-list-right") }}">Right sidebar</a></li>
                    </ul>
                </li>
                <li>
                    <a href="{{ url("blog-list-carousel") }}">Blog list Carousel</a>
                </li>
                <li class="dropdown">
                    <a href="{{ url("#") }}">Blog details</a>
                    <ul>
                        <li><a href="{{ url("blog-details") }}">No sidebar</a></li>
                        <li><a href="{{ url("blog-details-left") }}">Left sidebar</a></li>
                        <li><a href="{{ url("blog-details-right") }}">Right sidebar</a></li>
                    </ul>
                </li>
            </ul>
        </li> -->
        <li>
            <a href="{{ url("contact") }}">Contact</a>
        </li>
        <li class="menu-login">
            <a href="https://elitewave360.in/admin/">Login</a>
        </li>

    </ul>