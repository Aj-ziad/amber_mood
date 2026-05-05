{{-- Product Card Component - Amber Parfumerie --}}
{{-- Usage: @include('components.product-card', ['product' => $product, 'index' => $loop->index]) --}}

@php
    $delay = isset($index) ? ($index % 8) * 100 : 0;
@endphp

<div class="product-card animate-on-scroll group relative bg-white rounded-2xl overflow-hidden cursor-pointer
            transition-shadow duration-500 hover:shadow-[0_20px_60px_-15px_rgba(26,107,90,0.15)]"
     style="transition-delay: {{ $delay }}ms;"
     onclick="window.location='{{ route('product.show', $product) }}'">

    {{-- Skeleton shimmer placeholder (hidden once loaded) --}}
    <div class="skeleton-card absolute inset-0 z-10 bg-white">
        <div class="w-full aspect-[3/4] bg-gray-100 skeleton-shimmer"></div>
        <div class="p-4 space-y-3">
            <div class="h-3 w-1/3 bg-gray-100 rounded skeleton-shimmer"></div>
            <div class="h-4 w-full bg-gray-100 rounded skeleton-shimmer"></div>
            <div class="h-4 w-2/3 bg-gray-100 rounded skeleton-shimmer"></div>
            <div class="h-4 w-1/4 bg-gray-100 rounded skeleton-shimmer"></div>
        </div>
    </div>

    {{-- Image Container --}}
    <div class="relative aspect-[3/4] overflow-hidden bg-[#f5f3ef]">
        @if($product->primary_image_url)
            <img
                src="{{ $product->primary_image_url }}"
                alt="{{ $product->name }}"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                onload="this.closest('.product-card').querySelector('.skeleton-card').style.display='none'"
            >
        @else
            {{-- Initials Placeholder --}}
            <div class="w-full h-full flex items-center justify-center bg-[#f0ede8]">
                <div class="w-20 h-20 rounded-full bg-[#1A6B5A] flex items-center justify-center">
                    <span class="text-white font-heading text-2xl font-bold">
                        {{ strtoupper(substr($product->vendor ?? $product->name, 0, 1)) }}
                    </span>
                </div>
            </div>
        @endif

        {{-- Add to Cart Slide-Up Button --}}
        <div class="absolute bottom-0 left-0 right-0 translate-y-full group-hover:translate-y-0
                    transition-transform duration-500 ease-out z-20">
            <button
                onclick="event.stopPropagation(); addToCart({{ $product->id }})"
                class="btn-ripple w-full bg-[#1A6B5A] text-white py-3.5 text-xs font-body font-semibold uppercase tracking-widest
                       hover:bg-[#155a4a] transition-colors duration-300">
                Ajouter au panier
            </button>
        </div>

        {{-- Discount Badge --}}
        @if($product->compare_at_price && $product->compare_at_price > $product->price)
            @php
                $discount = round((1 - $product->price / $product->compare_at_price) * 100);
            @endphp
            <div class="absolute top-3 left-3 bg-[#1A6B5A] text-white text-[10px] font-body font-bold px-2.5 py-1 rounded-full uppercase tracking-wider z-10">
                -{{ $discount }}%
            </div>
        @endif
    </div>

    {{-- Product Info --}}
    <div class="p-4 pb-5">
        {{-- Brand / Category --}}
        <p class="text-[10px] font-body text-[#6B6B6B] uppercase tracking-[0.15em] mb-1.5 truncate">
            {{ $product->vendor ?? ($product->category->name ?? 'Amber') }}
        </p>

        {{-- Product Name --}}
        <h3 class="font-body text-sm font-medium text-[#1A1A1A] leading-snug mb-2 line-clamp-2">
            {{ $product->name }}
        </h3>

        {{-- Price --}}
        <div class="flex items-center gap-2">
            <span class="text-[#1A6B5A] font-body font-bold text-sm">{{ number_format($product->price, 2) }} DH</span>
            @if($product->compare_at_price && $product->compare_at_price > $product->price)
                <span class="text-[#999] font-body text-xs line-through">{{ number_format($product->compare_at_price, 2) }} DH</span>
            @endif
        </div>
    </div>
</div>
