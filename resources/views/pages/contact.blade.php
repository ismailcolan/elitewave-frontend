@extends('layouts.layout5')
@php
    $title = 'Contact Us';
    $subtitle = 'Contact Us';
@endphp
@section('title', 'Contact Us || Elite Wave 360 || Professional Transportation & Logistics')
@section('content')
<style>
.contact-page__info__link{
font-size: 16px;
}
</style>
    <section class="contact-page section-space-top">
        <div class="container">
            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                <div class="sec-title__top">
                    <h6 class="sec-title__tagline">Contact with us</h6><!-- /.sec-title__tagline -->
                    <img src="{{ asset('/assets/images/shapes/sec-title-shape-1-1.png') }}" alt="Contact with us" class="sec-title__shape">
                </div><!-- /.sec-title__top -->
                <h3 class="sec-title__title">Feel Free to Write <br> Us Anytime</h3><!-- /.sec-title__title -->
            </div><!-- /.sec-title -->
            <div class="row gutter-y-50">
                <div class="col-lg-6">
                    <div class="contact-page__image">
                        <img src="{{ asset('/assets/images/resources/contact-1-6.png') }}" alt="contact" class="wow fadeInUp" data-wow-duration="1500ms">
                    </div><!-- /.contact-page__image -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="contact-page__content">
                        <ul class="contact-page__info list-unstyled">
                            <li>
                                <span class="contact-page__info__icon">
                                    <i class="icon-phone-2"></i>
                                </span><!-- /.contact-page__info__icon -->
                                <div class="contact-page__info__content">
                                    <h4 class="contact-page__info__title">Call for Details?</h4>
                                    <a href="{{ url('tel:+91 9840859711') }}" class="contact-page__info__link"> +91 9840859711</a> <br>
                                     <a href="{{ url('tel:+91 9382307611') }}" class="contact-page__info__link"> +91 9382307611</a><br>
                                     <a href="{{ url('tel:+91 9952918211') }}" class="contact-page__info__link"> +91 9952918211</a>
                                </div><!-- /.contact-page__info__content -->
                            </li>
                            <li>
                                <span class="contact-page__info__icon">
                                    <i class="icon-email"></i>
                                </span><!-- /.contact-page__info__icon -->
                                <div class="contact-page__info__content">
                                    <h4 class="contact-page__info__title">Send Email</h4>
                                    <a href="{{ url('mailto:info@elitewave360.in') }}" class="contact-page__info__link">info@elitewave360.in</a>
                                     <a href="{{ url('mailto:athar@elitewave360.in') }}" class="contact-page__info__link">athar@elitewave360.in</a>
                                </div><!-- /.contact-page__info__content -->
                            </li>
                            <li>
                                <span class="contact-page__info__icon">
                                    <i class="icon-location"></i>
                                </span><!-- /.contact-page__info__icon -->
                                <div class="contact-page__info__content">
                                    <h4 class="contact-page__info__title">Visit Anytime</h4>
                                    <a href="https://maps.app.goo.gl/pbb1F3Cd4zRRVCFk6" class="contact-page__info__link">#10/35, M.V.Badran Street, <br> Anaikar Complex 2nd Floor, <br>
                                     Naval Hospital Road,  <br> Periamet, Chennai - 600 003</a>
                                </div><!-- /.contact-page__info__content -->
                            </li>
                        </ul><!-- /.contact-page__info -->
                        <div class="contact-page__form">
                            <h3 class="contact-page__form__title wow fadeInUp" data-wow-duration="1500ms">Get In Touch with Us and Enjoy <br> Top-Notch Support</h3>
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <form action="{{ route('contact') }}" method="POST" class="form-one wow fadeInUp" data-wow-duration="1500ms">
                                @csrf
                                <div class="form-one__group">
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="name" placeholder="Your Name" value="{{ old('name') }}" required>
                                    </div>
                                    <div class="form-one__control form-one__control--full">
                                        <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required>
                                    </div>
                                    <div class="form-one__control form-one__control--full">
                                        <textarea name="message" placeholder="Write Message . . ." required>{{ old('message') }}</textarea>
                                    </div>
                                    <div class="form-one__control contact-page__form__button form-one__control--full">
                                        <button type="submit" class="transwide-btn">
                                            <span class="transwide-btn__text transwide-btn__text--1">Send Message</span>
                                            <span class="transwide-btn__text transwide-btn__text--2">Send Message</span>
                                        </button>
                                    </div>
                                </div>
                            </form><!-- /.form-one -->
                            <div class="result"></div><!-- /.result -->
                        </div><!-- /.contact-page__form -->
                    </div><!-- /.contact-page__content -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row gutter-y-50 -->
        </div><!-- /.container -->
    </section><!-- /.contact-page section-space-top -->

    <section class="contact-map">
        <div class="container-fluid">
            <div class="google-map google-map__contact">
                <iframe title="template google map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.2555179303085!2d80.2669001!3d13.082986!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b20a14114cd299f%3A0x5add94ec2de7baa2!2sEliteWave360%20Logistics!5e0!3m2!1sen!2sin!4v1785136709604!5m2!1sen!2sin" class="map__contact" allowfullscreen></iframe>
                                
                     
                                
            </div><!-- /.google-map -->
        </div><!-- /.container-fluid -->
    </section><!-- /.contact-map -->

<x-footer />
<x-mobileMenu />
<x-searchPopup />
<x-scroll-to-top />
@endsection

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif