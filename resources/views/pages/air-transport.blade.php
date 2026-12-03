@extends('layouts.layout5')
@php
    $title = 'Air Transport';
    $subtitle = 'Air Transport';
@endphp
@section('title', 'Air Transport || Elite Wave 360')
@section('content')
    <link rel="stylesheet" href="{{ asset('/assets/css/vehicle-catalog.css') }}?v=20261202d">
    <section class="section-space">
        <div class="container">
            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                <div class="sec-title__top">
                    <h6 class="sec-title__tagline">Air cargo</h6>
                    <img src="{{ asset('/assets/images/shapes/sec-title-shape-1-1.png') }}" alt="" class="sec-title__shape">
                </div>
                <h3 class="sec-title__title">Choose an Air Cargo Partner</h3>
            </div>
            <p class="text-center mb-4 wow fadeInUp" data-wow-duration="1500ms">
                Compare domestic air cargo options. Pick a carrier and request a quote for your shipment.
            </p>

            <div class="ew-vcatalog ew-vcatalog--air" data-ew-vcatalog id="find-air-service">
                <div class="ew-vcatalog__actions">
                    <a href="{{ route('transport.road') }}" class="transwide-btn transwide-btn--black">
                        <span class="transwide-btn__text transwide-btn__text--1">Road Vehicles</span>
                        <span class="transwide-btn__text transwide-btn__text--2">Road Vehicles</span>
                    </a>
                    <a href="{{ route('transport.rail') }}" class="transwide-btn transwide-btn--base">
                        <span class="transwide-btn__text transwide-btn__text--1">Rail Options</span>
                        <span class="transwide-btn__text transwide-btn__text--2">Rail Options</span>
                    </a>
                </div>

                <div class="ew-vcatalog__toolbar ew-vcatalog__toolbar--simple wow fadeInUp" data-wow-duration="1500ms">
                    <div class="ew-vcatalog__search">
                        <label class="form-label" for="ewVcatalogSearch">Search</label>
                        <input type="search" class="form-control" id="ewVcatalogSearch" placeholder="Airline or carrier name" data-ew-filter-search autocomplete="off">
                    </div>
                </div>

                <div class="ew-vcatalog__grid" data-ew-vcatalog-grid>
                    @forelse($services as $service)
                        @include('components.vehicle-catalog-card', [
                            'vehicle' => $service,
                            'transportMode' => $airMode,
                            'transportKind' => 'air',
                        ])
                    @empty
                        <p class="ew-vcatalog__empty" data-ew-vcatalog-empty>Air catalog is temporarily unavailable.</p>
                    @endforelse
                </div>
                <p class="ew-vcatalog__empty" data-ew-vcatalog-empty hidden>No carriers match your search.</p>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script src="{{ asset('/assets/js/vehicle-catalog.js') }}?v=20261201h"></script>
    <script>
        if (window.ewVehicleCatalog) {
            window.ewVehicleCatalog.writeDraft({
                mode_id: {{ (int) ($airMode['id'] ?? 0) }},
                mode_label: @json($airMode['name'] ?? 'Air Transport'),
                transport_kind: 'air'
            });
        }
    </script>
@endpush