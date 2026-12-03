@extends('layouts.layout1')
@section('title', 'Home || Elite Wave 360 || Professional Transportation & Logistics')

@section('extra_css')
<link rel="stylesheet" href="{{ asset("/assets/css/tracking.css") }}" />
@endsection

@section('content')

<style>.main-slider-one__title{
    font-size: 60px;
} 
.main-slider-one__button .transwide-btn:nth-child(1) .transwide-btn__text--1 {
    background-color: #ffffff;
    color: #DA0F1C;
    margin-left:10px;
}
.main-slider-one__button .transwide-btn:nth-child(1) .transwide-btn__text--2{
    background-color: #DA0F1C;
    color: #ffffff;
    margin-left:10px;
}
.main-slider-one__button .transwide-btn:nth-child(2) .transwide-btn__text--1 {
    background-color: #DA0F1C;
    color: #ffffff;
    margin-left:10px;
}

.main-slider-one__button .transwide-btn:nth-child(2) .transwide-btn__text--2{
    background-color: #ffffff;
    color: #06416F;
    margin-left:10px;
}
@keyframes scrollTicker{
0% {
    transform: translateX(0);
}

100% {
    transform: translateX(-50%);
}
}


.ticker {
    position: relative;
    width: 100%;
    overflow: hidden;
    /* mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
    -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); */
    padding: 16px 0;
    background-color: #06416f;
}

.ticker-track {
    display: flex;
    width: max-content;
    animation: scrollTicker 32s linear infinite;
}

.ticker-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13.5px;
    font-weight: 500;
    color: rgba(244, 245, 252, 0.8);
    white-space: nowrap;
    padding: 0 22px;
}

.ticker-item .dot {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: var(--red);
    filter: brightness(1.5);
    flex: 0 0 auto;
}

