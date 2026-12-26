@props(['variant' => 'campus', 'alt' => 'Ilustrasi placeholder', 'class' => 'w-full h-full', 'path' => null])

@php
    $id = 'ph-'.str_replace('.', '', uniqid('', true));
    $normalized = match ($variant) {
        'nursing', 'pharmacy', 'hospital', 'puskesmas', 'clinic', 'apotek', 'portrait', 'campus' => $variant,
        default => 'campus',
    };
@endphp

@if ($path)
    <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('media.media_disk', 'public'))->url($path) }}"
         alt="{{ $alt }}"
         {{ $attributes->merge(['class' => 'block object-cover '.$class]) }}
         loading="lazy">
@else
<svg {{ $attributes->merge(['class' => 'block '.$class]) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 400" preserveAspectRatio="xMidYMid slice" role="img" aria-label="{{ $alt }}">
    <defs>
        @switch($normalized)
            @case('portrait')
                <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#CCFBF1" />
                    <stop offset="100%" stop-color="#FDBA74" />
                </linearGradient>
                @break
            @case('pharmacy')
                <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#FFEDD5" />
                    <stop offset="100%" stop-color="#FDBA74" />
                </linearGradient>
                @break
            @case('clinic')
                <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#FFE4E6" />
                    <stop offset="100%" stop-color="#FDBA74" />
                </linearGradient>
                @break
            @case('puskesmas')
                <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#DCFCE7" />
                    <stop offset="100%" stop-color="#5EEAD4" />
                </linearGradient>
                @break
            @case('apotek')
                <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#D1FAE5" />
                    <stop offset="100%" stop-color="#0F766E" />
                </linearGradient>
                @break
            @case('hospital')
                <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#CFFAFE" />
                    <stop offset="100%" stop-color="#0F766E" />
                </linearGradient>
                @break
            @case('nursing')
                <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#99F6E4" />
                    <stop offset="100%" stop-color="#0F766E" />
                </linearGradient>
                @break
            @default
                <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#CCFBF1" />
                    <stop offset="100%" stop-color="#38BDF8" />
                </linearGradient>
                @break
        @endswitch
    </defs>

    <rect width="640" height="400" fill="url(#{{ $id }})" />

    @switch($normalized)
        @case('portrait')
            <circle cx="520" cy="86" r="120" fill="#FFFFFF" fill-opacity="0.22" />
            <circle cx="96" cy="330" r="150" fill="#0F766E" fill-opacity="0.10" />
            <circle cx="320" cy="176" r="78" fill="#0F766E" fill-opacity="0.88" />
            <path d="M166 400c10-96 66-146 154-146s144 50 154 146Z" fill="#0F766E" fill-opacity="0.88" />
            <circle cx="320" cy="176" r="46" fill="#FFFFFF" fill-opacity="0.22" />
            <path d="M320 300c-38 0-68 22-84 58h168c-16-36-46-58-84-58Z" fill="#FFFFFF" fill-opacity="0.16" />
            @break
        @case('pharmacy')
            <circle cx="540" cy="80" r="110" fill="#FFFFFF" fill-opacity="0.28" />
            <circle cx="80" cy="330" r="130" fill="#C2410C" fill-opacity="0.10" />
            <g transform="rotate(-35 320 200)">
                <rect x="180" y="160" width="280" height="86" rx="43" fill="#FFFFFF" fill-opacity="0.9" />
                <path d="M320 160h97a43 43 0 0 1 0 86h-97Z" fill="#C2410C" fill-opacity="0.82" />
            </g>
            <rect x="250" y="245" width="110" height="56" rx="28" fill="#FFFFFF" fill-opacity="0.65" transform="rotate(18 305 273)" />
            <rect x="372" y="112" width="88" height="46" rx="23" fill="#FFFFFF" fill-opacity="0.55" transform="rotate(-12 416 135)" />
            @break
        @case('clinic')
            <circle cx="110" cy="90" r="130" fill="#FFFFFF" fill-opacity="0.30" />
            <circle cx="560" cy="330" r="140" fill="#C2410C" fill-opacity="0.08" />
            <path d="M320 296c-84-54-130-96-130-148a70 70 0 0 1 130-42 70 70 0 0 1 130 42c0 52-46 94-130 148Z" fill="#FFFFFF" fill-opacity="0.86" />
            <path d="M320 160v84" stroke="#C2410C" stroke-width="17" stroke-linecap="round" stroke-opacity="0.78" />
            <path d="M278 202h84" stroke="#C2410C" stroke-width="17" stroke-linecap="round" stroke-opacity="0.78" />
            @break
        @case('puskesmas')
            <circle cx="540" cy="80" r="105" fill="#FFFFFF" fill-opacity="0.34" />
            <circle cx="80" cy="330" r="120" fill="#0F766E" fill-opacity="0.10" />
            <path d="M196 196 320 100l124 96v158H196Z" fill="#FFFFFF" fill-opacity="0.86" />
            <rect x="292" y="270" width="56" height="84" rx="8" fill="#0F766E" fill-opacity="0.72" />
            <rect x="300" y="168" width="40" height="14" rx="7" fill="#0F766E" fill-opacity="0.78" />
            <rect x="313" y="155" width="14" height="40" rx="7" fill="#0F766E" fill-opacity="0.78" />
            <path d="M320 100 196 196h248Z" fill="#0F766E" fill-opacity="0.20" />
            <rect x="220" y="224" width="38" height="38" rx="8" fill="#0F766E" fill-opacity="0.16" />
            <rect x="382" y="224" width="38" height="38" rx="8" fill="#0F766E" fill-opacity="0.16" />
            @break
        @case('apotek')
            <circle cx="100" cy="80" r="120" fill="#FFFFFF" fill-opacity="0.24" />
            <circle cx="560" cy="330" r="140" fill="#FFFFFF" fill-opacity="0.12" />
            <path d="M222 186h196l-22 132H244Z" fill="#FFFFFF" fill-opacity="0.86" />
            <rect x="202" y="160" width="236" height="34" rx="17" fill="#FFFFFF" fill-opacity="0.96" />
            <rect x="272" y="102" width="96" height="58" rx="16" fill="#FFFFFF" fill-opacity="0.65" />
            <rect x="404" y="244" width="112" height="54" rx="27" fill="#FFFFFF" fill-opacity="0.82" transform="rotate(-24 460 271)" />
            <path d="M444 249a27 27 0 0 0 20 47" stroke="#0F766E" stroke-width="18" stroke-linecap="round" fill="none" stroke-opacity="0.55" />
            <rect x="160" y="286" width="78" height="42" rx="21" fill="#FFFFFF" fill-opacity="0.62" transform="rotate(18 199 307)" />
            @break
        @case('hospital')
            <circle cx="540" cy="86" r="110" fill="#FFFFFF" fill-opacity="0.26" />
            <circle cx="86" cy="326" r="130" fill="#FFFFFF" fill-opacity="0.10" />
            <rect x="186" y="126" width="190" height="228" rx="12" fill="#FFFFFF" fill-opacity="0.90" />
            <rect x="376" y="198" width="104" height="156" rx="10" fill="#FFFFFF" fill-opacity="0.68" />
            <rect x="296" y="168" width="18" height="46" rx="5" fill="#0F766E" fill-opacity="0.78" />
            <rect x="282" y="182" width="46" height="18" rx="5" fill="#0F766E" fill-opacity="0.78" />
            <rect x="214" y="228" width="36" height="28" rx="5" fill="#0F766E" fill-opacity="0.22" />
            <rect x="270" y="228" width="36" height="28" rx="5" fill="#0F766E" fill-opacity="0.22" />
            <rect x="326" y="228" width="36" height="28" rx="5" fill="#0F766E" fill-opacity="0.22" />
            <rect x="214" y="276" width="36" height="28" rx="5" fill="#0F766E" fill-opacity="0.22" />
            <rect x="326" y="276" width="36" height="28" rx="5" fill="#0F766E" fill-opacity="0.22" />
            <rect x="260" y="300" width="46" height="54" rx="6" fill="#0F766E" fill-opacity="0.68" />
            <rect x="404" y="232" width="46" height="26" rx="5" fill="#0F766E" fill-opacity="0.22" />
            <rect x="404" y="278" width="46" height="26" rx="5" fill="#0F766E" fill-opacity="0.22" />
            <path d="M0 354h640" stroke="#FFFFFF" stroke-opacity="0.35" stroke-width="12" />
            @break
        @case('nursing')
            <circle cx="110" cy="80" r="120" fill="#FFFFFF" fill-opacity="0.22" />
            <circle cx="546" cy="330" r="136" fill="#FFFFFF" fill-opacity="0.12" />
            <circle cx="320" cy="200" r="112" fill="#FFFFFF" fill-opacity="0.90" />
            <rect x="288" y="132" width="64" height="136" rx="16" fill="#0F766E" fill-opacity="0.82" />
            <rect x="252" y="168" width="136" height="64" rx="16" fill="#0F766E" fill-opacity="0.82" />
            <path d="M92 230h86l24-46 36 92 28-56 22 34h268" fill="none" stroke="#FFFFFF" stroke-width="12" stroke-linecap="round" stroke-linejoin="round" stroke-opacity="0.72" />
            @break
        @default
            <circle cx="520" cy="88" r="118" fill="#FFFFFF" fill-opacity="0.32" />
            <circle cx="92" cy="322" r="140" fill="#0F766E" fill-opacity="0.10" />
            <rect x="150" y="176" width="150" height="178" rx="12" fill="#FFFFFF" fill-opacity="0.86" />
            <rect x="300" y="118" width="190" height="236" rx="14" fill="#FFFFFF" fill-opacity="0.92" />
            <rect x="340" y="158" width="40" height="32" rx="6" fill="#0F766E" fill-opacity="0.24" />
            <rect x="410" y="158" width="40" height="32" rx="6" fill="#0F766E" fill-opacity="0.24" />
            <rect x="340" y="212" width="40" height="32" rx="6" fill="#0F766E" fill-opacity="0.24" />
            <rect x="410" y="212" width="40" height="32" rx="6" fill="#0F766E" fill-opacity="0.24" />
            <rect x="366" y="278" width="58" height="76" rx="8" fill="#0F766E" fill-opacity="0.68" />
            <rect x="184" y="214" width="34" height="26" rx="5" fill="#0F766E" fill-opacity="0.20" />
            <rect x="232" y="214" width="34" height="26" rx="5" fill="#0F766E" fill-opacity="0.20" />
            <rect x="184" y="262" width="34" height="26" rx="5" fill="#0F766E" fill-opacity="0.20" />
            <rect x="232" y="262" width="34" height="26" rx="5" fill="#0F766E" fill-opacity="0.20" />
            <circle cx="486" cy="112" r="28" fill="#FFFFFF" fill-opacity="0.55" />
            <path d="M486 96v32M470 112h32" stroke="#0F766E" stroke-width="7" stroke-linecap="round" stroke-opacity="0.72" />
            <path d="M0 354h640" stroke="#FFFFFF" stroke-opacity="0.35" stroke-width="12" />
            @break
    @endswitch
</svg>
@endif
