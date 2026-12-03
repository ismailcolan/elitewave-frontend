@extends('layouts.layout5')
@php
    $title = 'Rail Transport';
    $subtitle = 'Rail Transport';
@endphp
@section('title', 'Rail Transport || Elite Wave 360')
@section('content')
    <link rel="stylesheet" href="{{ asset('/assets/css/vehicle-catalog.css') }}?v=20261202d">
    <section class="section-space">
        <div class="container">
            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                <div class="sec-title__top">
                    <h6 class="sec-title__tagline">Rail services</h6>
                    <img src="{{ asset('/assets/images/shapes/sec-title-shape-1-1.png') }}" alt="" class="sec-title__shape">
                </div>
                <h3 class="sec-title__title">Choose a Train Service for Your Cargo</h3>
            </div>
            <p class="text-center mb-4 wow fadeInUp" data-wow-duration="1500ms">
                Browse rail service types we support. Select a service and request a quote for your route and load.
            </p>

            <div class="ew-vcatalog ew-vcatalog--rail" data-ew-vcatalog id="find-rail-service">
                <div class="ew-vcatalog__actions">
                    <a href="{{ route('transport.road') }}" class="transwide-btn transwide-btn--black">
                        <span class="transwide-btn__text transwide-btn__text--1">Road Vehicles</span>
                        <span class="transwide-btn__text transwide-btn__text--2">Road Vehicles</span>
                    </a>
                    <a href="{{ route('transport.air') }}" class="transwide-btn transwide-btn--base">
                        <span class="transwide-btn__text transwide-btn__text--1">Air Options</span>
                        <span class="transwide-btn__text transwide-btn__text--2">Air Options</span>
                    </a>
                </div>

                <div class="ew-vcatalog__toolbar ew-vcatalog__toolbar--simple wow fadeInUp" data-wow-duration="1500ms">
                    <div class="ew-vcatalog__search">
                        <label class="form-label" for="ewVcatalogSearch">Search</label>
                        <input type="search" class="form-control" id="ewVcatalogSearch" placeholder="Train service name" data-ew-filter-search autocomplete="off">
                    </div>
                </div>

                <div class="ew-vcatalog__grid" data-ew-vcatalog-grid>
                    @forelse($services as $service)
                        @include('components.vehicle-catalog-card', [
                            'vehicle' => $service,
                            'transportMode' => $railMode,
                            'transportKind' => 'rail',
                        ])
                    @empty
                        <p class="ew-vcatalog__empty" data-ew-vcatalog-empty>Rail catalog is temporarily unavailable.</p>
                    @endforelse
                </div>
                <p class="ew-vcatalog__empty" data-ew-vcatalog-empty hidden>No services match your search.</p>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script src="{{ asset('/assets/js/vehicle-catalog.js') }}?v=20261202a"></script>
    <script>
        if (window.ewVehicleCatalog) {
            window.ewVehicleCatalog.writeDraft({
                mode_id: {{ (int) ($railMode['id'] ?? 0) }},
                mode_label: @json($railMode['name'] ?? 'Rail Transport'),
                transport_kind: 'rail'
            });
        }
    </script>
@endpush