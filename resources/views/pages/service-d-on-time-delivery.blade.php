@extends('layouts.layout5')
@php
    $title = 'On-Time Delivery Service';
    $subtitle = 'On-Time Delivery Service';
@endphp
@section('title', 'On-Time Delivery Service || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')
<style>
.accordion-content h6{
color: #DD111E;
}
@media only screen and (min-width:1500px){
    .service-details__why-choose__card{
    min-height: 230px;
}
}
</style>
    <section class="service-details section-space">
        <div class="container">
            <div class="row gutter-y-50">
                <div class="col-md-12 col-lg-4">
                    <div class="service-sidebar">
                        <div class="service-sidebar__pages service-sidebar__single wow fadeInLeft" data-wow-duration="1500ms">
                            <h3 class="service-sidebar__pages__title">All Service</h3><!-- /.service-sidebar__pages__title -->
                            <div class="service-sidebar__pages__list">
                                <ul class="list-unstyled service-sidebar__nav">
                                    <li><a href="{{ url("service-d-safety-reliable") }}">Safety & Reliable Service</a></li>
                                    <li><a href="{{ url("service-d-real-time-tracking") }}">Real Time Tracking System</a></li>
                                    <li class="current"><a href="{{ url("service-d-on-time-delivery") }}">On-Time Delivery Service</a></li>
                                    <li><a href="{{ url("service-d-worldwide-transport") }}">Worldwide Transport</a></li>
                                    <li><a href="{{ url("service-d-one-step-solutions") }}">One Step Solutions</a></li>
                                    <li><a href="{{ url("service-d-24-7-important") }}">24/7 Important Service</a></li>
                                </ul><!-- /.list-unstyled service-sidebar__nav -->
                            </div><!-- /.service-sidebar__pages__list -->
                        </div><!-- /.service-sidebar__pages service-sidebar__single -->
                        <div class="service-sidebar__contact service-sidebar__single wow fadeInLeft" data-wow-duration="1500ms">
                            <div class="service-sidebar__contact__content">
                                <h3 class="service-sidebar__contact__title">Get a Free <br> Quick Solution <br> of Problem</h3><!-- /.service-sidebar__contact__title -->
                                <a href="{{ url("contact") }}" class="transwide-btn">
                                    <span class="transwide-btn__text transwide-btn__text--1">Contact</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Contact</span>
                                </a><!-- /.transwide-btn -->
                            </div><!-- /.service-sidebar__contact__content -->
                            <img src="{{ asset("/assets/images/services/service-sidebar-contact.png") }}" alt="service" class="service-sidebar__contact__image">
                            <div class="service-sidebar__contact__shape"></div><!-- /.service-sidebar__contact__shape -->
                        </div><!-- /.service-sidebar__contact service-sidebar__single -->
                    </div><!-- /.sidebar -->
                </div><!-- /.col-md-12 col-lg-4 -->
                <div class="col-md-12 col-lg-8">
                    <div class="service-details__content">
                        <div class="service-details__thumbnail wow fadeInUp" data-wow-duration="1500ms">
                            <img src="{{ asset("/assets/images/services/service-d-1-1.jpg") }}" alt="Safety & Reliable Service">
                        </div><!-- /.service-details__thumbnail -->
                        <div class="service-details__box service-details__box--1 wow fadeInUp" data-wow-duration="1500ms">
                            <h3 class="service-details__title">On-Time Delivery Service</h3><!-- /.service-details__title -->
                            <p class="service-details__text">
                                At EliteWave360 Logistics, timely delivery is at the heart of our operations. We carefully plan every shipment to ensure goods reach their destination as scheduled. Our experienced team monitors each movement to minimize delays and maintain consistency. We understand that every shipment matters and strive to deliver with reliability and commitment.
                            </p><!-- /.service-details__text -->
                        </div><!-- /.service-details__box -->
                        <!-- <div class="service-details__box service-details__box--2 wow fadeInUp" data-wow-duration="1500ms">
                            <h3 class="service-details__title service-details__title--base">Nullamsed minon odio feugiat volutpat sit amet
                            </h3>
                           
                            <p class="service-details__text">
                                Maecenas sed tortor molestie, sagittis nibh sit amet, dapibus felis. Vivamus sed neque iaculis, ultrices
                                nulla eu, venenatis dui. Praesent luctus urna eu dapibus pulvinar. Curabitur sed magna accumsan neque
                                fermentum laoreet. Ut nunc.
                            </p>
                        </div> -->
                        <div class="service-details__why-choose">
                            <h3 class="service-details__title wow fadeInUp" data-wow-duration="1500ms">Why Choose EliteWave360 Logistics?</h3>
                            <!-- /.service-details__title -->
                            <div class="row gutter-y-30">
                                <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                    <div class="service-details__why-choose__card">
                                        <div class="service-details__why-choose__icon-box">
                                            <span class="service-details__why-choose__icon"><i class="icon-fast"></i></span>
                                        </div><!-- /.service-details__why-choose__icon-box -->
                                        <div class="service-details__why-choose__content">
                                            <h3 class="service-details__why-choose__title">On-Time Delivery Excellence</h3>
                                            <p class="service-details__why-choose__text">We prioritize speed without compromising safety. Our experienced operations team ensure shipment reaches on schedule.
                                            </p>
                                        </div><!-- /.service-details__why-choose__content -->
                                    </div><!-- /.service-details__why-choose__card -->
                                </div><!-- /.col-md-6 -->
                                <div class="col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                    <div class="service-details__why-choose__card">
                                        <div class="service-details__why-choose__icon-box">
                                            <span class="service-details__why-choose__icon"><i class="icon-worldwide"></i></span>
                                        </div><!-- /.service-details__why-choose__icon-box -->
                                        <div class="service-details__why-choose__content">
                                            <h3 class="service-details__why-choose__title">Nationwide Logistics Network</h3>
                                            <p class="service-details__why-choose__text">From metropolitan cities to remote industrial locations, we provides seamless cargo movement across India.
                                            </p>
                                        </div><!-- /.service-details__why-choose__content -->
                                    </div><!-- /.service-details__why-choose__card -->
                                </div><!-- /.col-md-6 -->
                            </div><!-- /.row gutter-y-30 -->
                        </div><!-- /.service-details__why-choose -->
                        <div class="service-details__benefits">
                            <div class="row gutter-y-30">
                                <div class="service-details__benefits__col-1 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                    <div class="service-details__benefits__image">
                                        <img src="{{ asset("/assets/images/services/service-d-benefits-1-1.jpg") }}" alt="Our Few Benefits">
                                    </div><!-- /.service-details__benefits__image -->
                                </div><!-- /.service-details__benefits__col-1 -->
                                <div class="service-details__benefits__col-2 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                    <div class="service-details__benefits__content">
                                        <h3 class="service-details__benefits__title service-details__title">Our Commitment to Your Success</h3>
                                        <p class="service-details__benefits__text">Every shipment represents your reputation, and we treat it with the same level of responsibility as our own.</p>
                                        <h4 class="service-details__benefits__sm-title">Delivering Confidence Through Every Shipment</h4>
                                        <ul class="service-details__benefits__list list-unstyled">
                                            <li>
                                                <span class="service-details__benefits__list__icon"><i class="icon-check"></i></span>
                                                End-to-End Logistics Solutions
                                            </li>
                                            <li>
                                                <span class="service-details__benefits__list__icon"><i class="icon-check"></i></span>
                                                Real-Time Shipment Visibility
                                            </li>
                                            <li>
                                                <span class="service-details__benefits__list__icon"><i class="icon-check"></i></span>
                                                Safe & Secure Cargo Handling 
                                            </li>
                                        </ul><!-- /service-details__benefits__list -->
                                    </div><!-- /.service-details__benefits__content -->
                                </div><!-- /.service-details__benefits__col-2 -->
                            </div><!-- /.row gutter-y-30 -->
                        </div><!-- /.service-details__benefits -->
                         <div class="service-details__faq">
                            <div class="faq-accordion transwide-accordion" data-grp-name="transwide-accordion">
                                <div class="accordion wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="accordion-title">
                                        <h4>
                                            Why Choose EliteWave360 Logistics?
                                            <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                        </h4>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                       
                                        <div class="inner">
                                           <h6 style="font-weight:700;">Delivering Excellence Across Every Mile</h6>
                                            <p>At EliteWave360 Logistics, we combine speed, reliability, and technology to provide seamless logistics solutions across India. From express deliveries and multimodal transportation to warehousing and last-mile distribution, our dedicated team ensures every shipment reaches its destination safely, on time, and with complete visibility. We don't just transport cargo—we build lasting partnerships through dependable logistics services.</p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                                <div class="accordion active wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="accordion-title">
                                        <h4>
                                            What Logistics Services Do You Offer?
                                            <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                        </h4>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                          <h6 style="font-weight:700;">Comprehensive Freight & Supply Chain Solutions</h6>
                                            <p>EliteWave360 Logistics offers a complete range of logistics services designed to meet diverse business needs. Our services include Air Cargo, Surface Transportation, Rail Cargo, Express Cargo, Full Truck Load (FTL), Part Truck Load (PTL), Port Pickup & Delivery, Warehousing, and Customized Supply Chain Solutions. Whether you need urgent deliveries or large-scale freight movement, we deliver cost-effective and reliable transportation tailored to your requirements.</p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                                <div class="accordion wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="accordion-title">
                                        <h4>
                                            How Do You Ensure Safe & On-Time Deliveries?
                                            <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                        </h4>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                         <h6 style="font-weight:700;">Reliable Operations with Real-Time Visibility</h6>
                                            <p>Every shipment is managed through well-planned operations, experienced logistics professionals, and a robust transportation network. Our GPS-enabled fleet, optimized routing, dedicated customer support, and proactive shipment monitoring help ensure secure handling and timely deliveries. We focus on minimizing transit time while maintaining the highest standards of cargo safety and service quality.</p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                                <div class="accordion wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="accordion-title">
                                        <h4>
                                            How Can EliteWave360 Support My Business?
                                            <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                        </h4>
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                         <h6 style="font-weight:700;">Customized Logistics Solutions for Every Industry</h6>
                                            <p>Every business has unique logistics requirements. At EliteWave360 Logistics, we provide customized transportation and supply chain solutions for industries including manufacturing, automotive, retail, e-commerce, healthcare, textiles, consumer goods, and industrial products. Our team works closely with clients to understand their operational needs and design efficient logistics strategies that reduce costs, improve delivery performance, and support business growth.</p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                            </div><!-- /.faq-accordion -->
                        </div><!-- /.service-details__faq -->
                    </div><!-- /.service-details__content -->
                </div><!-- /.col-md-12 col-lg-8 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.service-details section-space -->

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection
