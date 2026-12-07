@props(['slug', 'icon' => null, 'size' => 'size-4'])

<svg viewBox="0 0 24 24" class="{{ $size }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($icon ?? $slug)
        @case('dien-tro')
            <path d="M2 12h4m12 0h4"/>
            <rect x="6" y="8" width="12" height="8" rx="3"/>
            <path d="M9 8v8m3-8v8m3-8v8"/>
            @break
        @case('tu-dien')
            <path d="M5 8c0-1.7 3.1-3 7-3s7 1.3 7 3v8c0 1.7-3.1 3-7 3s-7-1.3-7-3V8Z"/>
            <ellipse cx="12" cy="8" rx="7" ry="3"/>
            <path d="M5 11c0 1.7 3.1 3 7 3s7-1.3 7-3M9 20v2m6-2v2"/>
            @break
        @case('ban-dan-ic')
            <rect x="6" y="6" width="12" height="12" rx="2"/>
            <rect x="9" y="9" width="6" height="6" rx="1"/>
            <path d="M9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4"/>
            @break
        @case('vi-dieu-khien')
            <rect x="6" y="6" width="12" height="12" rx="2"/>
            <path d="M9 2v4m6-4v4M9 18v4m6-4v4M2 9h4m-4 6h4m12-6h4m-4 6h4"/>
            <path d="M9 10h6v4H9zM10.5 12h3"/>
            @break
        @case('module-cam-bien')
            <rect x="8" y="7" width="8" height="10" rx="2"/>
            <circle cx="12" cy="12" r="2"/>
            <path d="M5.5 9.5a3.5 3.5 0 0 0 0 5m13-5a3.5 3.5 0 0 1 0 5M3 7a7 7 0 0 0 0 10m18-10a7 7 0 0 1 0 10M10 17v4m4-4v4"/>
            @break
        @case('board-phat-trien')
            <rect x="5" y="4" width="14" height="16" rx="2"/>
            <circle cx="8" cy="7" r="1"/>
            <circle cx="16" cy="17" r="1"/>
            <path d="M10 7h4v3h-4zm0 6h4v4h-4zM2 8h3m-3 4h3m-3 4h3m14-8h3m-3 4h3m-3 4h3"/>
            @break
        @case('dung-cu-phu-kien')
            <path d="M14 5a4.5 4.5 0 0 0-5.5 5.5L3 16l5 5 5.5-5.5A4.5 4.5 0 0 0 19 10l-3 3-4-4 3-3Z"/>
            <path d="m14 15 6 6m-1-9 2-2a3 3 0 0 0-4-4l-2 2M3 3l6 6"/>
            @break
        @case('diode')
            <path d="M2 12h6m8 0h6"/>
            <path d="m8 7 8 5-8 5V7Z"/>
            <path d="M16 7v10"/>
            @break
        @case('transistor')
            <circle cx="12" cy="12" r="5"/>
            <path d="M12 2v5m0 10v5M2 17h5l4-4m11 4h-5l-4-4m-3-4 4 4m-2-2 3-3"/>
            <path d="m15 8 1 3-3-1"/>
            @break
        @case('led')
            <path d="M2 12h6m8 0h6"/>
            <path d="m8 7 8 5-8 5V7Zm8 0v10"/>
            <path d="m13 5 3-3m-3 0h3v3m0 2 3-3m-3 0h3v3"/>
            @break
        @case('cuon-cam')
            <path d="M2 12h2m16 0h2"/>
            <path d="M4 12a2 2 0 0 1 4 0 2 2 0 0 1 4 0 2 2 0 0 1 4 0 2 2 0 0 1 4 0"/>
            <path d="M8 12v-1m4 1v-1m4 1v-1"/>
            @break
        @case('relay')
            <rect x="3" y="7" width="7" height="10" rx="1.5"/>
            <path d="M5 10h3m-3 4h3m5-2h2l4-4m-4 4 4 4m0-8h3m-3 8h3M2 12h1m7 0h3"/>
            <circle cx="19" cy="8" r="1"/><circle cx="19" cy="16" r="1"/>
            @break
        @case('connector')
            <path d="M8 5v5m4-5v5m4-5v5M6 10h12v5a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4v-5Z"/>
            <path d="M9 19v3m6-3v3M4 12H2m20 0h-2"/>
            @break
        @case('power')
            <path d="M5 8h14v8H5zM2 10v4m20-4v4M9 10v4m6-4v4"/>
            <path d="M9 5V3m6 2V3"/>
            @break
        @case('circuit')
            <path d="M3 5h6v5H3zM15 14h6v5h-6z"/>
            <path d="M9 7h4a3 3 0 0 1 3 3v4m-4-7v3m0 0h4M3 17h4a3 3 0 0 0 3-3v-2"/>
            <circle cx="3" cy="5" r="1"/><circle cx="21" cy="19" r="1"/>
            @break
        @case('antenna')
            <path d="M12 12v9m-4 0h8m-4-9-4-4m4 4 4-4"/>
            <circle cx="12" cy="12" r="1.5"/>
            <path d="M5.5 5.5a9 9 0 0 0 0 13m13-13a9 9 0 0 1 0 13M8.5 8.5a5 5 0 0 0 0 7m7-7a5 5 0 0 1 0 7"/>
            @break
        @case('multimeter')
            <rect x="5" y="2" width="14" height="18" rx="2.5"/>
            <rect x="8" y="5" width="8" height="4" rx=".5"/>
            <circle cx="12" cy="13" r="2"/>
            <path d="M9 20v2m6-2v2m-5-7-4 7m9-7 4 7"/>
            @break
        @case('oscilloscope')
            <rect x="2" y="4" width="20" height="15" rx="2"/>
            <path d="M5 12h3l2-4 3 8 2-4h4M8 22h8m-4-3v3"/>
            @break
        @case('crystal')
            <path d="m8 3 8 0 4 9-4 9H8l-4-9 4-9Z"/>
            <path d="M9 3v18m6-18v18M2 9h2m16 0h2M2 15h2m16 0h2"/>
            @break
        @case('fuse')
            <path d="M2 12h4m12 0h4"/>
            <rect x="6" y="8" width="12" height="8" rx="4"/>
            <path d="m9 12 2 2 4-4"/>
            @break
        @case('motor')
            <circle cx="12" cy="12" r="8"/>
            <path d="M2 12h2m16 0h2M8 8v8m8-8v8M8 12h8m-4-4v8"/>
            <path d="m8 4 2 2m6-2-2 2m-6 12 2-2m6 2-2-2"/>
            @break
        @default
            <rect x="5" y="5" width="14" height="14" rx="2"/>
            <path d="M9 9h6v6H9z"/>
    @endswitch
</svg>
