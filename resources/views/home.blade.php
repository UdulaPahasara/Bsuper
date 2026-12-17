@extends('layouts.app')

@section('title', 'B Super Food City — Fresh Groceries & Daily Essentials')

@push('styles')
<style>
    .bsuper-hero-section {
        width: 100%;
        background-color: #FFFFFF;
        margin-top: 0;
    }

    .bsuper-hero-container {
        width: 100%;
        max-width: 1440px;
        height: 617px;
        margin: 0 auto;
        overflow: hidden;
    }

    .bsuper-hero-link {
        display: block;
        width: 100%;
        height: 100%;
    }

    .bsuper-hero-img {
        width: 100%;
        height: 617px;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .bsuper-trust-section {
        width: 100%;
        background-color: #FFFFFF;
    }

    .bsuper-trust-container {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding: 40px 93px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 24px;
    }

    .bsuper-feature-box {
        width: 118px;
        min-height: 104px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        flex-shrink: 0;
    }

    .bsuper-feature-icon {
        width: 24px;
        height: 19px;
        object-fit: contain;
        margin-bottom: 12px;
        display: block;
    }

    .bsuper-feature-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 12px;
        line-height: 100%;
        color: #DC0D15;
        margin: 0 0 6px 0;
    }

    .bsuper-feature-subtitle {
        font-family: 'Montserrat', sans-serif;
        font-weight: 400;
        font-size: 10px;
        line-height: 135%;
        color: #555555;
        margin: 0;
    }

    @media (max-width: 1024px) {
        .bsuper-hero-container,
        .bsuper-hero-img {
            height: 460px;
        }

        .bsuper-trust-container {
            padding: 32px 32px;
            flex-wrap: wrap;
            justify-content: center;
            gap: 28px;
        }
    }

    @media (max-width: 640px) {
        .bsuper-hero-container,
        .bsuper-hero-img {
            height: 280px;
        }

        .bsuper-trust-container {
            padding: 28px 16px;
            gap: 20px;
        }

        .bsuper-feature-box {
            width: calc(50% - 10px);
            max-width: 150px;
        }
    }

    /* Shop by Category */
    .bsuper-category-section {
        width: 100%;
        background-color: #FFFFFF;
    }

    .bsuper-category-container {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding: 32px 64px 72px;
    }

    .bsuper-category-heading {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 26px;
        line-height: 120%;
        color: #111111;
        text-align: center;
        margin: 0 0 40px 0;
    }

    .bsuper-category-rows {
        display: flex;
        flex-direction: column;
        gap: 36px;
    }

    .bsuper-category-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: flex-start;
        gap: 36px 44px;
    }

    .bsuper-category-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 204px;
        text-align: center;
        transition: transform 0.2s ease;
    }

    .bsuper-category-card:hover {
        transform: translateY(-4px);
    }

    .bsuper-category-circle {
        width: 214px;
        height: 214px;
        border: 2px solid rgba(216, 1, 34, 1);
        border-radius: 50%;
        background-color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        transition: box-shadow 0.2s ease;
    }

    .bsuper-category-card:hover .bsuper-category-circle {
        box-shadow: 0 8px 20px rgba(216, 1, 34, 0.14);
    }

    .bsuper-category-img {
        display: block;
        object-fit: contain;
        max-width: 204px;
        max-height: 202px;
    }

    .bsuper-category-label {
        margin: 14px 0 0 0;
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 14px;
        line-height: 125%;
        color: #222222;
    }

    @media (max-width: 1024px) {
        .bsuper-category-container {
            padding: 28px 32px 56px;
        }

        .bsuper-category-row {
            gap: 28px 28px;
        }
    }

    @media (max-width: 640px) {
        .bsuper-category-container {
            padding: 24px 16px 48px;
        }

        .bsuper-category-heading {
            font-size: 22px;
            margin-bottom: 28px;
        }

        .bsuper-category-rows {
            gap: 24px;
        }

        .bsuper-category-row {
            gap: 20px 16px;
        }

        .bsuper-category-card {
            width: calc(50% - 8px);
            max-width: 165px;
        }

        .bsuper-category-circle {
            width: 150px;
            height: 150px;
        }

        .bsuper-category-img {
            max-width: 88% !important;
            max-height: 88% !important;
            width: auto !important;
            height: auto !important;
        }

        .bsuper-category-label {
            font-size: 13px;
            margin-top: 10px;
        }
    }

    /* Reusable Product Card */
    .bsuper-product-card {
        width: 100%;
        max-width: 203px;
        height: 308px;
        margin: 0 auto;
        background-color: #FFFFFF;
        border: 1px solid #E8E8E8;
        border-radius: 6px;
        padding: 12px 8px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        position: relative;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .bsuper-product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    }

    .bsuper-badge-top-seller {
        width: 69px;
        height: 45px;
        position: absolute;
        top: 0;
        left: 0;
        background-color: #DC0D15;
        color: #FFFFFF;
        border-radius: 5px 0 6px 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 8px;
        line-height: 100%;
        text-align: center;
        z-index: 2;
    }

    .bsuper-badge-sale {
        position: absolute;
        top: 0;
        right: 0;
        background-color: #358C19;
        color: #FFFFFF;
        padding: 5px 7px;
        border-radius: 0 5px 0 6px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 9px;
        line-height: 1.15;
        z-index: 2;
    }

    .bsuper-product-img-wrap {
        width: 100%;
        height: 156px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 8px;
    }

    .bsuper-product-img {
        max-width: 100%;
        max-height: 144px;
        object-fit: contain;
        display: block;
    }

    .bsuper-product-body {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .bsuper-product-title {
        width: 100%;
        max-width: 202px;
        height: 34px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 14px;
        line-height: 120%;
        letter-spacing: 0;
        text-align: center;
        color: #222222;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .bsuper-product-price-row {
        display: flex;
        align-items: baseline;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .bsuper-product-price {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 13px;
        color: #222222;
    }

    .bsuper-product-old-price {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 11px;
        color: #DC0D15;
        text-decoration: line-through;
    }

    .bsuper-product-add-btn {
        width: 186px;
        max-width: 100%;
        height: 33px;
        border-radius: 6px;
        border: 1px solid rgba(254, 140, 8, 1);
        background-color: #FFFFFF;
        color: #222222;
        padding: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 12px;
        line-height: 100%;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .bsuper-product-add-btn:hover {
        background-color: rgba(254, 140, 8, 1);
        color: #FFFFFF;
    }

    /* Product Showcase Sections */
    .bsuper-products-section {
        width: 100%;
        background-color: #FFFFFF;
        padding: 28px 0 40px;
    }

    .bsuper-section-header {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto 24px;
        padding: 0 72px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
    }

    .bsuper-section-title-center {
        width: 100%;
        text-align: center;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 26px;
        line-height: 120%;
        color: #111111;
        margin: 0;
    }

    .bsuper-view-all-btn {
        position: absolute;
        right: 72px;
        top: 50%;
        transform: translateY(-50%);
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 12px;
        color: rgba(254, 140, 8, 1);
        border: 1px solid #EAEAEA;
        border-radius: 6px;
        padding: 6px 14px;
        background: #FFFFFF;
        white-space: nowrap;
    }

    .bsuper-savings-band {
        width: 100%;
        position: relative;
    }

    .bsuper-savings-band::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 220px;
        background-color: rgba(254, 140, 8, 1);
        z-index: 0;
    }

    .bsuper-top-sellers-band {
        width: 100%;
        background-color: #F5F5F5;
        padding: 28px 0;
    }

    .bsuper-products-grid-wrap {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding: 24px 72px 0;
        position: relative;
        z-index: 1;
    }

    .bsuper-top-sellers-band .bsuper-products-grid-wrap {
        padding-top: 0;
    }

    .bsuper-products-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 18px;
    }

    .bsuper-featured-header {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto 24px;
        padding: 0 72px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .bsuper-featured-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 24px;
        color: #111111;
        margin: 0 0 4px 0;
    }

    .bsuper-featured-subtitle {
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        color: #777777;
        margin: 0;
    }

    .bsuper-featured-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .bsuper-filter-pill {
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #333333;
        background: #FFFFFF;
        border: 1px solid #E0E0E0;
        border-radius: 6px;
        padding: 7px 12px;
    }

    .bsuper-filter-view-all {
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 600;
        color: #DC0D15;
        border: 1px solid #EAEAEA;
        border-radius: 6px;
        padding: 7px 14px;
        background: #FFFFFF;
    }

    @media (max-width: 1280px) {
        .bsuper-section-header,
        .bsuper-products-grid-wrap,
        .bsuper-featured-header {
            padding-left: 32px;
            padding-right: 32px;
        }

        .bsuper-view-all-btn {
            right: 32px;
        }

        .bsuper-products-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .bsuper-section-header,
        .bsuper-products-grid-wrap,
        .bsuper-featured-header {
            padding-left: 16px;
            padding-right: 16px;
        }

        .bsuper-section-title-center {
            font-size: 20px;
            text-align: left;
        }

        .bsuper-view-all-btn {
            right: 16px;
        }

        .bsuper-products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
    }
</style>
@endpush

@section('content')
    <section class="bsuper-hero-section" aria-label="Featured Deals">
        <div class="bsuper-hero-container">
           
                <img
                    src="{{ asset('image/Home/hero.webp') }}"
                    alt="B Super Food City Featured Deals"
                    class="bsuper-hero-img"
                >
        
        </div>
    </section>

    <section class="bsuper-trust-section" aria-label="Why Shop With B Super">
        <div class="bsuper-trust-container">
            @php
                $features = [
                    [
                        'icon' => 'image/Home/Fast & Reliable.png',
                        'title' => 'Fast & Reliable',
                        'subtitle' => 'Get your groceries delivered right to your doorstep within 24 hours.',
                    ],
                    [
                        'icon' => 'image/Home/Track Your Order.png',
                        'title' => 'Track Your Order',
                        'subtitle' => 'Stay updated with real-time delivery tracking from store to door.',
                    ],
                    [
                        'icon' => 'image/Home/Unbeatable Prices.png',
                        'title' => 'Unbeatable Prices',
                        'subtitle' => 'Enjoy B Super Great Deals and lowest prices in town throughout the month.',
                    ],
                    [
                        'icon' => 'image/Home/Freshness Guaranteed.png',
                        'title' => 'Freshness Guaranteed',
                        'subtitle' => 'Premium quality, farm-fresh produce, and daily essentials every time.',
                    ],
                    [
                        'icon' => 'image/Home/Endless Choices.png',
                        'title' => 'Endless Choices',
                        'subtitle' => 'Over 1,000+ local and imported products to meet all your daily needs.',
                    ],
                ];
            @endphp

            @foreach ($features as $feature)
                <div class="bsuper-feature-box">
                    <img
                        src="{{ asset($feature['icon']) }}"
                        alt="{{ $feature['title'] }}"
                        class="bsuper-feature-icon"
                    >
                    <h2 class="bsuper-feature-title">{{ $feature['title'] }}</h2>
                    <p class="bsuper-feature-subtitle">{{ $feature['subtitle'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bsuper-category-section" aria-label="Shop by Category">
        <div class="bsuper-category-container">
            <h2 class="bsuper-category-heading">Shop by Category</h2>

            @php
                $categoryRows = [
                    [
                        [
                            'name' => 'Fruits and Vegetables',
                            'slug' => 'fruits-vegetables',
                            'image' => 'image/Category/q1raflaomo2obikro7p1.webp',
                            'style' => 'width: 204px; height: 202px; border-radius: 208.5px;',
                        ],
                        [
                            'name' => 'Dairy',
                            'slug' => 'dairy-eggs',
                            'image' => 'image/Category/rvzzb2epzg4hohe5gqj4.webp',
                            'style' => 'width: 204px; height: 202px; border-radius: 120px;',
                        ],
                        [
                            'name' => 'Bakery',
                            'slug' => 'bakery',
                            'image' => 'image/Category/nnclvfi18ia4dulsokjg.webp',
                            'style' => 'width: 180px; height: 191px;',
                        ],
                        [
                            'name' => 'Beverages',
                            'slug' => 'beverages',
                            'image' => 'image/Category/vlz7ihl2emzwnvnmarly.webp',
                            'style' => 'width: 214px; height: 177px;',
                        ],
                        [
                            'name' => 'Snacks',
                            'slug' => 'snacks',
                            'image' => 'image/Category/p9jhs81dpfgfls3ky3wh.webp',
                            'style' => 'width: 208px; height: 202px; border-radius: 104px;',
                        ],
                    ],
                    [
                        [
                            'name' => 'Meat and Seafood',
                            'slug' => 'meat-seafood',
                            'image' => 'image/Category/iaokmvqvyb9lvqvq4xct.webp',
                            'style' => 'width: 205px; height: 153px; border-radius: 88.5px;',
                        ],
                        [
                            'name' => 'Personal Care',
                            'slug' => 'personal-care',
                            'image' => 'image/Category/azduqum3mbw8kbtvczqw.webp',
                            'style' => 'width: 212px; height: 185px;',
                        ],
                        [
                            'name' => 'House hold',
                            'slug' => 'household',
                            'image' => 'image/Category/mdunkikfuthvoiogiufm.webp',
                            'style' => 'width: 212px; height: 152px; border-radius: 66px;',
                        ],
                        [
                            'name' => 'Grocery Essentials',
                            'slug' => 'grocery-essentials',
                            'image' => 'image/Category/og31x9l2tiov0y4z3rsi.webp',
                            'style' => 'width: 202px; height: 142px; border-radius: 52px;',
                        ],
                    ],
                ];
            @endphp

            <div class="bsuper-category-rows">
                @foreach ($categoryRows as $row)
                    <div class="bsuper-category-row">
                        @foreach ($row as $category)
                            <a href="{{ url('/products?category=' . $category['slug']) }}" class="bsuper-category-card">
                                <div class="bsuper-category-circle">
                                    <img
                                        src="{{ asset($category['image']) }}"
                                        alt="{{ $category['name'] }}"
                                        class="bsuper-category-img"
                                        style="{{ $category['style'] }}"
                                    >
                                </div>
                                <p class="bsuper-category-label">{{ $category['name'] }}</p>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @php
        $greatSavingsProducts = [
            [
                'id' => 1,
                'title' => 'MAGGI Coconut Milk Powder BIB, 300g',
                'image' => 'image/Product/MAGGI Coconut Milk Powder BIB, 300g.webp',
                'price' => 880.00,
                'original_price' => 1100.00,
                'discount_percent' => 20,
                'top_seller' => false,
            ],
            [
                'id' => 2,
                'title' => 'WATAWALA Tea Pouch, 400g',
                'image' => 'image/Product/WATAWALA Tea Pouch, 400g.webp',
                'price' => 910.00,
                'original_price' => 1210.00,
                'discount_percent' => 25,
                'top_seller' => false,
            ],
            [
                'id' => 3,
                'title' => 'Anchor Newdale Yoghurt Strawberry, 80G',
                'image' => 'image/Product/Anchor Newdale Yoghurt Strawberry, 80G.webp',
                'price' => 80.00,
                'original_price' => 90.00,
                'discount_percent' => 11,
                'top_seller' => false,
            ],
            [
                'id' => 4,
                'title' => 'KHOMBA Soap Original 5 in 1',
                'image' => 'image/Product/KHOMBASoapOriginal5In1-3010649 1.webp',
                'price' => 540.00,
                'original_price' => 675.00,
                'discount_percent' => 20,
                'top_seller' => false,
            ],
            [
                'id' => 5,
                'title' => 'Surf Excel with Comfort Powder, 1kg',
                'image' => 'image/Product/Surf Excel with Comfort Powder, 1kg.webp',
                'price' => 430.00,
                'original_price' => 590.00,
                'discount_percent' => 27,
                'top_seller' => false,
            ],
            [
                'id' => 6,
                'title' => 'COCA COLA, 1.5l',
                'image' => 'image/Product/COCA COLA, 1.5l.webp',
                'price' => 335.00,
                'original_price' => 420.00,
                'discount_percent' => 20,
                'top_seller' => false,
            ],
        ];

        $topSellerProducts = [
            [
                'id' => 7,
                'title' => 'SPAR SAVEMOR Red Dhal, 1kg',
                'image' => 'image/Product/ReadDhal 1.webp',
                'price' => 332.00,
                'original_price' => null,
                'discount_percent' => null,
                'top_seller' => true,
            ],
            [
                'id' => 8,
                'title' => 'AMBEWELA Set Yoghurt, 80g',
                'image' => 'image/Product/AMBEWELA Set Yoghurt, 80g.webp',
                'price' => 80.00,
                'original_price' => null,
                'discount_percent' => null,
                'top_seller' => true,
            ],
            [
                'id' => 9,
                'title' => 'CHICKEN Breast Bone-In',
                'image' => 'image/Product/ChickenBreast_Bonein 1.webp',
                'price' => 1590.00,
                'original_price' => 1790.00,
                'discount_percent' => 11,
                'top_seller' => true,
            ],
            [
                'id' => 10,
                'title' => 'SUNQUICK Orange,700ml',
                'image' => 'image/Product/SUNQUICK Orange,700ml.webp',
                'price' => 1420.00,
                'original_price' => null,
                'discount_percent' => null,
                'top_seller' => true,
            ],
            [
                'id' => 11,
                'title' => 'BIG Onions',
                'image' => 'image/Product/BIG Onions.webp',
                'price' => 420.00,
                'original_price' => null,
                'discount_percent' => null,
                'top_seller' => true,
            ],
            [
                'id' => 12,
                'title' => 'CHELLO Strawberry Drinking Yoghurt, 180ml',
                'image' => 'image/Product/CHELLO Strawberry Drinking Yoghurt, 180ml.webp',
                'price' => 420.00,
                'original_price' => null,
                'discount_percent' => null,
                'top_seller' => true,
            ],
        ];

        $featuredProducts = array_merge($greatSavingsProducts, $topSellerProducts);
    @endphp

    {{-- B Super Great Savings --}}
    <section class="bsuper-products-section" aria-label="B Super Great Savings">
        <div class="bsuper-section-header">
            <h2 class="bsuper-section-title-center">B Super Great Savings</h2>
            <a href="{{ url('/products?filter=deals') }}" class="bsuper-view-all-btn">view all</a>
        </div>

        <div class="bsuper-savings-band">
            <div class="bsuper-products-grid-wrap">
                <div class="bsuper-products-grid">
                    @foreach ($greatSavingsProducts as $item)
                        <x-product-card
                            :product-id="$item['id']"
                            :title="$item['title']"
                            :image="$item['image']"
                            :price="$item['price']"
                            :original-price="$item['original_price']"
                            :discount-percent="$item['discount_percent']"
                            :is-top-seller="$item['top_seller']"
                            :url="url('/products/' . $item['id'])"
                        />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Top Sellers --}}
    <section class="bsuper-products-section" aria-label="Top Sellers">
        <div class="bsuper-section-header">
            <h2 class="bsuper-section-title-center">Top Sellers</h2>
            <a href="{{ url('/products?sort=top_sellers') }}" class="bsuper-view-all-btn" style="color: #222222;">view all</a>
        </div>

        <div class="bsuper-top-sellers-band">
            <div class="bsuper-products-grid-wrap">
                <div class="bsuper-products-grid">
                    @foreach ($topSellerProducts as $item)
                        <x-product-card
                            :product-id="$item['id']"
                            :title="$item['title']"
                            :image="$item['image']"
                            :price="$item['price']"
                            :original-price="$item['original_price']"
                            :discount-percent="$item['discount_percent']"
                            :is-top-seller="$item['top_seller']"
                            :url="url('/products/' . $item['id'])"
                        />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Featured & All Groceries --}}
    <section class="bsuper-products-section" aria-label="Featured & All Groceries">
        <div class="bsuper-featured-header">
            <div>
                <h2 class="bsuper-featured-title">Featured &amp; All Groceries</h2>
                <p class="bsuper-featured-subtitle">Showing {{ count($featuredProducts) }} products in 9 categories</p>
            </div>

            <div class="bsuper-featured-filters">
                <a href="{{ url('/products') }}" class="bsuper-filter-pill">All Categories (9)</a>
                <a href="{{ url('/products') }}" class="bsuper-filter-pill">Price: Any Price</a>
                <a href="{{ url('/products') }}" class="bsuper-filter-pill">Sort: Featured</a>
                <a href="{{ url('/') }}" class="bsuper-filter-pill">Reset</a>
                <a href="{{ url('/products') }}" class="bsuper-filter-view-all">view all</a>
            </div>
        </div>

        <div class="bsuper-products-grid-wrap" style="padding-top: 0;">
            <div class="bsuper-products-grid">
                @foreach ($featuredProducts as $item)
                    <x-product-card
                        :product-id="$item['id']"
                        :title="$item['title']"
                        :image="$item['image']"
                        :price="$item['price']"
                        :original-price="$item['original_price']"
                        :discount-percent="$item['discount_percent']"
                        :is-top-seller="false"
                        :url="url('/products/' . $item['id'])"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endsection

