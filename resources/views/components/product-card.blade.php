@props([
    'title',
    'image',
    'price',
    'originalPrice' => null,
    'discountPercent' => null,
    'isTopSeller' => false,
    'url' => '#',
    'productId' => null,
])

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
        <img
            src="{{ asset($image) }}"
            alt="{{ $title }}"
            class="bsuper-product-img"
            loading="lazy"
        >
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

