@props([
    'title',
    'image' => null,
    'price',
    'originalPrice' => null,
    'discountPercent' => null,
    'isTopSeller' => false,
    'url' => '#',
    'productId' => null,
])

@php
    $resolvedImage = null;
    if (is_string($image) && trim($image) !== '') {
        $resolvedImage = (str_starts_with($image, 'http://') || str_starts_with($image, 'https://'))
            ? $image
            : asset($image);
    }
@endphp

<article class="bsuper-product-card">
    @if ($isTopSeller)
        <div class="bsuper-badge-top-seller" aria-label="Top Seller">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path>
            </svg>
            <span>TOP SELLER</span>
        </div>
    @endif

    @if ($discountPercent)
        <div class="bsuper-badge-sale" aria-label="Sale {{ $discountPercent }}% off">
            <span>SALE</span>
            <span>{{ $discountPercent }}%</span>
            <span>OFF</span>
        </div>
    @endif

    <a href="{{ $url }}" class="bsuper-product-img-wrap">
        @if ($resolvedImage)
            <img
                src="{{ $resolvedImage }}"
                alt="{{ $title }}"
                class="bsuper-product-img"
                loading="lazy"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
            >
            <div class="bsuper-product-img-placeholder" style="display: none; flex-direction: column; align-items: center; justify-content: center; color: #9CA3AF; font-size: 11px; gap: 4px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <path d="m21 15-5-5L5 21"></path>
                </svg>
                <span>No Image</span>
            </div>
        @else
            <div class="bsuper-product-img-placeholder" style="display: flex; flex-direction: column; align-items: center; justify-content: center; color: #9CA3AF; font-size: 11px; gap: 4px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                    <path d="m21 15-5-5L5 21"></path>
                </svg>
                <span>No Image</span>
            </div>
        @endif
    </a>

    <div class="bsuper-product-body">
        <a href="{{ $url }}" class="bsuper-product-title" title="{{ $title }}">
            {{ $title }}
        </a>

        <div class="bsuper-product-price-row">
            <span class="bsuper-product-price">Rs {{ number_format((float) $price, 2) }}</span>
            @if ($originalPrice !== null && (float) $originalPrice > (float) $price)
                <span class="bsuper-product-old-price">Rs {{ number_format((float) $originalPrice, 2) }}</span>
            @endif
        </div>

        <button
            type="button"
            class="bsuper-product-add-btn"
            @if ($productId) data-product-id="{{ $productId }}" @endif
        >
            ADD
        </button>
    </div>
</article>

