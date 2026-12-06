@props(['slug', 'size' => 'size-4'])

<svg viewBox="0 0 24 24" class="{{ $size }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($slug)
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
        @default
            <rect x="5" y="5" width="14" height="14" rx="2"/>
            <path d="M9 9h6v6H9z"/>
    @endswitch
</svg>
