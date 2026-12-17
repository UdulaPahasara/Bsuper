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
@endsection

