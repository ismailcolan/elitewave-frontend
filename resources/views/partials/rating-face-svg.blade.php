@php
    $tier = (int) ($tier ?? 3);
@endphp
<svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <circle cx="10" cy="12" r="2.2" fill="#fff"/>
    <circle cx="22" cy="12" r="2.2" fill="#fff"/>
    @if ($tier === 1)
        <path d="M9 22c2-3 12-3 14 0" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>
        <path d="M8 10l3 1M24 10l-3 1" stroke="#fff" stroke-width="1.8" stroke-linecap="round"/>
    @elseif ($tier === 2)
        <path d="M10 22c1.5-2 10.5-2 12 0" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>
    @elseif ($tier === 3)
        <line x1="10" y1="22" x2="22" y2="22" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>
    @elseif ($tier === 4)
        <path d="M10 20c2 2.5 10 2.5 12 0" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>
    @else
        <path d="M9 18c2.5 4 11.5 4 14 0" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/>
        <path d="M8.5 11.5c1.2-1.2 2.8-1.2 4 0M19.5 11.5c1.2-1.2 2.8-1.2 4 0" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/>
    @endif
</svg>
