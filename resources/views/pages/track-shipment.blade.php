@extends('layouts.layout5')
@php
    $title = 'Track Shipment';
    $subtitle = 'Shipment Tracking';
@endphp
@section('title', 'Track Shipment || Elite Wave 360 || Professional Transportation & Logistics')

@section('content')
<style>
    /* ============================================================
       Blue-Dart-style minimal tracking layout
       ============================================================ */
    .tracking-page-section {
        background: linear-gradient(rgba(255, 255, 255, 0.70), rgba(255, 255, 255, 0.60)),url('/assets/images/main-slider/tracking-banner.png') no-repeat center center;
        background-size: cover;
        padding: 60px 0 90px;
        position: relative;
        overflow: hidden;
    }
    .track-card {
        position: relative;
        z-index: 1;
        max-width: 980px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #eee1e2;
        box-shadow: 0 20px 60px rgba(20, 20, 30, 0.06);
    }
    .track-card::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 18px;
        background: linear-gradient(135deg, rgba(230,57,70,0.04) 0%, rgba(6,65,111,0.04) 100%);
        pointer-events: none;
    }

    /* ---------- Search console ---------- */
    .tracking-search-card {
        border-top: 4px solid var(--transwide-base);
        border-radius: 16px;
    }

    /* ---------- Brand row ---------- */
    .track-brand-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 28px 40px 0;
    }
    .track-brand-mark {
        /* font-family: Georgia, 'Times New Roman', serif; */
        font-weight: 700;
        letter-spacing: 0.5px;
        font-size: 1.1rem;
        color: #1a1a1a;
        border: 1.5px solid #1a1a1a;
        padding: 6px 14px;
    }
    .track-wordmark {
        font-weight: 800;
        font-size: 1.15rem;
        color: var(--transwide-base);
        letter-spacing: 0.3px;
    }
    .track-wordmark span {
        color: #06416f;
    }

    /* ---------- Body split ---------- */
    .track-body {
        display: flex;
        gap: 0;
        padding: 28px 40px 40px;
        background: transparent;
    }
    .track-side {
        width: 280px;
        flex-shrink: 0;
        padding-right: 30px;
        border-right: 1px solid #eef1f4;
    }
    .track-side-block {
        margin-bottom: 16px;
    }
    .track-side-block .track-value {
        margin-bottom: 0;
    }
    .track-main {
        flex: 1;
        padding-left: 36px;
    }
    @media (max-width: 860px) {
        .track-body {
            flex-direction: column;
            padding: 24px 20px 32px;
        }
        .track-side {
            width: 100%;
            border-right: none;
            border-bottom: 1px solid #f0f0f0;
            padding-right: 0;
            padding-bottom: 24px;
            margin-bottom: 24px;
        }
        .track-main {
            padding-left: 0;
        }
        .track-brand-row {
            padding: 24px 20px 0;
        }
    }

    .track-label {
        text-transform: uppercase;
        letter-spacing: 0.6px;
        font-size: 0.68rem;
        color: #9a9a9a;
        font-weight: 600;
        margin-bottom: 3px;
        display: block;
    }
    .track-value {
        color: #1a1a1a;
        font-weight: 600;
        font-size: 0.92rem;
        display: block;
        margin-bottom: 18px;
        line-height: 1.35;
    }
    .track-side-divider {
        height: 1px;
        background: #eef1f4;
        margin: 18px 0;
    }
    .track-mini-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px 14px;
    }
    .track-mini-grid .track-value {
        margin-bottom: 0;
        font-size: 0.85rem;
    }
    .track-expected-block {
        margin-top: 18px;
    }
    .track-expected-old {
        color: #98a4b0;
        text-decoration: line-through;
        font-weight: 600;
        font-size: 0.85rem;
        display: block;
    }
    .track-delivered-on {
        color: #1dbf73;
        font-weight: 700;
        margin-top: 6px;
        font-size: 0.88rem;
        display: none;
    }
    .track-phone-mask {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .track-phone-mask a {
        font-size: 0.75rem;
        font-weight: 700;
        color: #dd111e;
        text-decoration: none;
    }
    .track-mode-block .track-value {
        margin-bottom: 0;
    }
    .track-mode-value {
        display: inline-flex;
        flex-direction: row;
        align-items: center;
        gap: 10px;
        width: 100%;
        flex-wrap: wrap;
    }
    .track-mode-value .track-mode-text {
        color: #1a1a1a;
        font-weight: 700;
        font-size: 0.92rem;
        line-height: 1.35;
    }
    .track-mode-icon {
        color: #1e6bd6;
        font-size: 1.45rem;
        line-height: 1;
        flex-shrink: 0;
    }
    .track-mode-icon.mode-truck {
        font-size: 1.55rem;
        transform: scaleX(1.35);
        transform-origin: center center;
    }

    /* ---------- Status header ---------- */
    .track-status-top {
        display: flex;
        /* align-items: flex-start; */
        justify-content: space-between;
        /* flex-wrap: wrap; */
        /* gap: 20px; */
        margin-bottom: 28px;
        /* width: 50%; */
    }
    .track-logo{
        width:50%;
        text-align: right;
    }
    .track-tno-label {
        font-size: 0.75rem;
        color: #9a9a9a;
        font-weight: 600;
        letter-spacing: 0.4px;
    }
    .track-tno-value {
        font-weight: 700;
        color: #1a1a1a;
        font-size: 1rem;
        margin-left: 6px;
    }
    .track-order-prefix {
        font-size: 0.85rem;
        color: #7a7a7a;
        margin-top: 14px;
    }
    .track-status-name {
        font-weight: 800;
        font-size: 2rem;
        color: #1a1a1a;
        margin: 2px 0 6px;
        line-height: 1.15;
        word-break: break-word;
    }
    .track-status-date {
        font-size: 0.82rem;
        color: #7a7a7a;
    }
    .track-status-updated {
        font-size: 0.78rem;
        color: #b5b5b5;
        margin-top: 2px;
    }

    .track-queries-box {
        text-align: left;
        min-width: 190px;
        font-size: 0.85rem;
        margin-top: 26px;
        padding-top: 16px;
        border-top: 1px solid #eef1f4;
    }
    .track-queries-box a {
        display: block;
        color: var(--transwide-base);
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 6px;
    }
    .track-queries-box small {
        color: #9a9a9a;
        display: block;
        margin-bottom: 8px;
        font-size: 0.78rem;
    }
    .track-queries-box .track-queries-name {
        display: block;
        color: #1a1a1a;
        font-weight: 700;
        font-size: 0.92rem;
        margin-bottom: 12px;
        line-height: 1.3;
    }
    /* ---------- Feedback row ---------- */
    .track-feedback {
        text-align: center;
        padding: 22px 0;
        border-top: 1px solid #f0f0f0;
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 28px;
    }
    .track-feedback h6 {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 600;
        margin-bottom: 14px;
    }
    .tracking-rating-saved-row {
        margin-top: 12px;
        display: none;
        justify-content: center;
        text-align: center;
    }
    .tracking-rating-saved-row.is-visible {
        display: flex;
    }
    .tracking-rating-saved-row.is-editing {
        display: block;
        width: 100%;
    }
    .tracking-rating-saved-inline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        max-width: 100%;
    }
    .tracking-rating-saved-row.is-editing .tracking-rating-saved-inline {
        display: none;
    }
    #trackingRatingSaved {
        font-size: 0.85rem;
        color: #6c757d;
        margin: 0;
    }
    #trackingRatingSavedEditHint {
        display: none;
        font-size: 0.85rem;
        color: #6c757d;
        margin: 0;
        text-align: center;
    }
    .tracking-rating-saved-row.is-editing #trackingRatingSavedEditHint {
        display: block;
    }
    .tracking-rating-edit-btn {
        border: none;
        background: transparent;
        padding: 0;
        font-size: 0.78rem;
        font-weight: 700;
        color: #1e6bd6;
        cursor: pointer;
        text-decoration: underline;
        text-underline-offset: 2px;
    }
    .tracking-rating-edit-btn:hover {
        color: #1558b0;
    }
    .tracking-rating-ajio {
        max-width: 520px;
        margin: 0 auto;
        padding: 0 8px;
    }
    .tracking-rating-ajio.is-locked {
        pointer-events: none;
    }
    .tracking-rating-ajio.is-locked .rating-segment-btn {
        cursor: default;
    }
    .rating-meter-wrap {
        position: relative;
        padding-top: 14px;
    }
    .rating-pointer {
        position: absolute;
        top: 0;
        left: 5%;
        width: 0;
        height: 0;
        margin-left: -7px;
        border-left: 7px solid transparent;
        border-right: 7px solid transparent;
        border-top: 10px solid #1a1a1a;
        transition: left 0.2s ease;
        opacity: 0;
        pointer-events: none;
    }
    .rating-pointer.is-visible {
        opacity: 1;
    }
    .tracking-rating-scale {
        display: flex;
        width: 100%;
        height: 38px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: inset 0 0 0 1px rgba(255,255,255,0.35);
    }
    .rating-segment-btn {
        flex: 1;
        border: none;
        padding: 0;
        margin: 0;
        cursor: pointer;
        min-width: 0;
        position: relative;
        transition: filter 0.15s ease, transform 0.12s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        font-weight: 800;
        color: rgba(255, 255, 255, 0.95);
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.28);
        line-height: 1;
    }
    .rating-segment-btn + .rating-segment-btn {
        box-shadow: -1px 0 0 rgba(255,255,255,0.65);
    }
    .rating-segment-btn:hover:not(:disabled) {
        filter: brightness(1.08);
    }
    .rating-segment-btn.is-selected {
        filter: brightness(1.12);
        box-shadow: inset 0 0 0 2px rgba(255, 255, 255, 0.95);
        z-index: 1;
        transform: scale(1.02);
        font-size: 0.86rem;
    }
    .rating-segment-btn:disabled {
        cursor: default;
    }
    .rating-segment-btn.seg-1, .rating-segment-btn.seg-2 { background: #c62828; }
    .rating-segment-btn.seg-3, .rating-segment-btn.seg-4 { background: #ef6c00; }
    .rating-segment-btn.seg-5, .rating-segment-btn.seg-6 { background: #f9a825; }
    .rating-segment-btn.seg-7, .rating-segment-btn.seg-8 { background: #7cb342; }
    .rating-segment-btn.seg-9, .rating-segment-btn.seg-10 { background: #2e7d32; }
    @media (max-width: 480px) {
        .tracking-rating-scale {
            height: 34px;
        }
        .rating-segment-btn {
            font-size: 0.68rem;
        }
        .rating-segment-btn.is-selected {
            font-size: 0.74rem;
        }
    }

    /* ---------- Compact package delivery status (vertical mini-timeline) ---------- */
    .package-status-mini {
        margin: 4px 0 24px;
        padding: 14px 16px;
        background: #fafbfc;
        border: 1px solid #f0f0f0;
        border-radius: 10px;
    }
    .pkg-status-row {
        display: flex;
        align-items: flex-start;
        position: relative;
        min-height: 28px;
    }
    .pkg-status-row:last-child { min-height: 0; }
    .pkg-status-node-col {
        position: relative;
        width: 20px;
        flex-shrink: 0;
        display: flex;
        justify-content: center;
    }
    .pkg-status-row:not(:last-child) .pkg-status-node-col::after {
        content: '';
        position: absolute;
        top: 16px;
        bottom: -6px;
        width: 2px;
        background: #e0e0e0;
    }
    .pkg-status-node {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        margin-top: 1px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pkg-node-delivered {
        background: #2ed573;
        border: 2px solid #2ed573;
    }
    .pkg-node-delivered::after {
        content: '\2713';
        color: #fff;
        font-size: 9px;
        font-weight: 700;
        line-height: 1;
    }
    .pkg-node-pending {
        background: #fff;
        border: 2px solid #DD111E;
    }
    .pkg-status-text {
        padding-left: 10px;
        font-size: 0.82rem;
        font-weight: 600;
        line-height: 1.3;
    }
    .pkg-status-row.pkg-delivered .pkg-status-text { color: #1e9e56; }
    .pkg-status-row.pkg-pending .pkg-status-text { color: #DD111E; }

    .tracking-history {
         background: linear-gradient(rgba(255, 255, 255, 0.88), rgba(255, 255, 255, 0.88)),
                url('/assets/images/main-slider/tracking-banner.png') no-repeat center center;
    background-size: cover;
    padding:20px 20px;
    border-radius:10px;
    }

    /* ---------- Tracking history header ---------- */
    .track-history-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .track-history-head h5 {
        /* font-family: Georgia, 'Times New Roman', serif; */
        font-size: 1.05rem;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
    }
    .track-history-count {
        font-size: 0.72rem;
        color: #9a9a9a;
        font-weight: 600;
    }

    /* ---------- Flipkart-style vertical progress timeline ---------- */
    .vertical-timeline {
        position: relative;
        max-height: 480px;
        overflow-y: auto;
        padding-right: 8px;
       
    }
    .timeline-row {
        display: flex;
        position: relative;
        min-height: 70px;
    }
    .timeline-row:last-child {
        min-height: 0;
    }
    .timeline-node-col {
        position: relative;
        width: 36px;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .timeline-node-col::after {
        content: '';
        position: absolute;
        top: 22px;
        bottom: 0;
        width: 2px;
        background: #e0e0e0;
        z-index: 0;
    }
.timeline-row.pending .timeline-node-col::after{
    background:#D5D9E3;
}
    .timeline-row:last-child .timeline-node-col::after {
        display: none;
    }
    .timeline-row.completed .timeline-node-col::after {
        background: #2ed573;
    }
    .timeline-row.latest:not(.partial) .timeline-node {
        background: #1dbf73;
        border-color: #1dbf73;
        box-shadow: 0 0 0 4px rgba(29, 191, 115, 0.22);
        width: 20px;
        height: 20px;
    }
    .timeline-row.latest.partial .timeline-node {
        background: #dd111e;
        border-color: #dd111e;
        box-shadow: 0 0 0 4px rgba(221, 17, 30, 0.18);
        width: 20px;
        height: 20px;
    }
    .timeline-row.latest .timeline-node-col::after {
        background: #c8f0d8;
    }
    .timeline-row.latest.partial .timeline-node-col::after {
        background: #ffd4d7;
    }
    .timeline-row.completed:not(.latest) .timeline-node {
        opacity: 0.72;
        transform: scale(0.92);
    }
    .timeline-node {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        z-index: 1;
        margin-top: 4px;
        position: relative;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }
    .timeline-node.completed {
        background: #2ed573;
        border: 2px solid #2ed573;
    }
    .timeline-node.completed::after {
        content: '\2713';
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
    }
    .timeline-node.active{
    background:#0B4EA2;
    border:2px solid #0B4EA2;
    box-shadow:0 0 0 5px rgba(11,78,162,.25);
    animation:timelinePulse 1.8s infinite;
}

.timeline-node.active::after{
    content:'';
}
   .timeline-node.pending{
    width:18px;
    height:18px;
    background:#fff;
    border:2px solid #0B4EA2;
    border-radius:50%;
    position:relative;
    animation:pendingPulse 1.8s infinite;
}

.timeline-node.pending::after{
    content:'';
    position:absolute;
    left:50%;
    top:50%;
    width:18px;
    height:18px;
    border-radius:50%;
    background:rgba(11,78,162,.20);
    transform:translate(-50%,-50%);
    z-index:-1;
    animation:pendingRipple 1.8s infinite;
}
   @keyframes timelinePulse{

0%{
    box-shadow:0 0 0 0 rgba(11,78,162,.45);
}

70%{
    box-shadow:0 0 0 10px rgba(11,78,162,0);
}

100%{
    box-shadow:0 0 0 0 rgba(11,78,162,0);
}

}
@keyframes pendingPulse{

0%{
    border-color:#0B4EA2;
}

50%{
    border-color:#5FA8FF;
}

100%{
    border-color:#0B4EA2;
}

}

@keyframes pendingRipple{

0%{
    transform:translate(-50%,-50%) scale(1);
    opacity:.6;
}

100%{
    transform:translate(-50%,-50%) scale(2);
    opacity:0;
}

}
    .timeline-content-col {
        flex: 1;
        padding-left: 14px;
        padding-bottom: 24px;
        background: transparent;
    }
    .timeline-datetime {
        font-size: 0.7rem;
       color:#666;
        font-weight: 500;
        margin-bottom: 2px;
    }
.timeline-row.pending .timeline-datetime{
       color: #c50c0c;
    font-size: 12px;
}
   .timeline-status{
    color:#1dbf73;
    font-weight:700;
}

.timeline-row.completed .timeline-status{
    color:#1e9e56;
}

.timeline-row.completed:not(.latest) .timeline-status{
    color:#3cb371;
    font-weight: 600;
}

.timeline-row.latest .timeline-status{
    color:#15803d;
    font-size: 1.02em;
}

.timeline-row.partial .timeline-status,
.timeline-row.completed.partial .timeline-status,
.timeline-row.latest.partial .timeline-status{
    color:#DD111E;
}

.timeline-row.active .timeline-status{
    color:#0B4EA2;
    font-weight:700;
}

.timeline-row.pending .timeline-status{
    color:#2a5eb8;
}
   .timeline-desc{
    color:#444;
    line-height:1.5;
   font-size:14px;
}

.timeline-row.pending .timeline-desc{
    color:#061a3b;
}

    .page-header{
      padding-bottom: 100px;
    }

</style>
<div class="tracking-page-section">
    <div class="container">

        <!-- SLEEK LOADER -->
        <div id="trackingPageLoader" class="text-center py-5">
            <div class="spinner-border" role="status" style="width: 3rem; height: 3rem; color: var(--transwide-base) !important;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <h5 class="mt-4 fw-bold text-dark">Locating Consignment...</h5>
            <p class="text-muted">Connecting to tracking service, please wait.</p>
        </div>

        <!-- SEARCH / ERROR CONSOLE -->
        <div id="trackingSearchSection" class="row justify-content-center" style="display: none;">
            <div class="col-lg-6 col-md-8">
                <div class="tracking-search-card text-center p-4 p-md-5 shadow-sm border-0 bg-white">
                    <div class="tracking-search-icon mb-4" style="font-size: 3.5rem; color: var(--transwide-base);">
                        <i class="fas fa-search-location"></i>
                    </div>
                    <h3 class="mb-2 fw-bold text-dark">Track Shipment</h3>
                    <p class="text-muted mb-4 small">Enter your 12-digit tracking number to check its real-time shipping progress.</p>

                    <form id="trackingPageForm">
                        <div class="input-group border rounded-3 p-1 mb-3">
                            <span class="input-group-text border-0 bg-transparent text-muted"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control border-0 shadow-none fs-6" id="trackingPageCodeInput" placeholder="Enter 12-digit tracking number" maxlength="20" inputmode="numeric" required autocomplete="off">
                            <button class="btn rounded-3 px-4 fw-bold text-white" type="submit" style="background-color: var(--transwide-base); border-color: var(--transwide-base);">Track</button>
                        </div>
                        <div class="text-danger text-start px-2 small mb-3" id="trackingPageError" style="display: none; font-weight: 600;"></div>
                    </form>

                    <div class="pt-3 border-top mt-4 text-start">
                        <small class="text-muted d-block mb-2">Need assistance with your booking? Contact support:</small>
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-phone-alt me-2 small" style="color: var(--transwide-base);"></i>
                            <a href="tel:+9198408 59711" class="text-decoration-none text-dark small fw-bold">+91 98408 59711</a>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-envelope me-2 small" style="color: var(--transwide-base);"></i>
                            <a href="mailto:info@elitewave360.in" class="text-decoration-none text-dark small fw-bold">info@elitewave360.in</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TRACKING RESULT (BLUE DART MATCHING DESIGN) -->
        <div id="trackingResultContainer" style="display: none;">
            <div class="track-card">

                <!-- Brand row -->
                <!-- <div class="track-brand-row">
                    <div class="track-brand-mark">ELITEWAVE</div>
                    
                    <div class="track-wordmark"><img src="assets/images/elite-nav.png" /></div>
                </div> -->
                <!-- <div class="track-wordmark">ELITE<span>WAVE 360</span></div> -->

                <div class="track-body">

                    <!-- LEFT: Consignee / Consignor / Shipment details -->
                    <div class="track-side">
                        <div class="track-side-block">
                            <span class="track-label">Consignee Name</span>
                            <span class="track-value" id="resConsigneeName">Md Ismail</span>
                        </div>
                        <div class="track-side-block">
                            <span class="track-label">Consignee Contact</span>
                            <span class="track-value" id="resConsigneePhone">+91 99987-87122</span>
                        </div>
                        <div class="track-side-block">
                            <span class="track-label">Delivery Address</span>
                            <span class="track-value" id="resConsigneeAddress">Bangalore, Karnataka</span>
                        </div>

                        <div class="track-side-divider"></div>

                        <div class="track-side-block">
                            <span class="track-label">Consignor Name</span>
                            <span class="track-value" id="resConsignorName">EliteWave Logistics</span>
                        </div>
                        <div class="track-side-block">
                            <span class="track-label">Consignor Phone</span>
                            <span class="track-value track-phone-mask" id="resConsignorPhoneContainer">
                                <span id="consignorPhoneDisplay">*****</span>
                                <a href="javascript:void(0)" id="consignorPhoneToggle" onclick="toggleConsignorPhone()">Tap to Show Number</a>
                            </span>
                        </div>

                        <div class="track-side-divider"></div>

                        <div class="track-mini-grid">
                            <div class="track-side-block">
                                <span class="track-label">GRN No.</span>
                                <span class="track-value" id="resGrnNo">ELW000123</span>
                            </div>
                            <div class="track-side-block">
                                <span class="track-label">Booking Date</span>
                                <span class="track-value" id="resBookingDate">07 Jul 2026</span>
                            </div>
                            <div class="track-side-block">
                                <span class="track-label">Origin</span>
                                <span class="track-value" id="resOrigin">Hyderabad</span>
                            </div>
                            <div class="track-side-block">
                                <span class="track-label">Destination</span>
                                <span class="track-value" id="resDestination">Bangalore</span>
                            </div>
                            <div class="track-side-block">
                                <span class="track-label">Packages</span>
                                <span class="track-value" id="resPackages">5</span>
                            </div>
                        </div>

                        <div class="track-side-block track-mode-block">
                            <span class="track-label">Mode</span>
                            <span class="track-value" id="resMode">Surface</span>
                        </div>

                        <div class="track-side-block track-expected-block">
                            <span class="track-label">Expected Delivery</span>
                            <span class="track-value" id="resExpectedDelivery">09 Jul 2026</span>
                            <span id="resDeliveredDate" class="track-delivered-on"></span>
                        </div>

                        <div class="track-queries-box">
                            <small>For delivery queries</small>
                            <span class="track-queries-name">Mohammed Athar</span>
                            <a href="tel:+919840859711"><i class="fas fa-phone-alt me-1"></i> +91 98408 59711</a>
                            <a href="tel:+919382307611"><i class="fas fa-phone-alt me-1"></i> +91 93823 07611</a>
                            <a href="mailto:athar@elitewave360.in"><i class="fas fa-envelope me-1"></i> athar@elitewave360.in</a>
                            <a href="mailto:info@elitewave360.in"><i class="fas fa-envelope me-1"></i> info@elitewave360.in</a>
                        </div>
                    </div>

                    <!-- RIGHT: Status + feedback + history -->
                    <div class="track-main">

                        <div class="track-status-top">
                            <div>
                                <span class="track-tno-label">Tracking No.</span>
                                <span class="track-tno-value" id="resTrackingNo">#341918713810</span>

                                <div class="track-order-prefix">your order is</div>
                                <div class="track-status-name" id="resStatusName">Delivered</div>
                                <div class="track-status-date" id="resLastUpdateDate">as on 27 Aug 2021, Friday</div>
                                <div class="track-status-updated">Last updated: <span id="resLastUpdateTime">12:00 PM</span></div>
                            </div>

                            <div class="track-logo">
                                <!-- <small>For delivery queries</small>
                                <a href="tel:+919999999999"><i class="fas fa-phone-alt me-1"></i> +91 99999 99999</a>
                                <a href="mailto:info@elitewave360.in"><i class="fas fa-envelope me-1"></i> info@elitewave360.in</a> -->
                                <img src="assets/images/elite-nav.png" width="180" />
                            </div>
                        </div>

                        <div class="track-feedback" id="trackingRatingSection">
                            <h6>How was your delivery experience?</h6>
                            <div class="tracking-rating-ajio" id="trackingRatingWidget">
                                <div class="rating-meter-wrap">
                                    <div class="rating-pointer" id="ratingPointer" aria-hidden="true"></div>
                                    <div id="trackingRatingScale" class="tracking-rating-scale" data-selected-rating="" data-rating-locked="0" role="group" aria-label="Rate from 1 to 10">
                                        @for ($score = 1; $score <= 10; $score++)
                                            <button type="button" class="rating-segment-btn seg-{{ $score }}" data-rating="{{ $score }}" title="Rate {{ $score }} out of 10" onclick="submitRating({{ $score }})" aria-label="{{ $score }} out of 10">{{ $score }}</button>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <div class="tracking-rating-saved-row" id="trackingRatingSavedRow">
                                <div class="tracking-rating-saved-inline" id="trackingRatingSavedInline">
                                    <span id="trackingRatingSaved"></span>
                                    <button type="button" class="tracking-rating-edit-btn" id="trackingRatingEditBtn" onclick="editTrackingRating()">Edit rating</button>
                                </div>
                                <p id="trackingRatingSavedEditHint"></p>
                            </div>
                        </div>

                        <!-- Compact package delivery status -->
                        <div class="package-status-mini" id="resPackageStatusMini" style="display:none;">
                            <div class="pkg-status-row pkg-delivered">
                                <div class="pkg-status-node-col">
                                    <div class="pkg-status-node pkg-node-delivered"></div>
                                </div>
                                <div class="pkg-status-text" id="pkgDeliveredText"></div>
                            </div>
                            <div class="pkg-status-row pkg-pending" id="pkgPendingRow">
                                <div class="pkg-status-node-col">
                                    <div class="pkg-status-node pkg-node-pending"></div>
                                </div>
                                <div class="pkg-status-text" id="pkgPendingText"></div>
                            </div>
                        </div>

                        <div class="tracking-history">
                        <div class="track-history-head">
                            <h5>Tracking History</h5>
                            <span class="track-history-count" id="resHistoryCount">0 updates</span>
                        </div>
                        <div class="vertical-timeline" id="resDetailedTimeline">
                            <!-- Injected dynamically -->
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-footer />
<x-mobileMenu />
<x-searchPopup />
<x-scroll-to-top />

<script>
    var csrfToken = '{{ csrf_token() }}';

    document.addEventListener('DOMContentLoaded', function() {
        var trackingUrl = '{{ route("track") }}';

        var statusNames = {
            1: 'Consignment Booked',
            2: 'Consignment Picked Up',
            3: 'In Transit - 1 (Consignment at Origin State)',
            4: 'In Transit - 2 (Towards Destination State)',
            5: 'In Transit - 3 (Towards Destination)',
            6: 'At Destination',
            7: 'Out for Delivery',
            8: 'Consignment Delivered Successfully'
        };
        function getStatusName(statusId, apiName) {
            return apiName || statusNames[statusId] || 'Status Update';
        }

        function getCityName(val) {
            return val || '';
        }

        var pageLoader = document.getElementById('trackingPageLoader');
        var searchSection = document.getElementById('trackingSearchSection');
        var resultContainer = document.getElementById('trackingResultContainer');
        var pageForm = document.getElementById('trackingPageForm');
        var pageCodeInput = document.getElementById('trackingPageCodeInput');
        var pageError = document.getElementById('trackingPageError');

        function normalizeTrackingDigits(value) {
            return String(value || '').replace(/\D/g, '').slice(0, 12);
        }

        function applyTrackingInputValue(el) {
            el.value = normalizeTrackingDigits(el.value);
        }

        pageCodeInput.addEventListener('input', function() {
            applyTrackingInputValue(this);
            pageError.style.display = 'none';
            pageError.textContent = '';
        });

        pageCodeInput.addEventListener('paste', function() {
            var el = this;
            setTimeout(function() {
                applyTrackingInputValue(el);
            }, 0);
        });

        // Extract tracking code from URL query parameter
        var urlParams = new URLSearchParams(window.location.search);
        var trackingCode = normalizeTrackingDigits(urlParams.get('code'));

        if (trackingCode && /^\d{12}$/.test(trackingCode)) {
            fetchTrackingDetails(trackingCode);
        } else {
            pageLoader.style.display = 'none';
            searchSection.style.display = 'flex';
        }

        pageForm.addEventListener('submit', function(e) {
            e.preventDefault();
            applyTrackingInputValue(pageCodeInput);
            var code = pageCodeInput.value;
            pageError.style.display = 'none';
            pageError.textContent = '';

            if (!code || !/^\d{12}$/.test(code)) {
                pageError.textContent = 'Please enter a valid 12-digit tracking number (spaces are ignored).';
                pageError.style.display = 'block';
                return;
            }

            var newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?code=' + code;
            window.history.pushState({path: newUrl}, '', newUrl);

            fetchTrackingDetails(code);
        });

        function fetchTrackingDetails(code) {
            pageLoader.style.display = 'block';
            searchSection.style.display = 'none';
            resultContainer.style.display = 'none';

            var xhr = new XMLHttpRequest();
            xhr.open('POST', trackingUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            xhr.onload = function() {
                pageLoader.style.display = 'none';

                if (xhr.status === 422) {
                    var err = JSON.parse(xhr.responseText);
                    var msg = err.errors && err.errors.tracking_code ? err.errors.tracking_code[0] : 'Invalid tracking number.';
                    showSearchWithError(msg, code);
                    return;
                }

                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.status === 'success' && response.data) {
                        renderTrackingPageResult(response.data);
                    } else {
                        showSearchWithError('No shipment found for tracking number ' + code, code);
                    }
                } catch (e) {
                    showSearchWithError('An error occurred. Please try again.', code);
                }
            };

            xhr.onerror = function() {
                pageLoader.style.display = 'none';
                showSearchWithError('Connection failed. Please check your internet connection and try again.', code);
            };

            xhr.send(JSON.stringify({ tracking_code: code }));
        }

        function showSearchWithError(msg, code) {
            searchSection.style.display = 'flex';
            pageError.textContent = msg;
            pageError.style.display = 'block';
            pageCodeInput.value = code;
        }

        function renderTrackingPageResult(data) {
            var details = data.consignment_details || {};
            var history = data.tracking_history || [];
        // ============================================================
// DELIVERY PACKAGE STATUS
// ============================================================

var deliveryStatus = data.delivery_status || {};

var totalPackages = parseInt(
    deliveryStatus.total_packages ||
    details.no_of_packages ||
    0
);

var deliveredPackages = parseInt(
    deliveryStatus.delivered_packages ||
    details.delivered_packages ||
    0
);

var pendingPackages = parseInt(
    deliveryStatus.pending_packages ||
    details.pending_packages ||
    Math.max(0, totalPackages - deliveredPackages)
);

var isPartialDelivery =
    deliveryStatus.is_partial === true ||
    details.is_partial_delivery === true;

var isFullDelivery =
    deliveryStatus.is_full === true ||
    details.is_full_delivery === true;
        var bookedMessage =
            'Your consignment <strong style="color:#000;">' + (details.grn_no || '') + '</strong> from ' +
            '<strong style="color:#000;">' + (details.consignor || '') + '</strong> (' +
            '<strong style="color:#000;">' + (details.origin || '') + '</strong>) to ' +
            '<strong style="color:#000;">' + (details.consignee || '') + '</strong> (' +
            '<strong style="color:#000;">' + (details.destination || '') + '</strong>) has been booked successfully' +
            (details.mode ? ' via <strong style="color:#000;">' + details.mode + '</strong>' : '') +
            '. Thank you for choosing EliteWave360 Logistics.';

        // Admin always shows a synthetic Booked row, then every scan from transaction_status.
        // Drop any status-1 rows from the API so Booked is not duplicated.
        history = (history || []).filter(function(ev) {
            return parseInt(ev.status_id) !== 1;
        });

        function historyTimestamp(ev) {
            var d = String(ev.date || '').split('-');
            var t = ev.time || '00:00:00';
            if (d.length !== 3) return 0;
            var ts = new Date(d[2] + '-' + d[1] + '-' + d[0] + 'T' + t).getTime();
            return isNaN(ts) ? 0 : ts;
        }

        function attachHistoryTimestamps(list) {
            for (var ti = 0; ti < list.length; ti++) {
                list[ti].ts = historyTimestamp(list[ti]);
            }
        }

        // Same as admin ew_tracking_timeline_sort(): newest journey step on top.
        function sortTrackingHistoryNewestFirst(list) {
            list.sort(function(a, b) {
                var sa = parseInt(a.status_id) || 0;
                var sb = parseInt(b.status_id) || 0;
                if (sa !== sb) {
                    return sb - sa;
                }
                var ta = parseInt(a.ts) || historyTimestamp(a);
                var tb = parseInt(b.ts) || historyTimestamp(b);
                if (ta !== tb) {
                    return tb - ta;
                }
                return (parseInt(b.sheet_id) || 0) - (parseInt(a.sheet_id) || 0);
            });
        }

        history.unshift({
            status_id: 1,
            status: 'Consignment Booked',
            status_name: 'Consignment Booked',
            date: details.grn_date,
            time: details.booking_time || '',
            details: bookedMessage,
            origin: details.origin,
            destination: details.destination,
            sheet_id: 0
        });

        attachHistoryTimestamps(history);
        sortTrackingHistoryNewestFirst(history);

            

            // Detect delivery completion from history
            // NOTE: we scan the FULL history (no early break) so that if there are
            // multiple Delivered entries (e.g. a partial batch followed by the final
            // completion), we end up with the LAST (most recent) one - matching the
            // true final delivery date/time.
            var isDelivered = false;
            var deliveredDate = null;
            var deliveredIndex = -1;
            for (var hi = 0; hi < history.length; hi++) {
                if (parseInt(history[hi].status_id) === 8) {
                    isDelivered = true;
                    if (deliveredIndex < 0 || (parseInt(history[hi].ts) || 0) >= (parseInt(history[deliveredIndex].ts) || 0)) {
                        deliveredDate = history[hi].date || null;
                        deliveredIndex = hi;
                    }
                }
            }
            if (isDelivered) {
                currentStatusId = 8;
                currentStatusName = 'Delivered';
            }

            document.getElementById('resTrackingNo').textContent = '#' + (details.tracking_code || '-');
            document.getElementById('resStatusName').textContent = currentStatusName;

            var latestDate = '-';
            var latestTime = '';
            if (history.length > 0) {
                var latestEvent = history[0];
                latestDate = latestEvent.date || '-';
                latestTime = latestEvent.time || '';
            }
            document.getElementById('resLastUpdateDate').textContent = 'as on ' + latestDate + (latestTime ? ', ' + latestTime : '');
            document.getElementById('resLastUpdateTime').textContent = latestDate + ' ' + latestTime;

            document.getElementById('resGrnNo').textContent = details.grn_no || '-';
            document.getElementById('resBookingDate').textContent = details.grn_date || '-';
            document.getElementById('resOrigin').textContent = getCityName(details.origin) || '-';
            document.getElementById('resDestination').textContent = getCityName(details.destination) || '-';
            document.getElementById('resPackages').textContent = details.no_of_packages || '-';

            // ============================================================
            // COMPACT PACKAGE DELIVERY STATUS (vertical mini-timeline)
            // ============================================================
            var pkgStatusMini    = document.getElementById('resPackageStatusMini');
            var pkgDeliveredText = document.getElementById('pkgDeliveredText');
            var pkgPendingRow    = document.getElementById('pkgPendingRow');
            var pkgPendingText   = document.getElementById('pkgPendingText');

            if (isPartialDelivery) {
                pkgStatusMini.style.display = 'block';
                pkgDeliveredText.textContent = deliveredPackages + ' Packages Delivered';
                pkgPendingRow.style.display = 'flex';
                pkgPendingText.textContent = pendingPackages + ' Packages Pending';
            } else if (isFullDelivery) {
                pkgStatusMini.style.display = 'block';
                pkgDeliveredText.textContent = totalPackages + ' Packages Delivered';
                pkgPendingRow.style.display = 'none';
            } else {
                pkgStatusMini.style.display = 'none';
            }

            var modeText = details.mode || '-';
            var modeEl = document.getElementById('resMode');
            if (!modeText || modeText === '-') {
                modeEl.classList.remove('track-mode-value');
                modeEl.textContent = '-';
            } else {
                var modeLower = modeText.toLowerCase();
                var modeIcon = 'fas fa-truck';
                var isTruckMode = true;
                if (modeLower.indexOf('air') !== -1 || modeLower.indexOf('flight') !== -1) {
                    modeIcon = 'fas fa-plane';
                    isTruckMode = false;
                } else if (modeLower.indexOf('train') !== -1 || modeLower.indexOf('rail') !== -1) {
                    modeIcon = 'fas fa-train';
                    isTruckMode = false;
                } else if (modeLower.indexOf('sea') !== -1 || modeLower.indexOf('ship') !== -1 || modeLower.indexOf('ocean') !== -1) {
                    modeIcon = 'fas fa-ship';
                    isTruckMode = false;
                } else if (modeLower.indexOf('express') !== -1) {
                    modeIcon = 'fas fa-shipping-fast';
                    isTruckMode = false;
                }
                modeEl.classList.add('track-mode-value');
                var iconClass = 'track-mode-icon' + (isTruckMode ? ' mode-truck' : '');
                modeEl.innerHTML = '<span class="track-mode-text">' + modeText + '</span><i class="' + modeIcon + ' ' + iconClass + '" aria-hidden="true"></i>';
            }
            // document.getElementById('resCurrentLocation').textContent = getCityName(details.current_location || details.origin) || '-';

            function formatDisplayDate(dateTime) {

    if (!dateTime) return '';

    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

    var parts = dateTime.split(' ');

    var date = parts[0];
    var time = parts[1] || '';

    var d = date.split('-');

    if (d.length !== 3) return dateTime;

    return d[0] + ' ' + months[parseInt(d[1]) - 1] + ' ' + d[2] +
           (time ? ' (' + time + ')' : '');
}

            var expectedEl = document.getElementById('resExpectedDelivery');
            var deliveredEl = document.getElementById('resDeliveredDate');
            var expectedDelivery = details.expected_delivery || 'To Be Updated';
            expectedEl.textContent = formatDisplayDate(expectedDelivery);
            expectedEl.classList.remove('track-expected-old');
            deliveredEl.style.display = 'none';
            deliveredEl.textContent = '';

            if (isDelivered && deliveredDate) {
                expectedEl.classList.add('track-expected-old');
                var deliveredText = deliveredDate;
                if (history[deliveredIndex] && history[deliveredIndex].time) {
                    deliveredText += ' ' + history[deliveredIndex].time;
                }
                deliveredEl.textContent = 'Delivered on ' + formatDisplayDate(deliveredText);
                deliveredEl.style.display = 'block';
            }

            document.getElementById('resConsigneeName').textContent = details.consignee || '-';
            document.getElementById('resConsigneePhone').textContent = details.consignee_phone || '+91 *****-***** (Private)';
            document.getElementById('resConsigneeAddress').textContent = details.shipping_address || details.consignee_address || details.destination || '-';

            document.getElementById('resConsignorName').textContent = details.consignor || '-';

            // Consignor phone masking
            window._consignorPhoneFull = '';
            var consignorPhone = details.consignor_phone || '';
            if (consignorPhone) {
                var cleanedPhone = consignorPhone.replace(/[^0-9]/g, '');
                if (cleanedPhone.length >= 10) {
                    window._consignorPhoneFull = cleanedPhone;
                    document.getElementById('consignorPhoneDisplay').textContent = cleanedPhone.substring(0, 5) + '*****';
                    document.getElementById('consignorPhoneToggle').style.display = 'block';
                } else {
                    document.getElementById('consignorPhoneDisplay').textContent = consignorPhone;
                    document.getElementById('consignorPhoneToggle').style.display = 'none';
                }
            } else {
                document.getElementById('consignorPhoneDisplay').textContent = 'Not available';
                document.getElementById('consignorPhoneToggle').style.display = 'none';
            }

            // Restore or reset rating UI
            var savedRating = parseInt(data.saved_rating) || 0;
            if (savedRating) {
                lockRatingWidget(savedRating);
            } else {
                resetRatingWidget();
            }

            document.getElementById('resHistoryCount').textContent = history.length + (history.length === 1 ? ' update' : ' updates');
            var currentStatusId = parseInt(data.current_status_id || 1);
            var currentStatusName = data.current_status_name || 'Consignment Booked';

            if (isPartialDelivery) {
                currentStatusId = 7;
                currentStatusName = 'Partially Delivered';
            } else if (isFullDelivery) {
                currentStatusId = 8;
                currentStatusName = 'Delivered';
            }

            document.getElementById('resStatusName').textContent = currentStatusName;

            var detailedTimeline = document.getElementById('resDetailedTimeline');
            var timelineHtml = '';

            if (history.length > 0) {
                for (var i = 0; i < history.length; i++) {
                    var event = history[i];
                    var statusId = parseInt(event.status_id);
                    var isLatest = (i === 0);
                    var evtIsPartial = event.is_partial === true;
                    var evtIsFull = event.is_full === true;
                    var rowClass = 'completed' + (isLatest ? ' latest' : '');
                    var nodeClass = 'completed';

                    var dateText = event.date || '-';
                    var timeText = event.time || '';
                    var descText = event.details || '';
                    var displayTitle = event.status || event.status_name || getStatusName(statusId);

                    if (statusId === 8) {
                        var evtDelivered = (typeof event.delivered_packages !== 'undefined' && event.delivered_packages !== null)
                            ? parseInt(event.delivered_packages) : null;
                        var evtPending = (typeof event.pending_packages !== 'undefined' && event.pending_packages !== null)
                            ? parseInt(event.pending_packages) : null;
                        var evtTotal = (typeof event.total_packages !== 'undefined' && event.total_packages !== null)
                            ? parseInt(event.total_packages) : totalPackages;

                        if (!evtIsPartial && !evtIsFull && evtDelivered !== null) {
                            evtIsPartial = evtPending !== null && evtPending > 0 && evtDelivered < evtTotal;
                            evtIsFull = evtTotal > 0 && evtDelivered >= evtTotal;
                        }

                        if (evtIsPartial && evtDelivered !== null) {
                            displayTitle = 'Partial Delivery - ' + evtDelivered + '/' + evtTotal + ' Packages Delivered';
                            if (!descText) {
                                descText = 'Your consignment <strong style="color:#000;">' + (details.grn_no || '') + '</strong> has been partially delivered. ' +
                                    '<strong style="color:#000;">' + evtDelivered + '/' + evtTotal + ' packages</strong> have been delivered successfully. ' +
                                    '<strong style="color:#DD111E;">' + (evtPending !== null ? evtPending : Math.max(0, evtTotal - evtDelivered)) + ' packages are still pending.</strong>';
                            }
                        } else if (evtIsFull) {
                            var fullTotal = evtTotal || totalPackages;
                            displayTitle = 'Fully Delivered - ' + fullTotal + '/' + fullTotal + ' Packages';
                        }
                    }

                    if (evtIsPartial || String(displayTitle).toLowerCase().indexOf('partial delivery') !== -1) {
                        rowClass += ' partial';
                    }

                    timelineHtml +=
                    '<div class="timeline-row ' + rowClass + '">'+
                        '<div class="timeline-node-col">'+
                            '<div class="timeline-node ' + nodeClass + '"></div>'+
                        '</div>'+
                        '<div class="timeline-content-col">'+
                            '<div class="timeline-datetime">' + dateText + (timeText ? ' at ' + timeText : '') + '</div>'+
                            '<div class="timeline-status">' + displayTitle + '</div>'+
                            '<p class="timeline-desc">' + descText + '</p>'+
                        '</div>'+
                    '</div>';
                }

                if (currentStatusId === 1) {
                    var pendingRowHtml =
                    '<div class="timeline-row pending">'+
                        '<div class="timeline-node-col">'+
                            '<div class="timeline-node pending"></div>'+
                        '</div>'+
                        '<div class="timeline-content-col">'+
                            '<div class="timeline-datetime">Awaiting Next Update</div>'+
                            '<div class="timeline-status">Awaiting Pickup</div>'+
                            '<p class="timeline-desc">'+
                            'Your shipment has been booked successfully and is currently awaiting pickup from the consignor location. The next tracking update will be available once the pickup process has been completed.'+
                            '</p>'+
                        '</div>'+
                    '</div>';
                    timelineHtml = pendingRowHtml + timelineHtml;
                }
            }

            detailedTimeline.innerHTML = timelineHtml;

            resultContainer.style.display = 'block';
        }
    });

    var ratingSaveInFlight = false;

    function isRatingLocked() {
        var ratingScale = document.getElementById('trackingRatingScale');
        return ratingScale && ratingScale.getAttribute('data-rating-locked') === '1';
    }

    function updateRatingPointer(rating) {
        var pointer = document.getElementById('ratingPointer');
        if (!pointer) return;
        if (!rating || rating < 1 || rating > 10) {
            pointer.classList.remove('is-visible');
            return;
        }
        var pct = ((rating - 0.5) / 10) * 100;
        pointer.style.left = pct + '%';
        pointer.classList.add('is-visible');
    }

    function updateRatingSummary(rating, options) {
        options = options || {};
        var ratingSection = document.getElementById('trackingRatingSection');
        var savedEl = document.getElementById('trackingRatingSaved');
        var savedRow = document.getElementById('trackingRatingSavedRow');
        var editHint = document.getElementById('trackingRatingSavedEditHint');
        if (!ratingSection || !savedEl) return;

        if (rating > 0) {
            ratingSection.querySelector('h6').textContent = options.editing
                ? 'Update your delivery experience rating'
                : 'Your delivery experience rating';
            if (savedRow) {
                savedRow.classList.add('is-visible');
                savedRow.classList.toggle('is-editing', !!options.editing);
            }
            savedEl.textContent = 'You rated this delivery ' + rating + '/10';
            if (editHint) {
                editHint.textContent = options.editing
                    ? 'Current rating: ' + rating + '/10 — choose a new score below'
                    : '';
            }
        } else {
            ratingSection.querySelector('h6').textContent = 'How was your delivery experience?';
            if (savedRow) {
                savedRow.classList.remove('is-visible');
                savedRow.classList.remove('is-editing');
            }
            savedEl.textContent = '';
            if (editHint) editHint.textContent = '';
        }
    }

    function applyRatingVisual(rating) {
        var ratingScale = document.getElementById('trackingRatingScale');
        if (!ratingScale) return;

        ratingScale.querySelectorAll('.rating-segment-btn').forEach(function(btn) {
            var score = parseInt(btn.getAttribute('data-rating'));
            btn.classList.toggle('is-selected', rating > 0 && score === rating);
        });

        updateRatingPointer(rating);
    }

    function lockRatingWidget(rating) {
        var ratingScale = document.getElementById('trackingRatingScale');
        var widget = document.getElementById('trackingRatingWidget');
        if (!ratingScale) return;

        ratingScale.setAttribute('data-selected-rating', String(rating));
        ratingScale.setAttribute('data-rating-locked', '1');
        if (widget) widget.classList.add('is-locked');

        applyRatingVisual(rating);
        updateRatingSummary(rating);

        ratingScale.querySelectorAll('.rating-segment-btn').forEach(function(btn) {
            btn.disabled = true;
        });

        ratingScale.removeAttribute('data-rating-editing');
    }

    function unlockRatingForEdit() {
        var ratingScale = document.getElementById('trackingRatingScale');
        var widget = document.getElementById('trackingRatingWidget');
        if (!ratingScale || !widget) return;

        var current = parseInt(ratingScale.getAttribute('data-selected-rating')) || 0;
        if (!current) return;

        ratingScale.setAttribute('data-rating-locked', '0');
        ratingScale.setAttribute('data-rating-editing', '1');
        widget.classList.remove('is-locked');

        ratingScale.querySelectorAll('.rating-segment-btn').forEach(function(btn) {
            btn.disabled = false;
        });

        applyRatingVisual(current);
        updateRatingSummary(current, { editing: true });
    }

    window.editTrackingRating = function() {
        if (ratingSaveInFlight || !isRatingLocked()) return;
        unlockRatingForEdit();
    };

    function resetRatingWidget() {
        var ratingScale = document.getElementById('trackingRatingScale');
        var widget = document.getElementById('trackingRatingWidget');
        if (!ratingScale) return;

        ratingScale.setAttribute('data-selected-rating', '');
        ratingScale.setAttribute('data-rating-locked', '0');
        if (widget) widget.classList.remove('is-locked');

        ratingScale.querySelectorAll('.rating-segment-btn').forEach(function(btn) {
            btn.disabled = false;
        });

        applyRatingVisual(0);
        updateRatingSummary(0);
        ratingSaveInFlight = false;
    }

    function initRatingHoverPreview() {
        var ratingScale = document.getElementById('trackingRatingScale');
        if (!ratingScale || ratingScale.getAttribute('data-rating-hover-init') === '1') return;
        ratingScale.setAttribute('data-rating-hover-init', '1');

        ratingScale.querySelectorAll('.rating-segment-btn').forEach(function(btn) {
            btn.addEventListener('mouseenter', function() {
                if (isRatingLocked()) return;
                applyRatingVisual(parseInt(btn.getAttribute('data-rating')));
            });
        });

        ratingScale.addEventListener('mouseleave', function() {
            if (isRatingLocked()) return;
            var committed = parseInt(ratingScale.getAttribute('data-selected-rating')) || 0;
            applyRatingVisual(committed);
        });
    }

    initRatingHoverPreview();

    window.submitRating = function(rating) {
        if (isRatingLocked() || ratingSaveInFlight) return;

        var trackingCode = document.getElementById('resTrackingNo').textContent.replace('#', '');
        if (!trackingCode || trackingCode === '-') return;

        var ratingScale = document.getElementById('trackingRatingScale');
        var previousCommitted = ratingScale ? (parseInt(ratingScale.getAttribute('data-selected-rating')) || 0) : 0;
        var wasEditing = ratingScale && ratingScale.getAttribute('data-rating-editing') === '1';

        rating = parseInt(rating);
        if (rating < 1 || rating > 10) return;

        if (wasEditing && rating === previousCommitted) {
            if (ratingScale) ratingScale.removeAttribute('data-rating-editing');
            lockRatingWidget(rating);
            return;
        }

        ratingSaveInFlight = true;
        lockRatingWidget(rating);

        function restoreRatingAfterFailure() {
            if (wasEditing && previousCommitted) {
                if (ratingScale) ratingScale.removeAttribute('data-rating-editing');
                lockRatingWidget(previousCommitted);
            } else {
                resetRatingWidget();
            }
        }

        var xhr = new XMLHttpRequest();
        xhr.open('POST', '{{ route("track.rate") }}', true);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.onload = function() {
            ratingSaveInFlight = false;
            var savedEl = document.getElementById('trackingRatingSaved');
            if (xhr.status === 200) {
                try {
                    var resp = JSON.parse(xhr.responseText);
                    if (resp.status !== 'success') {
                        restoreRatingAfterFailure();
                        if (savedEl) savedEl.textContent = 'Could not save your rating. Please try again.';
                    }
                } catch (e) {
                    restoreRatingAfterFailure();
                }
            } else {
                restoreRatingAfterFailure();
                if (savedEl) savedEl.textContent = 'Could not save your rating. Please try again.';
            }
        };

        xhr.onerror = function() {
            ratingSaveInFlight = false;
            restoreRatingAfterFailure();
            var savedEl = document.getElementById('trackingRatingSaved');
            if (savedEl) savedEl.textContent = 'Could not save your rating. Please try again.';
        };

        xhr.send(JSON.stringify({ tracking_code: trackingCode, rating: rating }));
    };

    window.toggleConsignorPhone = function() {
        var display = document.getElementById('consignorPhoneDisplay');
        var toggle = document.getElementById('consignorPhoneToggle');
        var full = window._consignorPhoneFull || '';
        if (!full) return;
        if (display.textContent === full) {
            display.textContent = full.substring(0, 5) + '*****';
            toggle.textContent = 'Tap to Show Number';
        } else {
            display.textContent = full;
            toggle.textContent = 'Hide Number';
        }
    };
</script>
@endsection