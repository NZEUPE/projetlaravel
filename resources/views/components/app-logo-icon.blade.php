{{--
    NZ Monogram — bold geometric letterforms for the hotel brand.
    Uses fill="currentColor" so it adapts to any text-color class.
    ViewBox: 0 0 44 40
--}}
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 44 40" {{ $attributes }}>
    {{-- ── N Letter (x: 0–20) ─────────────────── --}}

    {{-- Left vertical bar --}}
    <rect x="1"  y="5" width="5" height="30" fill="currentColor"/>

    {{-- Right vertical bar --}}
    <rect x="15" y="5" width="5" height="30" fill="currentColor"/>

    {{-- Diagonal: top-right of left bar → bottom-left of right bar --}}
    <polygon points="6,5 11,4 20,34 15,35" fill="currentColor"/>

    {{-- ── Z Letter (x: 22–43) ────────────────── --}}

    {{-- Top horizontal bar --}}
    <rect x="22" y="5"  width="20" height="5" fill="currentColor"/>

    {{-- Bottom horizontal bar --}}
    <rect x="22" y="30" width="20" height="5" fill="currentColor"/>

    {{-- Diagonal: top-right to bottom-left --}}
    <polygon points="42,10 37,10 22,30 27,30" fill="currentColor"/>
</svg>