</style>
        <section class="main-slider-one">
            <div class="main-slider-one__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav transwide-owl__carousel--custom-dots owl-carousel owl-theme" data-thumb-elm="#main-slider-one__thumb__custom-dots" data-owl-options='{
                "items": 1,
                "margin": 0,
                "animateIn": "fadeIn",
                "animateOut": "fadeOut",
                "loop": true,
                "smartSpeed": 1500,
                "nav": false,
                "dots": true,
                "autoplay": true,
                "navText": ["<i class=\"icon-left-arrow\"></i>","<i class=\"icon-right-arrow\"></i>"]
            }'>
            <div class="main-slider-one__item">
                    <div class="main-slider-one__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-1-4.jpg);"></div><!-- /.main-slider-one__bg -->
                    <div class="main-slider-one__overlay"></div><!-- /.main-slider-one__overlay -->
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xl-9 col-lg-11">
                                <div class="main-slider-one__content">
                                    <div class="main-slider-one__content__inner">
                                        <div class="main-slider-one__top">
                                            <h6 class="main-slider-one__tagline">Transport & Logistic Company</h6>
                                        </div><!-- /.tagline -->
                                        <h2 class="main-slider-one__title">
                                            <span class="main-slider-one__title__inner">
                                                Efficient and Timely <br> Service Delivery
                                            </span>
                                        </h2><!-- /.title -->
                                        <div class="main-slider-one__description">
                                            <p class="main-slider-one__text">
                                                There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration in some form, by injected humour.
                                            </p><!-- /.text -->
                                        </div><!-- /.description -->
                                    </div><!-- /.content-inner -->
                                    <div class="main-slider-one__button">
                                        <div class="main-slider-one__button__inner">
                                            
                                            <a href="/contact" class="transwide-btn" style="margin-left:10px;">
                                                <span class="transwide-btn__text transwide-btn__text--1">Request a Quote</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Request a Quote</span>
                                            </a><!-- /.transwide-btn -->
                                            <a href="javascript:void(0)" onclick="toggleTrackingPanel()" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Track Shipment</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Track Shipment</span>
                                            </a>
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                </div><!-- /.main-slider-one__content -->
                            </div><!-- /.col-xl-9 col-lg-11 -->
                        </div><!-- /.row gutter-y-60 -->
                    </div><!-- /.container -->
                    <a href="https://www.youtube.com/watch?v=h9MbznbxlLc" class="main-slider-one__video video-popup">
                        <img src="{{ asset("/assets/images/main-slider/main-slider-1-1.png") }}" alt="main slider">
                        <span class="main-slider-one__video__icon"><i class="fas fa-play"></i></span>
                    </a><!-- /.main-slider-one__video -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-1.png") }}" alt="shape" class="main-slider-one__shape-1">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-2.png") }}" alt="shape" class="main-slider-one__shape-2">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-4.png") }}" alt="shape" class="main-slider-one__shape-3">
                    <div class="main-slider-one__shape-4"></div>
                </div><!-- /.main-slider-one__item -->
                <div class="main-slider-one__item">
                    <div class="main-slider-one__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-1-1.jpg);"></div><!-- /.main-slider-one__bg -->
                    <div class="main-slider-one__overlay"></div><!-- /.main-slider-one__overlay -->
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xl-9 col-lg-11">
                                <div class="main-slider-one__content">
                                    <div class="main-slider-one__content__inner">
                                        <div class="main-slider-one__top">
                                            <h6 class="main-slider-one__tagline">Premium Air Freight Solutions</h6>
                                        </div><!-- /.tagline -->
                                        <h2 class="main-slider-one__title">
                                            <span class="main-slider-one__title__inner">
                                                Premium Air Cargo <br>Services Across India
                                            </span>
                                        </h2><!-- /.title -->
                                        <div class="main-slider-one__description">
                                            <p class="main-slider-one__text">
                                                Delivering time-critical shipments with speed, security, and precision. Our nationwide air freight network ensures fast, reliable transportation for high-value and urgent consignments.
                                            </p><!-- /.text -->
                                        </div><!-- /.description -->
                                    </div><!-- /.content-inner -->
                                    <div class="main-slider-one__button">
                                        <div class="main-slider-one__button__inner">
                                            
                                            <a href="/contact" class="transwide-btn" style="margin-left:10px;">
                                                <span class="transwide-btn__text transwide-btn__text--1">Request a Quote</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Request a Quote</span>
                                            </a><!-- /.transwide-btn -->
                                            <a href="javascript:void(0)" onclick="toggleTrackingPanel()" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Track Shipment</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Track Shipment</span>
                                            </a>
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                </div><!-- /.main-slider-one__content -->
                            </div><!-- /.col-xl-9 col-lg-11 -->
                        </div><!-- /.row gutter-y-60 -->
                    </div><!-- /.container -->
                    <a href="https://www.youtube.com/watch?v=h9MbznbxlLc" class="main-slider-one__video video-popup">
                        <img src="{{ asset("/assets/images/main-slider/main-slider-1-1.png") }}" alt="main slider">
                        <span class="main-slider-one__video__icon"><i class="fas fa-play"></i></span>
                    </a><!-- /.main-slider-one__video -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-1.png") }}" alt="shape" class="main-slider-one__shape-1">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-2.png") }}" alt="shape" class="main-slider-one__shape-2">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-4.png") }}" alt="shape" class="main-slider-one__shape-3">
                    <div class="main-slider-one__shape-4"></div>
                </div><!-- /.main-slider-one__item -->
                <div class="main-slider-one__item">
                    <div class="main-slider-one__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-1-5.jpg);"></div><!-- /.main-slider-one__bg -->
                    <div class="main-slider-one__overlay"></div><!-- /.main-slider-one__overlay -->
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xl-9 col-lg-11">
                                <div class="main-slider-one__content">
                                    <div class="main-slider-one__content__inner">
                                        <div class="main-slider-one__top">
                                            <h6 class="main-slider-one__tagline">Reliable Rail Freight Solutions</h6>
                                        </div><!-- /.tagline -->
                                        <h2 class="main-slider-one__title">
                                            <span class="main-slider-one__title__inner">
                                                Fast, Cost-Effective <br> Train Cargo Services
                                            </span>
                                        </h2><!-- /.title -->
                                        <div class="main-slider-one__description">
                                            <p class="main-slider-one__text">
                                                Optimize your logistics costs with dependable rail freight services designed for bulk cargo, long-distance transportation, and scheduled deliveries across India.
                                            </p><!-- /.text -->
                                        </div><!-- /.description -->
                                    </div><!-- /.content-inner -->
                                    <div class="main-slider-one__button">
                                        <div class="main-slider-one__button__inner">
                                             <a href="/contact" class="transwide-btn" style="margin-left:10px;">
                                                <span class="transwide-btn__text transwide-btn__text--1">Book Rail Cargo</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Book Rail Cargo</span>
                                            </a>
                                            <a href="javascript:void(0)" onclick="toggleTrackingPanel()" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Track Shipment</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Track Shipment</span>
                                            </a><!-- /.transwide-btn -->
                                           
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                </div><!-- /.main-slider-one__content -->
                            </div><!-- /.col-xl-9 col-lg-11 -->
                        </div><!-- /.row gutter-y-60 -->
                    </div><!-- /.container -->
                    <a href="https://www.youtube.com/watch?v=h9MbznbxlLc" class="main-slider-one__video video-popup">
                        <img src="{{ asset("/assets/images/main-slider/main-slider-1-1.png") }}" alt="main slider">
                        <span class="main-slider-one__video__icon"><i class="fas fa-play"></i></span>
                    </a><!-- /.main-slider-one__video -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-1.png") }}" alt="shape" class="main-slider-one__shape-1">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-2.png") }}" alt="shape" class="main-slider-one__shape-2">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-4.png") }}" alt="shape" class="main-slider-one__shape-3">
                    <div class="main-slider-one__shape-4"></div>
                </div><!-- /.main-slider-one__item -->
                <div class="main-slider-one__item">
                    <div class="main-slider-one__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-1-3.jpg);"></div><!-- /.main-slider-one__bg -->
                    <div class="main-slider-one__overlay"></div><!-- /.main-slider-one__overlay -->
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xl-9 col-lg-11">
                                <div class="main-slider-one__content">
                                    <div class="main-slider-one__content__inner">
                                        <div class="main-slider-one__top">
                                            <h6 class="main-slider-one__tagline">Nationwide Surface Transportation</h6>
                                        </div><!-- /.tagline -->
                                        <h2 class="main-slider-one__title">
                                            <span class="main-slider-one__title__inner">
                                                Express Surface Cargo That Keeps Business Moving
                                            </span>
                                        </h2><!-- /.title -->
                                        <div class="main-slider-one__description">
                                            <p class="main-slider-one__text">
                                                From Full Truck Load (FTL) to Part Truck Load (PTL), we provide safe, efficient, and on-time road transportation backed by an extensive logistics network.
                                            </p><!-- /.text -->
                                        </div><!-- /.description -->
                                    </div><!-- /.content-inner -->
                                    <div class="main-slider-one__button">
                                        <div class="main-slider-one__button__inner">
                                             <a href="/contact" class="transwide-btn" style="margin-left:10px;">
                                                <span class="transwide-btn__text transwide-btn__text--1">Schedule Pickup</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Schedule Pickup</span>
                                            </a>
                                            <a href="javascript:void(0)" onclick="toggleTrackingPanel()" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Track Shipment</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Track Shipment</span>
                                            </a><!-- /.transwide-btn -->
                                           
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                </div><!-- /.main-slider-one__content -->
                            </div><!-- /.col-xl-9 col-lg-11 -->
                        </div><!-- /.row gutter-y-60 -->
                    </div><!-- /.container -->
                    <a href="https://www.youtube.com/watch?v=h9MbznbxlLc" class="main-slider-one__video video-popup">
                        <img src="{{ asset("/assets/images/main-slider/main-slider-1-1.png") }}" alt="main slider">
                        <span class="main-slider-one__video__icon"><i class="fas fa-play"></i></span>
                    </a><!-- /.main-slider-one__video -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-1.png") }}" alt="shape" class="main-slider-one__shape-1">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-2.png") }}" alt="shape" class="main-slider-one__shape-2">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-4.png") }}" alt="shape" class="main-slider-one__shape-3">
                    <div class="main-slider-one__shape-4"></div>
                </div><!-- /.main-slider-one__item -->
                <div class="main-slider-one__item">
                    <div class="main-slider-one__bg" style="background-image: url(assets/images/backgrounds/main-slider-bg-1-6.jpg);"></div><!-- /.main-slider-one__bg -->
                    <div class="main-slider-one__overlay"></div><!-- /.main-slider-one__overlay -->
                    <div class="container">
                        <div class="row gutter-y-60">
                            <div class="col-xl-9 col-lg-11">
                                <div class="main-slider-one__content">
                                    <div class="main-slider-one__content__inner">
                                        <div class="main-slider-one__top">
                                            <h6 class="main-slider-one__tagline">Smart Warehousing & SCM</h6>
                                        </div><!-- /.tagline -->
                                        <h2 class="main-slider-one__title">
                                            <span class="main-slider-one__title__inner">
                                                Intelligent Warehousing & Supply Chain Solutions
                                            </span>
                                        </h2><!-- /.title -->
                                        <div class="main-slider-one__description">
                                            <p class="main-slider-one__text">
                                                Streamline your inventory, warehousing, and distribution with scalable supply chain solutions designed to improve efficiency, visibility, and business growth.
                                            </p><!-- /.text -->
                                        </div><!-- /.description -->
                                    </div><!-- /.content-inner -->
                                    <div class="main-slider-one__button">
                                        <div class="main-slider-one__button__inner">
                                             <a href="/services" class="transwide-btn" style="margin-left:10px;">
                                                <span class="transwide-btn__text transwide-btn__text--1">Explore Solutions</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Explore Solutions</span>
                                            </a>
                                            <a href="javascript:void(0)" onclick="toggleTrackingPanel()" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Track Shipment</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Track Shipment</span>
                                            </a><!-- /.transwide-btn -->
                                           
                                        </div><!-- /.button-inner -->
                                    </div><!-- /.button -->
                                </div><!-- /.main-slider-one__content -->
                            </div><!-- /.col-xl-9 col-lg-11 -->
                        </div><!-- /.row gutter-y-60 -->
                    </div><!-- /.container -->
                    <a href="https://www.youtube.com/watch?v=h9MbznbxlLc" class="main-slider-one__video video-popup">
                        <img src="{{ asset("/assets/images/main-slider/main-slider-1-1.png") }}" alt="main slider">
                        <span class="main-slider-one__video__icon"><i class="fas fa-play"></i></span>
                    </a><!-- /.main-slider-one__video -->
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-1.png") }}" alt="shape" class="main-slider-one__shape-1">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-2.png") }}" alt="shape" class="main-slider-one__shape-2">
                    <img src="{{ asset("/assets/images/shapes/main-slider-shape-1-4.png") }}" alt="shape" class="main-slider-one__shape-3">
                    <div class="main-slider-one__shape-4"></div>
                </div><!-- /.main-slider-one__item -->
            </div><!-- /.main-slider-one__carousel -->
            <div class="main-slider-one__thumb" id='main-slider-one__thumb__custom-dots'>
                <div class="main-slider-one__thumb__item main-slider-one__thumb__item--1 owl-dot">
                    <img src="{{ asset("/assets/images/main-slider/main-slider-thumb-1-4.png") }}" alt="slider thumb">
                </div>
                <div class="main-slider-one__thumb__item main-slider-one__thumb__item--2 owl-dot">
                    <img src="{{ asset("/assets/images/main-slider/main-slider-thumb-1-1.jpg") }}" alt="slider thumb">
                </div>
                <div class="main-slider-one__thumb__item main-slider-one__thumb__item--3 owl-dot">
                    <img src="{{ asset("/assets/images/main-slider/main-slider-thumb-1-5.png") }}" alt="slider thumb">
                </div>
                <div class="main-slider-one__thumb__item main-slider-one__thumb__item--4 owl-dot">
                    <img src="{{ asset("/assets/images/main-slider/main-slider-thumb-1-3.jpg") }}" alt="slider thumb">
                </div>
                <div class="main-slider-one__thumb__item main-slider-one__thumb__item--5 owl-dot">
                    <img src="{{ asset("/assets/images/main-slider/main-slider-thumb-1-6.png") }}" alt="slider thumb">
                </div>
            </div><!-- /.main-slider-one__thumb -->
        </section><!-- /.main-slider-one -->
        {{-- Tracking Panel --}}
        <section class="tracking-panel" id="trackingPanel">
            <div class="container">
                <div class="tracking-panel__inner">
                    <div class="tracking-panel__header">
                        <!-- <div class="tracking-panel__logo">
                            <img src="{{ asset('/assets/images/logo-light.png') }}" alt="EliteWave360" style="height:40px;">
                        </div> -->
                        <h3 class="tracking-panel__title">Track Your Shipment</h3>
                        <p class="tracking-panel__desc">Enter your 12-digit tracking number to get real-time status of your shipment.</p>
                    </div>
                    <div class="tracking-panel__form">
                        <form id="trackingForm" method="POST">
                            @csrf
                            <div class="tracking-panel__input-group">
                                <div class="tracking-panel__input-wrapper">
                                    <span class="tracking-panel__input-icon"><i class="fas fa-search"></i></span>
                                    <input type="text" class="tracking-panel__input" id="trackingCode" name="tracking_code" placeholder="Enter 12-digit tracking number" maxlength="20" autocomplete="off" inputmode="numeric">
                                </div>
                                <button type="submit" class="tracking-panel__btn" id="trackBtn">
                                    <span class="tracking-panel__btn-icon"><i class="fas fa-arrow-right"></i></span>
                                    Track
                                </button>
                            </div>
                            <div class="tracking-panel__error" id="trackingError"></div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        @if(!empty($featuredVehicles) || !empty($featuredRail) || !empty($featuredAir))
        <link rel="stylesheet" href="{{ asset('/assets/css/vehicle-catalog.css') }}?v=20261202d">
        @endif
        @if(!empty($featuredVehicles))
        <section class="section-space-top ew-vcatalog ew-vcatalog-home" data-ew-vcatalog>
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Road fleet</h6>
                        <img src="{{ asset('/assets/images/shapes/sec-title-shape-1-1.png') }}" alt="" class="sec-title__shape">
                    </div>
                    <h3 class="sec-title__title">Popular Road Vehicles</h3>
                </div>
                <p class="text-center mb-4">Explore truck types with EliteWave360 branding. Open the full catalog for search and filters.</p>
                <div class="ew-vcatalog__grid mb-4" data-ew-vcatalog-grid>
                    @foreach($featuredVehicles as $vehicle)
                        @include('components.vehicle-catalog-card', [
                            'vehicle' => $vehicle,
                            'transportMode' => $roadMode ?? ['id' => 0, 'name' => 'Road Transport'],
                            'transportKind' => 'road',
                        ])
                    @endforeach
                </div>
                <div class="text-center">
                    <a href="{{ route('transport.road') }}#find-vehicle" class="transwide-btn transwide-btn--base">
                        <span class="transwide-btn__text transwide-btn__text--1">View Full Vehicle Catalog</span>
                        <span class="transwide-btn__text transwide-btn__text--2">View Full Vehicle Catalog</span>
                    </a>
                </div>
            </div>
        </section>
        @endif

        @if(!empty($featuredRail))
        <section class="section-space-top ew-vcatalog ew-vcatalog-home" data-ew-vcatalog>
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Rail freight</h6>
                        <img src="{{ asset('/assets/images/shapes/sec-title-shape-1-1.png') }}" alt="" class="sec-title__shape">
                    </div>
                    <h3 class="sec-title__title">Popular Train Services</h3>
                </div>
                <div class="ew-vcatalog__grid mb-4" data-ew-vcatalog-grid>
                    @foreach($featuredRail as $service)
                        @include('components.vehicle-catalog-card', [
                            'vehicle' => $service,
                            'transportMode' => $railMode ?? ['id' => 0, 'name' => 'Rail Transport'],
                            'transportKind' => 'rail',
                        ])
                    @endforeach
                </div>
                <div class="text-center">
                    <a href="{{ route('transport.rail') }}" class="transwide-btn transwide-btn--base">
                        <span class="transwide-btn__text transwide-btn__text--1">View All Rail Services</span>
                        <span class="transwide-btn__text transwide-btn__text--2">View All Rail Services</span>
                    </a>
                </div>
            </div>
        </section>
        @endif

        @if(!empty($featuredAir))
        <section class="section-space-top ew-vcatalog ew-vcatalog-home" data-ew-vcatalog>
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Air cargo</h6>
                        <img src="{{ asset('/assets/images/shapes/sec-title-shape-1-1.png') }}" alt="" class="sec-title__shape">
                    </div>
                    <h3 class="sec-title__title">Popular Air Carriers</h3>
                </div>
                <div class="ew-vcatalog__grid mb-4" data-ew-vcatalog-grid>
                    @foreach($featuredAir as $service)
                        @include('components.vehicle-catalog-card', [
                            'vehicle' => $service,
                            'transportMode' => $airMode ?? ['id' => 0, 'name' => 'Air Transport'],
                            'transportKind' => 'air',
                        ])
                    @endforeach
                </div>
                <div class="text-center">
                    <a href="{{ route('transport.air') }}" class="transwide-btn transwide-btn--base">
                        <span class="transwide-btn__text transwide-btn__text--1">View All Air Options</span>
                        <span class="transwide-btn__text transwide-btn__text--2">View All Air Options</span>
                    </a>
                </div>
            </div>
        </section>
        @endif

        <section class="services-one section-space-top">
            <div class="container">
                <div class="services-one__carousel transwide-owl__carousel transwide-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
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
                            "dots": false,
                            "margin": 30
                        }
                    }
                }'>
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-safety-reliable") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-1.jpg") }}" alt="Safety & Reliable Service">
                                <img src="{{ asset("/assets/images/services/service-1-1.jpg") }}" alt="Safety & Reliable Service">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-package-2"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-safety-reliable") }}">Safety & Reliable Service</a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">Safety and dependability are fundamental to every service we provide.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-safety-reliable") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-real-time-tracking") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-2.jpg") }}" alt="Real Time Tracking System">
                                <img src="{{ asset("/assets/images/services/service-1-2.jpg") }}" alt="Real Time Tracking System">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-order-tracking"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-real-time-tracking") }}">Real Time Tracking System</a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">Our tracking system improves visibility, enhances planning, and gives peace of mind from pickup to final delivery.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-real-time-tracking") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-on-time-delivery") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-3.jpg") }}" alt="On-Time Delivery Service">
                                <img src="{{ asset("/assets/images/services/service-1-3.jpg") }}" alt="On-Time Delivery Service">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-picup"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-on-time-delivery") }}">On-Time Delivery Service</a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">We carefully plan every shipment to ensure goods reach their destination as scheduled.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-on-time-delivery") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-worldwide-transport") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-4.jpg") }}" alt="Worldwide Transport">
                                <img src="{{ asset("/assets/images/services/service-1-4.jpg") }}" alt="Worldwide Transport">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-worldwide"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-worldwide-transport") }}">Worldwide Transport</a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">From local distribution to international cargo movement, we coordinate shipments efficiently and professionally.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-worldwide-transport") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-one-step-solutions") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-5.jpg") }}" alt="One Step Solutions">
                                <img src="{{ asset("/assets/images/services/service-1-5.jpg") }}" alt="One Step Solutions">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-solution"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-one-step-solutions") }}">One Step Solutions</a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">We simplify logistics by offering a single point of coordination for diverse transportation and supply chain requirements.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-one-step-solutions") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-24-7-important") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-6.jpg") }}" alt="24/7 Important Service ">
                                <img src="{{ asset("/assets/images/services/service-1-6.jpg") }}" alt="24/7 Important Service ">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-7"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-24-7-important") }}">24/7 Important Service </a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">Our support team is available around the clock to assist with shipment updates, service inquiries, and operational coordination.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-24-7-important") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-safety-reliable") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-1.jpg") }}" alt="Safety & Reliable Service">
                                <img src="{{ asset("/assets/images/services/service-1-1.jpg") }}" alt="Safety & Reliable Service">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-package-2"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-safety-reliable") }}">Safety & Reliable Service</a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">There are many variations of passages of Lorem Ipsum avalab but the majority have suffered alteration.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-safety-reliable") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-real-time-tracking") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-2.jpg") }}" alt="Real Time Tracking System">
                                <img src="{{ asset("/assets/images/services/service-1-2.jpg") }}" alt="Real Time Tracking System">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-order-tracking"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-real-time-tracking") }}">Real Time Tracking System</a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">Mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-real-time-tracking") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-on-time-delivery") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-3.jpg") }}" alt="On-Time Delivery Service">
                                <img src="{{ asset("/assets/images/services/service-1-3.jpg") }}" alt="On-Time Delivery Service">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-picup"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-on-time-delivery") }}">On-Time Delivery Service</a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">Expound the actual teachings of the great explorer of the truth, the master-builder of human happiness.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-on-time-delivery") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-worldwide-transport") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-4.jpg") }}" alt="Worldwide Transport">
                                <img src="{{ asset("/assets/images/services/service-1-4.jpg") }}" alt="Worldwide Transport">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-worldwide"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-worldwide-transport") }}">Worldwide Transport</a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">It is pleasure, but because those who do not know how to pursue pleasure rationally encounter consequences.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-worldwide-transport") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-one-step-solutions") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-5.jpg") }}" alt="One Step Solutions">
                                <img src="{{ asset("/assets/images/services/service-1-5.jpg") }}" alt="One Step Solutions">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-solution"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-one-step-solutions") }}">One Step Solutions</a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">Continually myocardinate holistic mindshare with client-based web services assertively e-enable catalysts.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-one-step-solutions") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="service-card">
                            <a href="{{ url("service-d-24-7-important") }}" class="service-card__image">
                                <img src="{{ asset("/assets/images/services/service-1-6.jpg") }}" alt="24/7 Important Service ">
                                <img src="{{ asset("/assets/images/services/service-1-6.jpg") }}" alt="24/7 Important Service ">
                            </a><!-- /.service-card__image -->
                            <div class="service-card__content">
                                <div class="service-card__top">
                                    <div class="service-card__icon-box">
                                        <span class="service-card__icon"><i class="icon-7"></i></span>
                                    </div><!-- /.service-card__icon-box -->
                                    <h3 class="service-card__title">
                                        <a href="{{ url("service-d-24-7-important") }}">24/7 Important Service </a>
                                    </h3><!-- /.service-card__title -->
                                    <div class="service-card__shape"></div><!-- /.service-card__shape -->
                                </div><!-- /.service-card__top -->
                                <p class="service-card__text">Phosfluorescently maintain wireless scenarios after intermandated applications conveniently predominate.</p><!-- /.service-card__text -->
                                <a href="{{ url("service-d-24-7-important") }}" class="service-card__btn">
                                    <span class="service-card__btn__icon"><i class="icon-right-arrow-up"></i></span>
                                </a><!-- /.service-card__btn -->
                            </div><!-- /.service-card__content -->
                        </div><!-- /.service-card -->
                    </div><!-- /.item -->
                </div><!-- /.services-one__carousel -->
            </div><!-- /.container -->
        </section><!-- /.services-one section-space-top -->
        <section class="about-one section-space">
            <div class="container">
                <div class="row gutter-y-50">
                    <div class="col-lg-6 wow fadeInUp" data-wow-duration="1500ms">
                        <!-- /.about-one__image -->
                          <div >
                                <img src="{{ asset("/assets/images/about/about-4-3.png") }}" alt="about">
                            </div>
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="about-one__content">
                            <div class="sec-title @@extraClassName wow fadeInUp" data-wow-duration="1500ms">
                                <div class="sec-title__top">
                                    <h6 class="sec-title__tagline">About Us</h6><!-- /.sec-title__tagline -->
                                    <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="About Us" class="sec-title__shape">
                                </div><!-- /.sec-title__top -->
                                <h3 class="sec-title__title">Smart Logistics & Transport Solutions Company</h3><!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <p class="about-one__text wow fadeInUp" data-wow-duration="1500ms">
                                EliteWave360 Logistics is committed to delivering efficient, dependable, and customer-focused logistics solutions for businesses across industries. We specialize in transportation, freight coordination, supply chain support, and logistics management with a strong focus on service quality and operational excellence.
                            </p><!-- /.about-one__text -->
                            <div class="about-one__main-tab-box tabs-box wow fadeInUp" data-wow-duration="1500ms">
                                <ul class="tab-buttons list-unstyled">
                                    <li data-tab="#about01" class="transwide-btn tab-btn active-btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Our Mission</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Our Mission</span>
                                    </li>
                                    <li data-tab="#about02" class="transwide-btn tab-btn">
                                        <span class="transwide-btn__text transwide-btn__text--1">Our Visions</span>
                                        <span class="transwide-btn__text transwide-btn__text--2">Our Visions</span>
                                    </li>
                                </ul><!-- /.tab-buttons -->
                                <div class="tabs-content">
                                    <div class="tab active-tab fadeInUp animated" data-wow-delay="200ms" id="about01" style="display: block;">
                                        <ul class="about-one__list list-unstyled">
                                            <li>
                                                <span class="about-one__list__icon">
                                                    <i class="icon-check"></i>
                                                </span>
                                                To provide safe, timely, and cost-effective logistics solutions.
                                            </li>
                                            <li>
                                                <span class="about-one__list__icon">
                                                    <i class="icon-check"></i>
                                                </span>
                                                To ensure customer satisfaction through dependable service.
                                            </li>
                                            <li>
                                                <span class="about-one__list__icon">
                                                    <i class="icon-check"></i>
                                                </span>
                                                To drive growth through technology, teamwork, and continuous improvement.
                                            </li>
                                        </ul><!-- /.about-one__list list-unstyled -->
                                    </div><!-- /.about01-tab -->
                                    <div class="tab fadeInUp animated" data-wow-delay="200ms" id="about02" style="display: none;">
                                        <ul class="about-one__list list-unstyled">
                                            <li>
                                                <span class="about-one__list__icon">
                                                    <i class="icon-check"></i>
                                                </span>
                                               To be a trusted leader in logistics and transportation services.
                                            </li>
                                            <li>
                                                <span class="about-one__list__icon">
                                                    <i class="icon-check"></i>
                                                </span>
                                                To simplify supply chains through innovation and efficiency.
                                            </li>
                                            <li>
                                                <span class="about-one__list__icon">
                                                    <i class="icon-check"></i>
                                                </span>
                                                To deliver value through reliability, quality, and commitment.
                                            </li>
                                        </ul><!-- /.about-one__list list-unstyled -->
                                    </div><!-- /.about02-tab -->
                                </div><!-- /.tab-content -->
                            </div><!-- /.about-one__main-tab-box -->
                            <div class="about-one__info">
                                <div class="about-one__info__item wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="about-one__info__icon-box">
                                        <span class="about-one__info__icon"><i class="icon-fast"></i></span>
                                    </div><!-- /.about-one__info__icon-box -->
                                    <h3 class="about-one__info__title">Fast Reliable <br> Services</h3>
                                </div><!-- /.about-one__info__item -->
                                <div class="about-one__info__item wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="about-one__info__icon-box">
                                        <span class="about-one__info__icon"><i class="icon-certificate"></i></span>
                                    </div><!-- /.about-one__info__icon-box -->
                                    <h3 class="about-one__info__title">Shopping <br> Worldwide</h3>
                                </div><!-- /.about-one__info__item -->
                            </div><!-- /.about-one__info -->
                            <div class="about-one__button wow fadeInUp" data-wow-duration="1500ms">
                                <a href="{{ url("contact") }}" class="transwide-btn transwide-btn--black">
                                    <span class="transwide-btn__text transwide-btn__text--1">Discover More</span>
                                    <span class="transwide-btn__text transwide-btn__text--2">Discover More</span>
                                </a><!-- /.transwide-btn -->
                            </div><!-- /.about-one__button -->
                        </div><!-- /.about-one__content -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row gutter-y-50 -->
            </div><!-- /.container -->
        </section><!-- /.about-one section-space -->
        <section class="workflow-process section-space">
            <div class="workflow-process__bg" style="background-image: url(assets/images/shapes/workflow-process-bg-shape-1-1.png);"></div><!-- /.workflow-process__bg -->
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">How we Work</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="How we Work" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">A Seamless Logistics Process  <br> from Pickup to Delivery</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="row gutter-y-60">
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="workflow-process__card">
                            <div class="workflow-process__card__number"></div><!-- /.workflow-process__card__number -->
                            <div class="workflow-process__card__inner">
                                <div class="workflow-process__card__icon-box">
                                    <span class="workflow-process__card__icon"><i class="icon-package"></i></span>
                                </div><!-- /.workflow-process__card__icon-box -->
                                <h3 class="workflow-process__card__title">Pickup & Shipment Planning</h3><!-- /.workflow-process__card__title -->
                            </div><!-- /.workflow-process__card__inner -->
                            <p class="workflow-process__card__text">
                               We schedule pickups, verify shipment details, and plan the most efficient delivery route.
                            </p><!-- /.workflow-process__card__text -->
                            <div class="workflow-process__card__shape"></div><!-- /.workflow-process__card__shape -->
                        </div><!-- /.workflow-process__card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="workflow-process__card">
                            <div class="workflow-process__card__number"></div><!-- /.workflow-process__card__number -->
                            <div class="workflow-process__card__inner">
                                <div class="workflow-process__card__icon-box">
                                    <span class="workflow-process__card__icon"><i class="icon-warehouse"></i></span>
                                </div><!-- /.workflow-process__card__icon-box -->
                                <h3 class="workflow-process__card__title">Secure Handling & Warehousing</h3><!-- /.workflow-process__card__title -->
                            </div><!-- /.workflow-process__card__inner -->
                            <p class="workflow-process__card__text">
                               Your cargo is safely handled, securely stored, and prepared for seamless transportation.
                            </p><!-- /.workflow-process__card__text -->
                            <div class="workflow-process__card__shape"></div><!-- /.workflow-process__card__shape -->
                        </div><!-- /.workflow-process__card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="workflow-process__card">
                            <div class="workflow-process__card__number"></div><!-- /.workflow-process__card__number -->
                            <div class="workflow-process__card__inner">
                                <div class="workflow-process__card__icon-box">
                                    <span class="workflow-process__card__icon"><i class="icon-cargo-truck"></i></span>
                                </div><!-- /.workflow-process__card__icon-box -->
                                <h3 class="workflow-process__card__title">Transportation & On-Time Delivery</h3><!-- /.workflow-process__card__title -->
                            </div><!-- /.workflow-process__card__inner -->
                            <p class="workflow-process__card__text">
                                Leveraging our nationwide logistics network, we ensure secure, timely delivery with real-time shipment visibility.
                            </p><!-- /.workflow-process__card__text -->
                            <div class="workflow-process__card__shape"></div><!-- /.workflow-process__card__shape -->
                        </div><!-- /.workflow-process__card -->
                    </div><!-- /.col-lg-4 col-md-6 -->
                </div><!-- /.row gutter-y-60 -->
            </div><!-- /.container -->
            <img src="{{ asset("/assets/images/shapes/workflow-process-shape-1-1.png") }}" alt="shape" class="workflow-process__shape-1">
            <img src="{{ asset("/assets/images/shapes/workflow-process-shape-1-2.png") }}" alt="shape" class="workflow-process__shape-2">
        </section><!-- /.workflow-process section-space -->
        <section class="testimonials-one section-space-top">
            <div class="testimonials-one__bg transwide-jarallax" data-jarallax data-speed="0.3s" style="background-image: url(assets/images/backgrounds/testimonials-bg-1-1.jpg);"></div><!-- /.testimonials-one__bg -->
            <div class="testimonials-one__image">
                <img src="{{ asset("/assets/images/testimonials/ew-Parcel.png") }}" alt="testimonial">
            </div><!-- /.testimonials-one__image -->
            <div class="container">
                <div class="row gutter-y-30">
                    <div class="col-xl-5 ms-xl-auto">
                        <div class="testimonials-one__content">
                            <div class="sec-title  wow fadeInUp" data-wow-duration="1500ms">
                                <div class="sec-title__top">
                                    <h6 class="sec-title__tagline">Testimonials</h6><!-- /.sec-title__tagline -->
                                    <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="Testimonials" class="sec-title__shape">
                                </div><!-- /.sec-title__top -->
                                <h3 class="sec-title__title">See what People are <br> Talking About?</h3><!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <div class="transwide-stretch-element-inside-column">
                                <div class="testimonials-one__carousel transwide-owl__carousel transwide-owl__carousel--with-shadow owl-theme owl-carousel" data-owl-options='{
                            "items": 1,
                            "margin": 30,
                            "smartSpeed": 700,
                            "loop": true,
                            "autoplay": 600,
                            "nav": false,
                            "dots": false,
                            "navText": ["<i class=\"icon-left-arrow\"></i>","<i class=\"icon-right-arrow\"></i>"],
                            "responsive":{
                                "0":{
                                    "items": 1,
                                    "margin": 10
                                },
                                "576":{
                                    "items": 1.2
                                },
                                "768":{
                                    "items": 1.45
                                },
                                "992":{
                                    "items": 1.8
                                },
                                "1200":{
                                    "items": 1.1
                                },
                                "1300":{
                                    "items": 1.2
                                },
                                "1400":{
                                    "items": 1.2
                                },
                                "1600":{
                                    "items": 1.4
                                },
                                "1800":{
                                    "items": 1.73
                                }
                            }
                            }'>
                                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                        <div class="testimonial-card">
                                            <div class="testimonial-card__content">
                                                <h3 class="testimonial-card__title">Reliable & On-Time</h3><!-- /.testimonial-card__title -->
                                                <p class="testimonial-card__quote">"EliteWave360 has been a reliable logistics partner for our business. Every shipment arrives safely and on schedule."</p><!-- /.testimonial-card__quote -->
                                                <div class="testimonial-card__info">
                                                    <div class="testimonial-card__info__inner">
                                                        <div class="testimonial-card__image">
                                                            <img src="{{ asset("/assets/images/testimonials/testimonial-4-1.jpg") }}" alt="Imran Khan Jee" width="100" height="100">
                                                        </div><!-- /.testimonial-card__image -->
                                                        <div class="testimonial-card__identity">
                                                            <h5 class="testimonial-card__name">Imran Khan</h5>
                                                            <p class="testimonial-card__designation">Cuir Galerie.com</p>
                                                            <div class="transwide-ratings">
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                            </div><!-- /.transwide-ratings -->
                                                        </div><!-- /.testimonial-card__identity -->
                                                    </div><!-- /.testimonial-card__info__inner -->
                                                    <div class="testimonial-card__icon-box">
                                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                                    </div><!-- /.testimonial-card__icon-box -->
                                                </div><!-- /.testimonial-card__info -->
                                            </div><!-- /.testimonial-card__content -->
                                        </div><!-- /.testimonial-card -->
                                    </div><!-- /.owl-slide-item -->
                                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                        <div class="testimonial-card">
                                            <div class="testimonial-card__content">
                                                <h3 class="testimonial-card__title">Excellent Customer Support</h3><!-- /.testimonial-card__title -->
                                                <p class="testimonial-card__quote">"Their team is always responsive and keeps us informed throughout the shipment. A dependable logistics partner."</p><!-- /.testimonial-card__quote -->
                                                <div class="testimonial-card__info">
                                                    <div class="testimonial-card__info__inner">
                                                        <div class="testimonial-card__image">
                                                            <img src="{{ asset("/assets/images/testimonials/testimonial-4-4.png") }}" alt="Sharique">
                                                        </div><!-- /.testimonial-card__image -->
                                                        <div class="testimonial-card__identity">
                                                            <h5 class="testimonial-card__name">Sharique</h5>
                                                            <p class="testimonial-card__designation">SRK Impex</p>
                                                            <div class="transwide-ratings">
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                            </div><!-- /.transwide-ratings -->
                                                        </div><!-- /.testimonial-card__identity -->
                                                    </div><!-- /.testimonial-card__info__inner -->
                                                    <div class="testimonial-card__icon-box">
                                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                                    </div><!-- /.testimonial-card__icon-box -->
                                                </div><!-- /.testimonial-card__info -->
                                            </div><!-- /.testimonial-card__content -->
                                        </div><!-- /.testimonial-card -->
                                    </div><!-- /.owl-slide-item -->
                                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                        <div class="testimonial-card">
                                            <div class="testimonial-card__content">
                                                <h3 class="testimonial-card__title">Smooth Logistics Experience</h3><!-- /.testimonial-card__title -->
                                                <p class="testimonial-card__quote">"From pickup to delivery, the entire process was seamless. Professional service with great attention to detail."
 </p><!-- /.testimonial-card__quote -->
                                                <div class="testimonial-card__info">
                                                    <div class="testimonial-card__info__inner">
                                                        <div class="testimonial-card__image">
                                                            <img src="{{ asset("/assets/images/testimonials/testimonial-client-1-3.jpg") }}" alt="Kevin Martin">
                                                        </div><!-- /.testimonial-card__image -->
                                                        <div class="testimonial-card__identity">
                                                            <h5 class="testimonial-card__name">Kevin Martin</h5>
                                                            <p class="testimonial-card__designation">Customer</p>
                                                            <div class="transwide-ratings">
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                            </div><!-- /.transwide-ratings -->
                                                        </div><!-- /.testimonial-card__identity -->
                                                    </div><!-- /.testimonial-card__info__inner -->
                                                    <div class="testimonial-card__icon-box">
                                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                                    </div><!-- /.testimonial-card__icon-box -->
                                                </div><!-- /.testimonial-card__info -->
                                            </div><!-- /.testimonial-card__content -->
                                        </div><!-- /.testimonial-card -->
                                    </div><!-- /.owl-slide-item -->
                                    <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                        <div class="testimonial-card">
                                            <div class="testimonial-card__content">
                                                <h3 class="testimonial-card__title">Trusted Business Partner</h3><!-- /.testimonial-card__title -->
                                                <p class="testimonial-card__quote">"EliteWave360 understands our logistics needs and consistently delivers quality service. Highly recommended for business shipments."</p><!-- /.testimonial-card__quote -->
                                                <div class="testimonial-card__info">
                                                    <div class="testimonial-card__info__inner">
                                                        <div class="testimonial-card__image">
                                                            <img src="{{ asset("/assets/images/testimonials/testimonial-client-1-4.jpg") }}" alt="Jane Cooper">
                                                        </div><!-- /.testimonial-card__image -->
                                                        <div class="testimonial-card__identity">
                                                            <h5 class="testimonial-card__name">Jane Cooper</h5>
                                                            <p class="testimonial-card__designation">Customer</p>
                                                            <div class="transwide-ratings">
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                                <span class="transwide-ratings__icon"><i class="fas fa-star"></i></span>
                                                            </div><!-- /.transwide-ratings -->
                                                        </div><!-- /.testimonial-card__identity -->
                                                    </div><!-- /.testimonial-card__info__inner -->
                                                    <div class="testimonial-card__icon-box">
                                                        <span class="testimonial-card__icon"><i class="icon-quote"></i></span>
                                                    </div><!-- /.testimonial-card__icon-box -->
                                                </div><!-- /.testimonial-card__info -->
                                            </div><!-- /.testimonial-card__content -->
                                        </div><!-- /.testimonial-card -->
                                    </div><!-- /.owl-slide-item -->
                                </div><!-- /.testimonials-one__carousel -->
                            </div><!-- /.transwide-stretch-element-inside-column -->
                        </div><!-- /.testimonials-one__content -->
                    </div><!-- /.col-xl-5 ms-xl-auto -->
                </div><!-- /.row gutter-y-30 -->
            </div><!-- /.container -->
            <div class="testimonials-one__shape">
                <img src="{{ asset("/assets/images/shapes/testimonial-shape-1-1.png") }}" alt="shape">
            </div><!-- /.testimonials-one__shape -->
        </section><!-- /.testimonials-one section-space-top -->
        <section class="pricing-one section-space">
            <div class="container">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                    <div class="sec-title__top">
                        <h6 class="sec-title__tagline">Cargo Plan</h6><!-- /.sec-title__tagline -->
                        <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="Cargo Plan" class="sec-title__shape">
                    </div><!-- /.sec-title__top -->
                    <h3 class="sec-title__title">Choose Your Plan <br> According To You Need</h3><!-- /.sec-title__title -->
                </div><!-- /.sec-title -->
                <div class="row gutter-y-30">
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="pricing-one__card">
                            <svg class="pricing-one__card__category-bg" viewBox="0 0 311 457" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 0H311V457H45V183.647C45 179.473 42.9954 175.552 39.6114 173.108L5.38862 148.392C2.00456 145.948 0 142.027 0 137.853V0Z" />
                            </svg>
                            <h3 class="pricing-one__card__category">Our Fleet</h3><!-- /.pricing-category -->
                            <div class="pricing-one__card__content">
                                <h2 class="pricing-one__card__price">Right Vehicle</h2><!-- /.pricing-price -->
                               <p class="pricing-one__card__duration"></p> <!-- /.pricing-duration -->
                                <ul class="pricing-one__card__list list-unstyled">
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Single Axle Truck – Capacity up to 7 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Multi Axle Truck (10 MT) – Capacity up to 10 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Multi Axle Truck (14 MT) – Capacity up to 14 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Multi Axle Truck (17 MT) – Capacity up to 17 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        22 Ft Truck – Capacity up to 7 MT
                                    </li>
                                </ul><!-- /.pricing-list -->
                            </div><!-- /.pricing-one__card__content -->
                        </div><!-- /.pricing-card -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="pricing-one__card">
                            <svg class="pricing-one__card__category-bg" viewBox="0 0 311 457" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 0H311V457H45V183.647C45 179.473 42.9954 175.552 39.6114 173.108L5.38862 148.392C2.00456 145.948 0 142.027 0 137.853V0Z" />
                            </svg>
                            <h3 class="pricing-one__card__category">Our Reach</h3><!-- /.pricing-category -->
                            <div class="pricing-one__card__content">
                                <h2 class="pricing-one__card__price">
                                    <!-- <span class="pricing-one__card__price__dollar">$</span>
                                    <span>30.00</span> -->
                                    Right Capacity
                                </h2><!-- /.pricing-price -->
                                <p class="pricing-one__card__duration"></p><!-- /.pricing-duration -->
                                <ul class="pricing-one__card__list list-unstyled">
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        18 Ft Truck – Capacity up to 6 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Eicher 19 Ft (7 MT) – Capacity up to 7 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Eicher 19 Ft (8 MT) – Capacity up to 8 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Eicher 19 Ft (9 MT) – Capacity up to 9 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Eicher 17 Ft – Capacity up to 5 MT
                                    </li>
                                </ul><!-- /.pricing-list -->
                            </div><!-- /.pricing-one__card__content -->
                        </div><!-- /.pricing-card -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="pricing-one__card">
                            <svg class="pricing-one__card__category-bg" viewBox="0 0 311 457" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 0H311V457H45V183.647C45 179.473 42.9954 175.552 39.6114 173.108L5.38862 148.392C2.00456 145.948 0 142.027 0 137.853V0Z" />
                            </svg>
                            <h3 class="pricing-one__card__category">Our Commitment</h3><!-- /.pricing-category -->
                            <div class="pricing-one__card__content">
                                <h2 class="pricing-one__card__price">
                                    <!-- <span class="pricing-one__card__price__dollar">$</span>
                                    <span>60.00</span> -->
                                    Right Delivery
                                </h2><!-- /.pricing-price -->
                                <p class="pricing-one__card__duration"></p><!-- /.pricing-duration -->
                                <ul class="pricing-one__card__list list-unstyled">
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Eicher 14 Ft – Capacity up to 4 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Tata 407 – Capacity up to 2.5 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Mahindra Bolero Pickup – Capacity up to 1.5 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Tata Dost – Capacity up to 1 MT
                                    </li>
                                    <li>
                                        <span class="pricing-one__card__list__icon">
                                            <i class="icon-check"></i>
                                        </span>
                                        Tata Ace (Chota Hathi) – Capacity up to 850 Kgs
                                    </li>
                                </ul><!-- /.pricing-list -->
                            </div><!-- /.pricing-one__card__content -->
                        </div><!-- /.pricing-card -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                </div><!-- /.row gutter-y-30 -->
            </div><!-- /.container -->
        </section><!-- /.pricing-one section-space -->
        <section class="projects-one section-space-top">
            <div class="projects-one__bg">
                <div class="projects-one__bg__main" style="background-image: url(assets/images/shapes/projects-bg-shape-1-1.png);"></div>
            </div><!-- /.projects-one__bg -->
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
        </section><!-- /.projects-one section-space-top -->
        <section class="why-choose-one section-space">
            <div class="container">
                <div class="row gutter-y-40">
                    <div class="col-lg-6">
                        <div class="why-choose-one__content">
                            <div class="sec-title @@extraClassName wow fadeInUp" data-wow-duration="1500ms">
                                <div class="sec-title__top">
                                    <h6 class="sec-title__tagline">Why Choose Us</h6><!-- /.sec-title__tagline -->
                                    <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="Why Choose Us" class="sec-title__shape">
                                </div><!-- /.sec-title__top -->
                                <h3 class="sec-title__title">Why Choose EliteWave360 Logistics?</h3><!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <p class="why-choose-one__text wow fadeInUp" data-wow-duration="1500ms">
                                At EliteWave360 Logistics, we understand that logistics is more than moving cargo—it's about keeping your business running without interruptions. With a customer-first approach, we provide reliable logistics solutions that are secure, efficient and tailored to your business needs
                            </p><!-- /.why-choose-one__text -->
                            <div class="why-choose-one__inner">
                                <div class="why-choose-one__card wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms" style="--accent-color: #06416F">
                                    <div class="why-choose-one__card__icon-box" style="--accent-color: #06416F">
                                        <span class="why-choose-one__card__icon"><i class="icon-box"></i></span>
                                    </div><!-- /.why-choose-one__card__icon-box -->
                                    <h3 class="why-choose-one__card__title">Packaging and <br> Distribution</h3><!-- /.why-choose-one__card__title -->
                                    <p class="why-choose-one__card__text" style="--text-color: #95B7D1">
                                       Secure packaging and efficient distribution to ensure every shipment arrives safely and on time.
                                    </p><!-- /.why-choose-one__card__text -->
                                </div><!-- /.why-choose-one__card -->
                                <div class="why-choose-one__card wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms" style="--accent-color: #DD111E">
                                    <div class="why-choose-one__card__icon-box" style="--accent-color: #DD111E">
                                        <span class="why-choose-one__card__icon"><i class="icon-7"></i></span>
                                    </div><!-- /.why-choose-one__card__icon-box -->
                                    <h3 class="why-choose-one__card__title">24/7 Customer Support</h3><!-- /.why-choose-one__card__title -->
                                    <p class="why-choose-one__card__text" style="--text-color: #ffffff">
                                        Round-the-clock support with real-time updates and prompt assistance for every shipment.
                                    </p><!-- /.why-choose-one__card__text -->
                                </div><!-- /.why-choose-one__card -->
                            </div><!-- /.why-choose-one__inner -->
                            <div class="why-choose-one__shape"></div><!-- /.why-choose-one__shape -->
                        </div><!-- /.why-choose-one__content -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="why-choose-one__image">
                            <img src="{{ asset("/assets/images/resources/why-choose-1-2.png") }}" alt="why choose">
                            <div class="why-choose-one__image__shape"></div><!-- /.why-choose-one__image__shape -->
                        </div><!-- /.why-choose-one__image -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row gutter-y-40 -->
            </div><!-- /.container -->
        </section><!-- /.why-choose-one section-space -->
        <section class="quote-request section-space">
            <div class="container">
                <div class="row gutter-y-50 align-items-end">
                    <div class="col-lg-6">
                        <div class="quote-request__content">
                            <div class="sec-title @@extraClassName wow fadeInUp" data-wow-duration="1500ms">
                                <div class="sec-title__top">
                                    <h6 class="sec-title__tagline">Get Product Quote</h6><!-- /.sec-title__tagline -->
                                    <img src="{{ asset("/assets/images/shapes/sec-title-shape-1-1.png") }}" alt="Get Product Quote" class="sec-title__shape">
                                </div><!-- /.sec-title__top -->
                                <h3 class="sec-title__title">Request A Quote</h3><!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <div class="quote-request__form wow fadeInUp" data-wow-duration="1500ms">
                                <form action="{{ route('quote.submit') }}" method="POST" class="form-one">
                                    @csrf
                                    <div class="form-one__group">
                                        <div class="form-one__control">
                                            <input type="email" name="email" placeholder="Email Address" required>
                                        </div>
                                        <div class="form-one__control">
                                            <input type="tel" name="phone" placeholder="Phone" required>
                                        </div>
                                        <div class="form-one__control">
                                            <input type="text" name="departure" placeholder="Departure" required>
                                        </div>
                                        <div class="form-one__control">
                                            <input type="text" name="delivery_city" placeholder="Delivery City" required>
                                        </div>
                                        <div class="form-one__control">
                                            <input type="text" name="weight" placeholder="Weight">
                                        </div>
                                        <div class="form-one__control">
                                            <input type="text" name="height" placeholder="Height">
                                        </div>
                                        <div class="form-one__control form-one__control--full">
                                            <textarea name="message" placeholder="Write a Message"></textarea>
                                        </div>
                                        <div class="form-one__control form-one__control--full">
                                            <button type="submit" class="transwide-btn">
                                                <span class="transwide-btn__text transwide-btn__text--1">Get A Quote Now</span>
                                                <span class="transwide-btn__text transwide-btn__text--2">Get A Quote Now</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                {{-- Success/Error Message --}}
                                @if(session('success'))
                                    <div class="alert alert-success mt-3">{{ session('success') }}</div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger mt-3">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="result"></div><!-- /.result -->
                            </div><!-- /.quote-request__form -->
                        </div><!-- /.quote-request__content -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="quote-request__funfact-box">
                            <div class="quote-request__funfact-inner">
                                <div class="quote-request__funfact-grid">
                                    <div class="quote-request__funfact wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                        <div class="quote-request__funfact__icon-box">
                                            <span class="quote-request__funfact__icon"><i class="icon-cargo-truck"></i></span>
                                        </div><!-- /.quote-request__funfact__icon-box -->
                                        <h4 class="quote-request__funfact__count count-box">9 MT – 100 MT</h4><!-- /.quote-request__funfact__count -->
                                        <p class="quote-request__funfact__text">Carrying <br> Capacity</p><!-- /.quote-request__funfact__text -->
                                    </div><!-- /.quote-request__funfact -->
                                    <div class="quote-request__funfact wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                        <div class="quote-request__funfact__icon-box">
                                            <span class="quote-request__funfact__icon"><i class="icon-multiple-people"></i></span>
                                        </div><!-- /.quote-request__funfact__icon-box -->
                                        <h4 class="quote-request__funfact__count count-box">
                                           24×7
                                        </h4><!-- /.quote-request__funfact__count -->
                                        <p class="quote-request__funfact__text">Customer <br> Support & Shipment Assistance</p><!-- /.quote-request__funfact__text -->
                                    </div><!-- /.quote-request__funfact -->
                                    <div class="quote-request__funfact wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                        <div class="quote-request__funfact__icon-box">
                                            <span class="quote-request__funfact__icon"><i class="icon-picup"></i></span>
                                        </div><!-- /.quote-request__funfact__icon-box -->
                                        <h4 class="quote-request__funfact__count count-box">
                                          FTL & PTL
                                        </h4><!-- /.quote-request__funfact__count -->
                                        <p class="quote-request__funfact__text">Freight <br> Customized Cargo Solutions</p><!-- /.quote-request__funfact__text -->
                                    </div><!-- /.quote-request__funfact -->
                                    <div class="quote-request__funfact wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                        <div class="quote-request__funfact__icon-box">
                                            <span class="quote-request__funfact__icon"><i class="icon-box"></i></span>
                                        </div><!-- /.quote-request__funfact__icon-box -->
                                        <h4 class="quote-request__funfact__count count-box">
                                           Real-Time
                                        </h4><!-- /.quote-request__funfact__count -->
                                        <p class="quote-request__funfact__text">Tracking <br> Complete Shipment Visibility</p><!-- /.quote-request__funfact__text -->
                                    </div><!-- /.quote-request__funfact -->
                                </div><!-- /.quote-request__funfact-grid -->
                                <div class="satisfied-customers wow fadeInUp" data-wow-duration="1500ms">
                                    <div class="satisfied-customers__inner">
                                        <div class="satisfied-customers__image">
                                            <img src="{{ asset("/assets/images/resources/customer-1-1.png") }}" alt="customer">
                                            <img src="{{ asset("/assets/images/resources/customer-1-2.png") }}" alt="customer">
                                            <img src="{{ asset("/assets/images/resources/customer-1-3.png") }}" alt="customer">
                                            <img src="{{ asset("/assets/images/resources/customer-1-4.png") }}" alt="customer">
                                            <img src="{{ asset("/assets/images/resources/customer-1-5.png") }}" alt="customer">
                                            <img src="{{ asset("/assets/images/resources/customer-1-6.png") }}" alt="customer">
                                        </div><!-- /.satisfied-customers__image -->
                                        <h3 class="satisfied-customers__count count-box">
                                            <span class="count-text" data-stop="5" data-speed="1500">0</span>
                                            <span>K+</span>
                                        </h3><!-- /.satisfied-customers__count -->
                                    </div><!-- /.satisfied-customers__inner -->
                                    <h3 class="satisfied-customers__title">Satisfied Customers</h3><!-- /.satisfied-customers__title -->
                                </div><!-- /.satisfied-customers -->
                            </div><!-- /.quote-request__funfact-inner -->
                            <div class="quote-request__funfact-shape"></div><!-- /.quote-request__funfact-shape -->
                        </div><!-- /.quote-request__funfact-box -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row gutter-y-50 -->
            </div><!-- /.container -->
            <div class="quote-request__bg" style="background-image: url(assets/images/resources/quote-request-1-1.jpg);"></div><!-- /.quote-request__bg -->
            <img src="{{ asset("/assets/images/shapes/new_truck_3.png") }}" style="width: 400px;
    bottom: -10px;" alt="shape" class="quote-request__shape-1">
            <img src="{{ asset("/assets/images/shapes/quote-request-shape-1-2.png") }}" alt="shape" class="quote-request__shape-2">
        </section><!-- /.quote-request section-space -->
         <section style="margin-top:90px;">
        <div class="client-carousel client-carousel--with-nav section-space">
            <div class="container">
                <div class="client-carousel__content">
                    <div class="client-carousel__custome-navs"></div><!-- /.client-carousel__custome-navs -->
                </div><!-- /.client-carousel__content -->
                <div class="client-carousel__carousel transwide-owl__carousel owl-theme owl-carousel" data-owl-options='{
                    "items": 5,
                    "margin": 65,
                    "smartSpeed": 700,
                    "loop":true,
                    "autoplay": 6000,
                    "nav":false,
                    "dots":false,
                    "navContainer": ".client-carousel__custome-navs",
                    "navText": ["<i class=\"fas fa-chevron-left\"></i>","<i class=\"fas fa-chevron-right\"></i>"],
                    "responsive":{
                        "0":{
                            "items": 2,
                            "margin": 40
                        },
                        "500":{
                            "items": 3,
                            "margin": 40
                        },
                        "768":{
                            "items": 3,
                            "margin": 80
                        },
                        "992":{
                            "items": 4,
                            "margin": 60
                        },
                        "1200":{
                            "items": 5,
                            "margin": 109
                        }
                    }
                    }'>
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-1.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                        <img src="{{ asset("/assets/images/customers/client-1.jpg") }}" alt="EliteWave 360" class="client-carousel__hover-image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-2.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-3.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                      <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-4.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-26.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-6.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    <!-- /    <img src="{{ asset("/assets/images/brand/brand-1-1-hover.png") }}" alt="EliteWave 360" class="client-carousel__hover-image"> -->
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-7.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-8.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-9.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-10.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-11.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-12.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-13.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-14.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-16.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-17.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-18.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-19.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-20.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-21.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-22.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-5.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-23.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-24.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-25.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-27.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-28.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-29.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-30.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-31.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-32.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-33.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-34.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-35.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-36.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-37.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-38.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-39.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-40.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                    <div class="client-carousel__item">
                        <img src="{{ asset("/assets/images/customers/client-41.jpg") }}" alt="EliteWave 360" class="client-carousel__image">
                    </div><!-- /.owl-slide-item-->
                                
                </div><!-- /.client-carousel__carousel -->
            </div><!-- /.container -->
        </div><!-- /.client-carousel -->
