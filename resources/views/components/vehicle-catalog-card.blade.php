@php
    $code = strtoupper(trim((string) ($vehicle['type_code'] ?? '')));
    $slug = trim((string) ($vehicle['slug'] ?? $vehicle['image_code'] ?? strtolower(str_replace('_', '-', $code))));
    $imageFolder = trim((string) ($vehicle['image_folder'] ?? 'vehicles'));
    $transportMode = $transportMode ?? ($roadMode ?? ['id' => 0, 'name' => 'Road Transport']);
    $transportKind = $transportKind ?? 'road';
    $modeId = (int) ($transportMode['id'] ?? 0);
    $modeLabel = (string) ($transportMode['name'] ?? 'Road Transport');
    $capacityKg = null;
    if (is_numeric($vehicle['capacity'] ?? null)) {
        $cap = (float) $vehicle['capacity'];
        $uom = strtoupper(trim((string) ($vehicle['capacity_uom'] ?? 'Ton')));
        $capacityKg = ($uom === 'KG') ? $cap : $cap * 1000;
    }
@endphp
<article
    class="ew-vcatalog-card"
    data-ew-vcatalog-card
    data-code="{{ $slug }}"
    data-name="{{ $vehicle['type_name'] ?? '' }}"
    data-body="{{ strtoupper(trim((string) ($vehicle['body_type'] ?? ''))) }}"
    data-length="{{ $vehicle['dim_length'] ?? '' }}"
    data-capacity-kg="{{ $capacityKg ?? '' }}"
    data-mode-id="{{ $modeId }}"
    data-mode-label="{{ $modeLabel }}"
    data-transport-kind="{{ $transportKind }}"
    data-image-folder="{{ $imageFolder }}"
    data-image-slug="{{ $slug }}"
>
    <div class="ew-vcatalog-card__media">
        <img
            src="{{ asset('assets/images/' . $imageFolder . '/' . $slug . '.webp') }}"
            alt="{{ $vehicle['type_name'] ?? 'Road vehicle' }}"
            width="480"
            height="320"
            loading="lazy"
            decoding="async"
            data-ew-vcatalog-img
        >
    </div>
    <div class="ew-vcatalog-card__body">
        <h3 class="ew-vcatalog-card__title">{{ $vehicle['type_name'] ?? 'Vehicle' }}</h3>
        @if($transportKind === 'road')
            <p class="ew-vcatalog-card__meta">
                @if(!empty($vehicle['body_label']) && $vehicle['body_label'] !== '—')
                    <span>{{ $vehicle['body_label'] }}</span>
                    @if(!empty($vehicle['payload']) && $vehicle['payload'] !== '—')
                        <span aria-hidden="true"> · </span>
                    @endif
                @endif
                @if(!empty($vehicle['payload']) && $vehicle['payload'] !== '—')
                    <span>Payload {{ $vehicle['payload'] }}</span>
                @endif
            </p>
        @elseif(!empty($vehicle['body_label']) && $vehicle['body_label'] !== '—')
            <p class="ew-vcatalog-card__meta">{{ $vehicle['body_label'] }}</p>
        @endif
        @if(!empty($vehicle['dimensions']) && $vehicle['dimensions'] !== '—' && $vehicle['dimensions'] !== ($vehicle['body_label'] ?? ''))
            <p class="ew-vcatalog-card__meta">{{ $vehicle['dimensions'] }}</p>
        @endif
        <div class="ew-vcatalog-card__foot">
            <button type="button" class="ew-vcatalog-card__quote-btn" data-ew-vcatalog-quote>
                Get Quote
                <i class="icon-right-arrow-up" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</article>