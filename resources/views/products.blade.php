@extends('layouts.app')

@section('title', 'All Groceries — B Super Food City')

@push('styles')
<style>
    .bsuper-catalog-page {
        width: 100%;
        background-color: #FFFFFF;
    }

    .bsuper-catalog-container {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding: 24px 96px 56px;
    }

    .bsuper-breadcrumb {
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #888888;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .bsuper-breadcrumb a:hover {
        color: #DC0D15;
    }

    .bsuper-catalog-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .bsuper-catalog-title {
        min-width: 207px;
        min-height: 39px;
        margin: 0;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 32px;
        line-height: 100%;
        letter-spacing: 0;
        color: rgba(0, 0, 0, 1);
    }

    .bsuper-catalog-count {
        margin: 0;
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #777777;
    }

    .bsuper-cat-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .bsuper-cat-pill {
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #333333;
        background-color: #FFFFFF;
        border: 1px solid #E2E2E2;
        border-radius: 6px;
        padding: 8px 14px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .bsuper-cat-pill:hover {
        border-color: #358C19;
        color: #358C19;
    }

    .bsuper-cat-pill.is-active {
        background-color: #358C19;
        border-color: #358C19;
        color: #FFFFFF;
        font-weight: 600;
    }

    /* Filter Box */
    .bsuper-filter-box {
        width: 100%;
        max-width: 1248px;
        min-height: 124px;
        background-color: #F5F5F5;
        border: 1px solid #EAEAEA;
        border-radius: 8px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .bsuper-filter-left {
        display: flex;
        flex-direction: column;
        gap: 12px;
        flex: 1;
        min-width: 260px;
    }

    .bsuper-price-label {
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #555555;
    }

    .bsuper-price-label strong {
        color: #111111;
        font-weight: 600;
    }

    .bsuper-range-wrap {
        width: 382px;
        max-width: 100%;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .bsuper-range-input {
        width: 100%;
        height: 14px;
        margin: 0;
        accent-color: #358C19;
        cursor: pointer;
    }

    .bsuper-range-bounds {
        display: flex;
        justify-content: space-between;
        font-family: 'Montserrat', sans-serif;
        font-size: 10px;
        color: #888888;
    }

    .bsuper-checkbox-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        padding-top: 2px;
    }

    .bsuper-check-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #333333;
        cursor: pointer;
        user-select: none;
    }

    .bsuper-check-input {
        width: 15px;
        height: 15px;
        border-radius: 3px;
        border: 1px solid #BDBDBD;
        accent-color: #358C19;
        cursor: pointer;
        margin: 0;
    }

    .bsuper-filter-right {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .bsuper-sort-select {
        height: 39px;
        min-width: 156px;
        padding: 0 12px;
        border-radius: 6px;
        border: 1px solid #DCDCDC;
        background-color: #FFFFFF;
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #222222;
        cursor: pointer;
        outline: none;
    }

    .bsuper-reset-btn {
        width: 111px;
        height: 39px;
        border-radius: 6px;
        border: 1px solid #DCDCDC;
        background-color: #FFFFFF;
        color: #333333;
        padding: 10px 0;
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .bsuper-reset-btn:hover {
        background-color: #FAFAFA;
        border-color: #BDBDBD;
    }

    /* Active Filter Chips */
    .bsuper-active-chips {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
    }

    .bsuper-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: 'Montserrat', sans-serif;
        font-size: 11px;
        font-weight: 500;
        color: #333333;
        background-color: #FFFFFF;
        border: 1px solid #E2E2E2;
        border-radius: 6px;
        padding: 6px 10px;
    }

    .bsuper-chip-remove {
        border: none;
        background: transparent;
        color: #666666;
        font-size: 13px;
        line-height: 1;
        padding: 0;
        cursor: pointer;
    }

    .bsuper-chip-remove:hover {
        color: #DC0D15;
    }

    /* Product Grid */
    .bsuper-catalog-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 36px;
    }

    .bsuper-empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 56px 20px;
        border: 1px dashed #DCDCDC;
        border-radius: 8px;
        color: #666666;
        font-size: 14px;
    }

    /* Pagination */
    .bsuper-pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .bsuper-page-btn {
        min-width: 32px;
        height: 32px;
        padding: 0 10px;
        border: none;
        border-radius: 6px;
        background-color: transparent;
        color: #444444;
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    .bsuper-page-btn:hover:not(:disabled) {
        background-color: #F2F2F2;
    }

    .bsuper-page-btn.is-active {
        background-color: #358C19;
        color: #FFFFFF;
        font-weight: 600;
    }

    .bsuper-page-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    @media (max-width: 1280px) {
        .bsuper-catalog-container {
            padding: 24px 32px 48px;
        }

        .bsuper-catalog-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .bsuper-catalog-container {
            padding: 20px 16px 40px;
        }

        .bsuper-catalog-title {
            font-size: 24px;
        }

        .bsuper-filter-box {
            padding: 16px;
        }

        .bsuper-catalog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
    }
</style>
@endpush

@section('content')
@php
    $categories = [
        ['slug' => 'all', 'name' => 'All', 'count' => 12],
        ['slug' => 'fruits-vegetables', 'name' => 'Fruits & Vegetables', 'count' => 1],
        ['slug' => 'dairy-eggs', 'name' => 'Dairy', 'count' => 3],
        ['slug' => 'bakery', 'name' => 'Bakery', 'count' => 0],
        ['slug' => 'beverages', 'name' => 'Beverages', 'count' => 3],
        ['slug' => 'snacks', 'name' => 'Snacks', 'count' => 0],
        ['slug' => 'meat-seafood', 'name' => 'Meat & Seafood', 'count' => 1],
        ['slug' => 'personal-care', 'name' => 'Personal Care', 'count' => 1],
        ['slug' => 'household', 'name' => 'Household', 'count' => 1],
        ['slug' => 'grocery-essentials', 'name' => 'Grocery Essentials', 'count' => 2],
    ];

    $catalogProducts = [
        [
            'id' => 10,
            'title' => 'SUNQUICK Orange,700ml',
            'category' => 'beverages',
            'image' => 'image/Product/SUNQUICK Orange,700ml.webp',
            'price' => 1420.00,
            'original_price' => null,
            'discount_percent' => null,
            'top_seller' => true,
            'in_stock' => true,
        ],
        [
            'id' => 6,
            'title' => 'COCA COLA, 1.5l',
            'category' => 'beverages',
            'image' => 'image/Product/COCA COLA, 1.5l.webp',
            'price' => 335.00,
            'original_price' => 420.00,
            'discount_percent' => 20,
            'top_seller' => false,
            'in_stock' => true,
        ],
        [
            'id' => 1,
            'title' => 'MAGGI Coconut Milk Powder BIB, 300g',
            'category' => 'grocery-essentials',
            'image' => 'image/Product/MAGGI Coconut Milk Powder BIB, 300g.webp',
            'price' => 880.00,
            'original_price' => 1100.00,
            'discount_percent' => 20,
            'top_seller' => false,
            'in_stock' => true,
        ],
        [
            'id' => 12,
            'title' => 'CHELLO Strawberry Drinking Yoghurt, 180ml',
            'category' => 'dairy-eggs',
            'image' => 'image/Product/CHELLO Strawberry Drinking Yoghurt, 180ml.webp',
            'price' => 420.00,
            'original_price' => null,
            'discount_percent' => null,
            'top_seller' => true,
            'in_stock' => true,
        ],
        [
            'id' => 2,
            'title' => 'WATAWALA Tea Pouch, 400g',
            'category' => 'beverages',
            'image' => 'image/Product/WATAWALA Tea Pouch, 400g.webp',
            'price' => 910.00,
            'original_price' => 1210.00,
            'discount_percent' => 25,
            'top_seller' => false,
            'in_stock' => true,
        ],
        [
            'id' => 11,
            'title' => 'BIG Onions',
            'category' => 'fruits-vegetables',
            'image' => 'image/Product/BIG Onions.webp',
            'price' => 420.00,
            'original_price' => null,
            'discount_percent' => null,
            'top_seller' => true,
            'in_stock' => true,
        ],
        [
            'id' => 3,
            'title' => 'Anchor Newdale Yoghurt Strawberry, 80G',
            'category' => 'dairy-eggs',
            'image' => 'image/Product/Anchor Newdale Yoghurt Strawberry, 80G.webp',
            'price' => 80.00,
            'original_price' => 90.00,
            'discount_percent' => 11,
            'top_seller' => false,
            'in_stock' => true,
        ],
        [
            'id' => 7,
            'title' => 'SPAR SAVEMOR Red Dhal, 1kg',
            'category' => 'grocery-essentials',
            'image' => 'image/Product/ReadDhal 1.webp',
            'price' => 332.00,
            'original_price' => null,
            'discount_percent' => null,
            'top_seller' => true,
            'in_stock' => true,
        ],
        [
            'id' => 5,
            'title' => 'Surf Excel with Comfort Powder, 1kg',
            'category' => 'household',
            'image' => 'image/Product/Surf Excel with Comfort Powder, 1kg.webp',
            'price' => 430.00,
            'original_price' => 590.00,
            'discount_percent' => 27,
            'top_seller' => false,
            'in_stock' => true,
        ],
        [
            'id' => 8,
            'title' => 'AMBEWELA Set Yoghurt, 80g',
            'category' => 'dairy-eggs',
            'image' => 'image/Product/AMBEWELA Set Yoghurt, 80g.webp',
            'price' => 80.00,
            'original_price' => null,
            'discount_percent' => null,
            'top_seller' => true,
            'in_stock' => true,
        ],
        [
            'id' => 4,
            'title' => 'KHOMBA Soap Original 5 in 1',
            'category' => 'personal-care',
            'image' => 'image/Product/KHOMBASoapOriginal5In1-3010649 1.webp',
            'price' => 540.00,
            'original_price' => 675.00,
            'discount_percent' => 20,
            'top_seller' => false,
            'in_stock' => true,
        ],
        [
            'id' => 9,
            'title' => 'CHICKEN Breast Bone-In',
            'category' => 'meat-seafood',
            'image' => 'image/Product/ChickenBreast_Bonein 1.webp',
            'price' => 1590.00,
            'original_price' => 1790.00,
            'discount_percent' => 11,
            'top_seller' => true,
            'in_stock' => true,
        ],
    ];

    $initialCategory = request('category', 'all');
    $initialSearch = trim((string) request('search', ''));
    $initialDeals = request('filter') === 'deals';
    $initialTopSellers = request('sort') === 'top_sellers';
@endphp

<div class="bsuper-catalog-page">
    <div class="bsuper-catalog-container">
        <nav class="bsuper-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>&gt;</span>
            <span>All Products</span>
        </nav>

        <div class="bsuper-catalog-header">
            <h1 class="bsuper-catalog-title">All Groceries</h1>
            <p class="bsuper-catalog-count" id="catalogCountText">
                Showing {{ count($catalogProducts) }} products in 9 categories
            </p>
        </div>

        <div class="bsuper-cat-pills" id="categoryPills">
            @foreach ($categories as $cat)
                <button
                    type="button"
                    class="bsuper-cat-pill {{ $initialCategory === $cat['slug'] ? 'is-active' : '' }}"
                    data-category="{{ $cat['slug'] }}"
                >
                    {{ $cat['name'] }} ({{ $cat['count'] }})
                </button>
            @endforeach
        </div>

        <div class="bsuper-filter-box">
            <div class="bsuper-filter-left">
                <div class="bsuper-price-label">
                    Price Range: <strong id="priceRangeValue">Max Rs. 5,000.00</strong>
                </div>

                <div class="bsuper-range-wrap">
                    <input
                        type="range"
                        id="priceRangeSlider"
                        class="bsuper-range-input"
                        min="0"
                        max="5000"
                        step="50"
                        value="5000"
                        aria-label="Maximum price filter"
                    >
                    <div class="bsuper-range-bounds">
                        <span>Rs. 0</span>
                        <span>Rs. 5,000</span>
                    </div>
                </div>

                <div class="bsuper-checkbox-row">
                    <label class="bsuper-check-label">
                        <input type="checkbox" id="filterInStock" class="bsuper-check-input" checked>
                        <span>In Stock Only</span>
                    </label>
                    <label class="bsuper-check-label">
                        <input type="checkbox" id="filterOnSale" class="bsuper-check-input" {{ $initialDeals ? 'checked' : '' }}>
                        <span>On Sale</span>
                    </label>
                    <label class="bsuper-check-label">
                        <input type="checkbox" id="filterTopSellers" class="bsuper-check-input" {{ $initialTopSellers ? 'checked' : '' }}>
                        <span>Top Sellers</span>
                    </label>
                </div>
            </div>

            <div class="bsuper-filter-right">
                <select id="sortSelect" class="bsuper-sort-select" aria-label="Sort products">
                    <option value="featured">Sort: Featured</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                    <option value="name_asc">Name: A to Z</option>
                </select>

                <button type="button" id="resetFiltersBtn" class="bsuper-reset-btn">
                    Reset Filters
                </button>
            </div>
        </div>

        <div class="bsuper-active-chips" id="activeChips"></div>

        <div class="bsuper-catalog-grid" id="catalogGrid">
            @foreach ($catalogProducts as $item)
                <div
                    class="bsuper-catalog-item"
                    data-title="{{ strtolower($item['title']) }}"
                    data-category="{{ $item['category'] }}"
                    data-price="{{ $item['price'] }}"
                    data-in-stock="{{ $item['in_stock'] ? '1' : '0' }}"
                    data-on-sale="{{ $item['discount_percent'] ? '1' : '0' }}"
                    data-top-seller="{{ $item['top_seller'] ? '1' : '0' }}"
                    data-order="{{ $loop->index }}"
                >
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
                </div>
            @endforeach
        </div>

        <div class="bsuper-pagination" id="catalogPagination" aria-label="Pagination">
            <button type="button" class="bsuper-page-btn" disabled>&lsaquo; Previous</button>
            <button type="button" class="bsuper-page-btn is-active">1</button>
            <button type="button" class="bsuper-page-btn">Next &rsaquo;</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const grid = document.getElementById('catalogGrid');
        const items = Array.from(grid.querySelectorAll('.bsuper-catalog-item'));
        const pills = Array.from(document.querySelectorAll('.bsuper-cat-pill'));
        const priceSlider = document.getElementById('priceRangeSlider');
        const priceValue = document.getElementById('priceRangeValue');
        const inStockCheckbox = document.getElementById('filterInStock');
        const onSaleCheckbox = document.getElementById('filterOnSale');
        const topSellersCheckbox = document.getElementById('filterTopSellers');
        const sortSelect = document.getElementById('sortSelect');
        const resetBtn = document.getElementById('resetFiltersBtn');
        const chipsContainer = document.getElementById('activeChips');
        const countText = document.getElementById('catalogCountText');

        let activeCategory = @json($initialCategory);
        let searchQuery = @json(strtolower($initialSearch));

        function formatCurrency(val) {
            return 'Rs. ' + Number(val).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function renderChips() {
            const chips = [];
            const activePill = pills.find((p) => p.dataset.category === activeCategory);
            const catLabel = activeCategory === 'all' ? 'All Categories' : (activePill ? activePill.textContent.replace(/\s*\(\d+\)$/, '').trim() : activeCategory);

            chips.push({ key: 'category', label: catLabel });

            if (inStockCheckbox.checked) {
                chips.push({ key: 'in_stock', label: 'In Stock' });
            }
            if (onSaleCheckbox.checked) {
                chips.push({ key: 'on_sale', label: 'On Sale' });
            }
            if (topSellersCheckbox.checked) {
                chips.push({ key: 'top_sellers', label: 'Top Sellers' });
            }
            chips.push({ key: 'price', label: 'Under Rs. ' + Number(priceSlider.value).toLocaleString('en-US') });

            if (searchQuery) {
                chips.push({ key: 'search', label: 'Search: "' + searchQuery + '"' });
            }

            chipsContainer.innerHTML = chips.map((chip) => (
                `<span class="bsuper-chip">${chip.label}<button type="button" class="bsuper-chip-remove" data-chip="${chip.key}" aria-label="Remove ${chip.label}">&times;</button></span>`
            )).join('');
        }

        function applyFilters() {
            const maxPrice = Number(priceSlider.value);
            priceValue.textContent = 'Max ' + formatCurrency(maxPrice);

            const visible = [];
            items.forEach((el) => {
                const matchesCat = activeCategory === 'all' || el.dataset.category === activeCategory;
                const matchesPrice = Number(el.dataset.price) <= maxPrice;
                const matchesStock = !inStockCheckbox.checked || el.dataset.inStock === '1';
                const matchesSale = !onSaleCheckbox.checked || el.dataset.onSale === '1';
                const matchesTop = !topSellersCheckbox.checked || el.dataset.topSeller === '1';
                const matchesSearch = !searchQuery || el.dataset.title.includes(searchQuery);

                const show = matchesCat && matchesPrice && matchesStock && matchesSale && matchesTop && matchesSearch;
                el.style.display = show ? '' : 'none';
                if (show) {
                    visible.push(el);
                }
            });

            const sortMode = sortSelect.value;
            visible.sort((a, b) => {
                if (sortMode === 'price_asc') return Number(a.dataset.price) - Number(b.dataset.price);
                if (sortMode === 'price_desc') return Number(b.dataset.price) - Number(a.dataset.price);
                if (sortMode === 'name_asc') return a.dataset.title.localeCompare(b.dataset.title);
                return Number(a.dataset.order) - Number(b.dataset.order);
            });
            visible.forEach((el) => grid.appendChild(el));

            let emptyMsg = grid.querySelector('.bsuper-empty-state');
            if (visible.length === 0) {
                if (!emptyMsg) {
                    emptyMsg = document.createElement('div');
                    emptyMsg.className = 'bsuper-empty-state';
                    emptyMsg.textContent = 'No groceries match your current filters.';
                    grid.appendChild(emptyMsg);
                }
            } else if (emptyMsg) {
                emptyMsg.remove();
            }

            countText.textContent = `Showing ${visible.length} products in 9 categories`;
            renderChips();
        }

        pills.forEach((pill) => {
            pill.addEventListener('click', () => {
                activeCategory = pill.dataset.category;
                pills.forEach((p) => p.classList.toggle('is-active', p === pill));
                applyFilters();
            });
        });

        [priceSlider, inStockCheckbox, onSaleCheckbox, topSellersCheckbox, sortSelect].forEach((control) => {
            control.addEventListener('input', applyFilters);
            control.addEventListener('change', applyFilters);
        });

        chipsContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-chip]');
            if (!btn) return;
            const key = btn.dataset.chip;
            if (key === 'category') {
                activeCategory = 'all';
                pills.forEach((p) => p.classList.toggle('is-active', p.dataset.category === 'all'));
            } else if (key === 'in_stock') {
                inStockCheckbox.checked = false;
            } else if (key === 'on_sale') {
                onSaleCheckbox.checked = false;
            } else if (key === 'top_sellers') {
                topSellersCheckbox.checked = false;
            } else if (key === 'price') {
                priceSlider.value = 5000;
            } else if (key === 'search') {
                searchQuery = '';
            }
            applyFilters();
        });

        resetBtn.addEventListener('click', () => {
            activeCategory = 'all';
            searchQuery = '';
            priceSlider.value = 5000;
            inStockCheckbox.checked = true;
            onSaleCheckbox.checked = false;
            topSellersCheckbox.checked = false;
            sortSelect.value = 'featured';
            pills.forEach((p) => p.classList.toggle('is-active', p.dataset.category === 'all'));
            applyFilters();
        });

        applyFilters();
    })();
</script>
@endpush