</section>
<div style="display:flex;justify-content:center;align-items:center;margin-bottom:70px;">
 <h3 class="sec-title__title">Our Service Locations across India</h3><!-- /.sec-title__title -->
 </div>
<div class="ticker">
        <div class="ticker-track" id="cityTicker"><span class="ticker-item"><span class="dot"></span>New Delhi</span><span class="ticker-item"><span class="dot"></span>Mumbai</span><span class="ticker-item"><span class="dot"></span>Bangalore</span><span class="ticker-item"><span class="dot"></span>Chennai</span><span class="ticker-item"><span class="dot"></span>Hyderabad</span><span class="ticker-item"><span class="dot"></span>Pune</span><span class="ticker-item"><span class="dot"></span>Ahmedabad</span><span class="ticker-item"><span class="dot"></span>Kolkata</span><span class="ticker-item"><span class="dot"></span>Jaipur</span><span class="ticker-item"><span class="dot"></span>Surat</span><span class="ticker-item"><span class="dot"></span>Amritsar</span><span class="ticker-item"><span class="dot"></span>Agra</span><span class="ticker-item"><span class="dot"></span>Lucknow</span><span class="ticker-item"><span class="dot"></span>Ludhiana</span><span class="ticker-item"><span class="dot"></span>Dehradun</span><span class="ticker-item"><span class="dot"></span>Faridabad</span><span class="ticker-item"><span class="dot"></span>Indore</span><span class="ticker-item"><span class="dot"></span>Coimbatore</span><span class="ticker-item"><span class="dot"></span>Nagpur</span><span class="ticker-item"><span class="dot"></span>Vadodara</span><span class="ticker-item"><span class="dot"></span>Chandigarh</span><span class="ticker-item"><span class="dot"></span>Bhopal</span><span class="ticker-item"><span class="dot"></span>Patna</span><span class="ticker-item"><span class="dot"></span>Noida</span><span class="ticker-item"><span class="dot"></span>Gurgaon</span><span class="ticker-item"><span class="dot"></span>Rajkot</span><span class="ticker-item"><span class="dot"></span>New Delhi</span><span class="ticker-item"><span class="dot"></span>Mumbai</span><span class="ticker-item"><span class="dot"></span>Bangalore</span><span class="ticker-item"><span class="dot"></span>Chennai</span><span class="ticker-item"><span class="dot"></span>Hyderabad</span><span class="ticker-item"><span class="dot"></span>Pune</span><span class="ticker-item"><span class="dot"></span>Ahmedabad</span><span class="ticker-item"><span class="dot"></span>Kolkata</span><span class="ticker-item"><span class="dot"></span>Jaipur</span><span class="ticker-item"><span class="dot"></span>Surat</span><span class="ticker-item"><span class="dot"></span>Amritsar</span><span class="ticker-item"><span class="dot"></span>Agra</span><span class="ticker-item"><span class="dot"></span>Lucknow</span><span class="ticker-item"><span class="dot"></span>Ludhiana</span><span class="ticker-item"><span class="dot"></span>Dehradun</span><span class="ticker-item"><span class="dot"></span>Faridabad</span><span class="ticker-item"><span class="dot"></span>Indore</span><span class="ticker-item"><span class="dot"></span>Coimbatore</span><span class="ticker-item"><span class="dot"></span>Nagpur</span><span class="ticker-item"><span class="dot"></span>Vadodara</span><span class="ticker-item"><span class="dot"></span>Chandigarh</span><span class="ticker-item"><span class="dot"></span>Bhopal</span><span class="ticker-item"><span class="dot"></span>Patna</span><span class="ticker-item"><span class="dot"></span>Noida</span><span class="ticker-item"><span class="dot"></span>Gurgaon</span><span class="ticker-item"><span class="dot"></span>Rajkot</span></div>
      </div>

    <x-footer />
    <x-mobileMenu />
    <x-searchPopup />
    <x-scroll-to-top />
