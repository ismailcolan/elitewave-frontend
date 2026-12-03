@extends('layouts.layout5')
@php
    $title = 'Road Transport';
    $subtitle = 'Road Transport';
@endphp
@section('title', 'Road Transport || Elite Wave 360 || Vehicle Catalog')
@section('content')
    <link rel="stylesheet" href="{{ asset('/assets/css/vehicle-catalog.css') }}?v=20261202d">
    <section class="section-space">
        <div class="container">
            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms">
                <div class="sec-title__top">
                    <h6 class="sec-title__tagline">Find a Vehicle</h6>
                    <img src="{{ asset('/assets/images/shapes/sec-title-shape-1-1.png') }}" alt="" class="sec-title__shape">
                </div>
                <h3 class="sec-title__title">Choose the Right Truck for Your Load</h3>
            </div>
            <p class="text-center mb-4 wow fadeInUp" data-wow-duration="1500ms">
                Browse active road vehicle types from our master catalog. Each image matches the vehicle code (for example EWVT001).
            </p>

            <div class="ew-vcatalog ew-vcatalog--road" data-ew-vcatalog id="find-vehicle">
                <div class="ew-vcatalog__actions">
                    <button type="button" class="transwide-btn transwide-btn--black" data-ew-help-choose>
                        <span class="transwide-btn__text transwide-btn__text--1">Help Me Choose</span>
                        <span class="transwide-btn__text transwide-btn__text--2">Help Me Choose</span>
                    </button>
                    <a href="{{ route('transport.rail') }}" class="transwide-btn transwide-btn--base">
                        <span class="transwide-btn__text transwide-btn__text--1">Rail Options</span>
                        <span class="transwide-btn__text transwide-btn__text--2">Rail Options</span>
                    </a>
                    <a href="{{ route('transport.air') }}" class="transwide-btn transwide-btn--base">
                        <span class="transwide-btn__text transwide-btn__text--1">Air Options</span>
                        <span class="transwide-btn__text transwide-btn__text--2">Air Options</span>
                    </a>
                </div>

                <div class="ew-vcatalog__toolbar wow fadeInUp" data-wow-duration="1500ms">
                    <div class="ew-vcatalog__search">
                        <label class="form-label" for="ewVcatalogSearch">Search</label>
                        <input type="search" class="form-control" id="ewVcatalogSearch" placeholder="Vehicle name or code" data-ew-filter-search autocomplete="off">
                    </div>
                    <div class="ew-vcatalog__filter">
                        <label class="form-label" for="ewVcatalogBody">Body type</label>
                        <select class="form-select" id="ewVcatalogBody" data-ew-filter-body>
                            <option value="">All</option>
                            @foreach($bodyTypeLabels as $code => $label)
                                <option value="{{ strtoupper($code) }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ew-vcatalog__filter">
                        <label class="form-label" for="ewVcatalogLength">Min length (ft)</label>
                        <input type="number" class="form-control" id="ewVcatalogLength" min="0" step="1" placeholder="e.g. 20" data-ew-filter-length>
                    </div>
                    <div class="ew-vcatalog__filter">
                        <label class="form-label" for="ewVcatalogPayload">Min payload (kg)</label>
                        <input type="number" class="form-control" id="ewVcatalogPayload" min="0" step="100" placeholder="e.g. 5000" data-ew-filter-payload>
                    </div>
                </div>

                <div class="ew-vcatalog__grid" data-ew-vcatalog-grid>
                    @forelse($vehicles as $vehicle)
                        @include('components.vehicle-catalog-card', [
                            'vehicle' => $vehicle,
                            'transportMode' => $roadMode,
                            'transportKind' => 'road',
                        ])
                    @empty
                        <p class="ew-vcatalog__empty" data-ew-vcatalog-empty>Vehicle catalog is temporarily unavailable. Please use Get Quote in the chat assistant.</p>
                    @endforelse
                </div>
                <p class="ew-vcatalog__empty" data-ew-vcatalog-empty hidden>No vehicles match your filters. Try clearing search or filters.</p>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script src="{{ asset('/assets/js/vehicle-catalog.js') }}?v=20261201h"></script>
    <script>
        if (window.ewVehicleCatalog) {
            window.ewVehicleCatalog.writeDraft({
                mode_id: {{ (int) ($roadMode['id'] ?? 0) }},
                mode_label: @json($roadMode['name'] ?? 'Road Transport'),
                transport_kind: 'road'
            });
        }
    </script>
@endpush