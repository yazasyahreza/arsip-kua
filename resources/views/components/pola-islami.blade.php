{{-- Pola geometris bintang delapan sebagai latar hero dan footer. Digambar langsung (SVG), tanpa file gambar. --}}
@props(['id' => 'bintang-delapan'])
<svg class="pointer-events-none absolute inset-0 -z-10 h-full w-full text-white opacity-[0.09]" aria-hidden="true">
    <defs>
        <pattern id="{{ $id }}" width="72" height="72" patternUnits="userSpaceOnUse">
            <g fill="none" stroke="currentColor" stroke-width="1.2">
                <path d="M20 20h32v32H20z" />
                <path d="M36 13.4 58.6 36 36 58.6 13.4 36z" />
                <path d="M36 0v13.4M36 58.6V72M0 36h13.4M58.6 36H72M0 0l20 20M72 0 52 20M0 72l20-20M72 72 52 52" />
            </g>
        </pattern>
    </defs>
    <rect width="100%" height="100%" fill="url(#{{ $id }})" />
</svg>