@endsection

<script>
// Tracking CSRF token
var trackingCsrfToken = '{{ csrf_token() }}';
var trackingUrl = '{{ route("track") }}';

function toggleTrackingPanel() {
    var panel = document.getElementById('trackingPanel');
    if (panel.classList.contains('open')) {
        panel.classList.remove('open');
        setTimeout(function() {
            panel.style.display = 'none';
        }, 300);
    } else {
        panel.style.display = 'block';
        setTimeout(function() {
            panel.classList.add('open');
        }, 10);
        setTimeout(function() {
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('trackingForm');
    var input = document.getElementById('trackingCode');
    var error = document.getElementById('trackingError');
    var trackBtn = document.getElementById('trackBtn');

    if (!form) return;

    function normalizeTrackingDigits(value) {
        return String(value || '').replace(/\D/g, '').slice(0, 12);
    }

    function applyTrackingInputValue(el) {
        el.value = normalizeTrackingDigits(el.value);
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        applyTrackingInputValue(input);
        var code = input.value;
        error.classList.remove('show');
        input.classList.remove('error');
        error.textContent = '';

        if (!code) {
            showError('Please enter a tracking number.');
            return;
        }

        if (!/^\d{12}$/.test(code)) {
            showError('Tracking number must be exactly 12 digits. Spaces from GCN copy are removed automatically.');
            return;
        }

        // Redirect to dedicated tracking page
        window.location.href = "{{ route('tracking.page') }}?code=" + code;
    });

    input.addEventListener('input', function() {
        applyTrackingInputValue(this);
        error.classList.remove('show');
        input.classList.remove('error');
    });

    input.addEventListener('paste', function() {
        var el = this;
        setTimeout(function() {
            applyTrackingInputValue(el);
        }, 0);
    });

    function showError(msg) {
        error.textContent = msg;
        error.classList.add('show');
        input.classList.add('error');
    }
});
</script>
@if(!empty($featuredVehicles) || !empty($featuredRail) || !empty($featuredAir))
<script src="{{ asset('/assets/js/vehicle-catalog.js') }}?v=20261202a"></script>
@endif
