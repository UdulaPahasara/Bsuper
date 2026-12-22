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
    $catalogProducts = collect($dbProducts ?? [])->values()->map(function ($product, $index) {
        $price = (float) $product->price;
        $discount = $product->discount_price !== null ? (float) $product->discount_price : null;
        $hasDiscount = $discount !== null && $discount < $price;
        $discountPct = $hasDiscount && $price > 0 ? (int) round((($price - $discount) / $price) * 100) : null;

        return [
            'id' => $product->id,
            'title' => $product->name,
            'category' => $product->category?->slug ?? 'all',
            'image' => $product->image_url,
            'price' => $hasDiscount ? $discount : $price,
            'original_price' => $hasDiscount ? $price : null,
            'discount_percent' => $discountPct,
            'top_seller' => $index % 2 === 1,
            'in_stock' => (int) $product->stock_qty > 0,
        ];
    })->all();

    $nonEmptyCategories = collect($dbCategories ?? [])
        ->filter(fn ($cat) => (int) ($cat->products_count ?? 0) > 0)
        ->sortByDesc(fn ($cat) => (int) ($cat->products_count ?? 0))
        ->values();

    $categories = collect([
        ['slug' => 'all', 'name' => 'All', 'count' => count($catalogProducts)],
    ])->merge(
        $nonEmptyCategories->map(fn ($cat) => [
            'slug' => $cat->slug,
            'name' => $cat->name,
            'count' => (int) ($cat->products_count ?? 0),
        ])
    )->all();

    $maxCatalogPrice = max(5000, (int) ceil((collect($catalogProducts)->max('price') ?? 5000) / 500) * 500);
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
            @foreach ($categories as $idx => $cat)
                @php
                    $isTopPill = $idx < 10 || $initialCategory === $cat['slug'];
                @endphp
                <button
                    type="button"
                    class="bsuper-cat-pill {{ $initialCategory === $cat['slug'] ? 'is-active' : '' }} {{ $isTopPill ? '' : 'is-extra-cat' }}"
                    data-category="{{ $cat['slug'] }}"
                    @if (! $isTopPill) style="display: none;" @endif
                >
                    {{ $cat['name'] }} ({{ $cat['count'] }})
                </button>
            @endforeach

            @if (count($categories) > 10)
                <button type="button" id="toggleMoreCatsBtn" class="bsuper-cat-pill" style="border-style: dashed; color: #358C19; border-color: #358C19;">
                    + {{ count($categories) - 10 }} More
                </button>
            @endif
        </div>

        <div class="bsuper-filter-box">
            <div class="bsuper-filter-left">
                <div class="bsuper-price-label">
                    Price Range: <strong id="priceRangeValue">Max Rs. {{ number_format($maxCatalogPrice, 2) }}</strong>
                </div>

                <div class="bsuper-range-wrap">
                    <input
                        type="range"
                        id="priceRangeSlider"
                        class="bsuper-range-input"
                        min="0"
                        max="{{ $maxCatalogPrice }}"
                        step="50"
                        value="{{ $maxCatalogPrice }}"
                        aria-label="Maximum price filter"
                    >
                    <div class="bsuper-range-bounds">
                        <span>Rs. 0</span>
                        <span>Rs. {{ number_format($maxCatalogPrice) }}</span>
                    </div>
                </div>

                <div class="bsuper-checkbox-row">
                    <label class="bsuper-check-label">
                        <input type="checkbox" id="filterInStock" class="bsuper-check-input">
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
                <select id="categorySelect" class="bsuper-sort-select" aria-label="Filter by category">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat['slug'] }}" {{ $initialCategory === $cat['slug'] ? 'selected' : '' }}>
                            {{ $cat['name'] }} ({{ $cat['count'] }})
                        </option>
                    @endforeach
                </select>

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
        const pills = Array.from(document.querySelectorAll('#categoryPills .bsuper-cat-pill[data-category]'));
        const toggleMoreCatsBtn = document.getElementById('toggleMoreCatsBtn');
        const categorySelect = document.getElementById('categorySelect');
        const priceSlider = document.getElementById('priceRangeSlider');
        const priceValue = document.getElementById('priceRangeValue');
        const inStockCheckbox = document.getElementById('filterInStock');
        const onSaleCheckbox = document.getElementById('filterOnSale');
        const topSellersCheckbox = document.getElementById('filterTopSellers');
        const sortSelect = document.getElementById('sortSelect');
        const resetBtn = document.getElementById('resetFiltersBtn');
        const chipsContainer = document.getElementById('activeChips');
        const countText = document.getElementById('catalogCountText');
        const paginationEl = document.getElementById('catalogPagination');

        const PER_PAGE = 24;
        const DEFAULT_MAX_PRICE = {{ $maxCatalogPrice }};
        let currentPage = 1;
        let activeCategory = @json($initialCategory);
        let searchQuery = @json(strtolower($initialSearch));
        const totalCategories = Math.max(1, pills.length - 1);

        function setCategory(slug) {
            activeCategory = slug || 'all';
            pills.forEach((p) => {
                const isMatch = p.dataset.category === activeCategory;
                p.classList.toggle('is-active', isMatch);
                if (isMatch && p.classList.contains('is-extra-cat')) {
                    p.style.display = '';
                }
            });
            if (categorySelect) {
                categorySelect.value = activeCategory;
            }
            applyFilters(true);
        }

        if (toggleMoreCatsBtn) {
            let expanded = false;
            toggleMoreCatsBtn.addEventListener('click', () => {
                expanded = !expanded;
                document.querySelectorAll('.bsuper-cat-pill.is-extra-cat').forEach((el) => {
                    el.style.display = (expanded || el.dataset.category === activeCategory) ? '' : 'none';
                });
                const extraCount = document.querySelectorAll('.bsuper-cat-pill.is-extra-cat').length;
                toggleMoreCatsBtn.textContent = expanded ? 'Show Less' : `+ ${extraCount} More`;
            });
        }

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

        function renderPagination(totalItems) {
            const totalPages = Math.max(1, Math.ceil(totalItems / PER_PAGE));
            if (currentPage > totalPages) currentPage = totalPages;

            if (totalItems === 0 || totalPages <= 1) {
                paginationEl.innerHTML = '';
                return;
            }

            const pages = [];
            const delta = 2;
            const left = Math.max(2, currentPage - delta);
            const right = Math.min(totalPages - 1, currentPage + delta);

            pages.push(1);
            if (left > 2) pages.push('...');
            for (let i = left; i <= right; i++) pages.push(i);
            if (right < totalPages - 1) pages.push('...');
            if (totalPages > 1) pages.push(totalPages);

            let html = `<button type="button" class="bsuper-page-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>&lsaquo; Previous</button>`;
            pages.forEach((p) => {
                if (p === '...') {
                    html += `<span class="bsuper-page-btn" style="cursor:default;">&hellip;</span>`;
                } else {
                    html += `<button type="button" class="bsuper-page-btn ${p === currentPage ? 'is-active' : ''}" data-page="${p}">${p}</button>`;
                }
            });
            html += `<button type="button" class="bsuper-page-btn" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>Next &rsaquo;</button>`;

            paginationEl.innerHTML = html;
        }

        function applyFilters(resetPage = true) {
            if (resetPage) currentPage = 1;

            const maxPrice = Number(priceSlider.value);
            priceValue.textContent = 'Max ' + formatCurrency(maxPrice);

            const searchWords = searchQuery.split(/\s+/).filter(Boolean);
            const visible = [];
            items.forEach((el) => {
                const matchesCat = activeCategory === 'all' || el.dataset.category === activeCategory;
                const matchesPrice = Number(el.dataset.price) <= maxPrice;
                const matchesStock = !inStockCheckbox.checked || el.dataset.inStock === '1';
                const matchesSale = !onSaleCheckbox.checked || el.dataset.onSale === '1';
                const matchesTop = !topSellersCheckbox.checked || el.dataset.topSeller === '1';
                const matchesSearch = searchWords.length === 0 || searchWords.every((w) => el.dataset.title.includes(w));

                if (matchesCat && matchesPrice && matchesStock && matchesSale && matchesTop && matchesSearch) {
                    visible.push(el);
                } else {
                    el.style.display = 'none';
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

            const totalPages = Math.max(1, Math.ceil(visible.length / PER_PAGE));
            if (currentPage > totalPages) currentPage = totalPages;
            const startIdx = (currentPage - 1) * PER_PAGE;
            const endIdx = startIdx + PER_PAGE;

            visible.forEach((el, idx) => {
                el.style.display = (idx >= startIdx && idx < endIdx) ? '' : 'none';
            });

            let emptyMsg = grid.querySelector('.bsuper-empty-state');
            if (visible.length === 0) {
                if (!emptyMsg) {
                    emptyMsg = document.createElement('div');
                    emptyMsg.className = 'bsuper-empty-state';
                    emptyMsg.textContent = 'No groceries match your current filters.';
                    grid.appendChild(emptyMsg);
                }
                countText.textContent = `Showing 0 products in ${totalCategories} categories`;
            } else {
                if (emptyMsg) emptyMsg.remove();
                const shownFrom = startIdx + 1;
                const shownTo = Math.min(endIdx, visible.length);
                countText.textContent = `Showing ${shownFrom}-${shownTo} of ${visible.length} products in ${totalCategories} categories`;
            }

            renderPagination(visible.length);
            renderChips();
        }

        paginationEl.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-page]');
            if (!btn || btn.disabled) return;
            const targetPage = Number(btn.dataset.page);
            if (!Number.isFinite(targetPage) || targetPage < 1) return;
            currentPage = targetPage;
            applyFilters(false);
            grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        pills.forEach((pill) => {
            pill.addEventListener('click', () => setCategory(pill.dataset.category));
        });

        if (categorySelect) {
            categorySelect.addEventListener('change', () => setCategory(categorySelect.value));
        }

        [priceSlider, inStockCheckbox, onSaleCheckbox, topSellersCheckbox, sortSelect].forEach((control) => {
            control.addEventListener('input', () => applyFilters(true));
            control.addEventListener('change', () => applyFilters(true));
        });

        chipsContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-chip]');
            if (!btn) return;
            const key = btn.dataset.chip;
            if (key === 'category') {
                setCategory('all');
                return;
            } else if (key === 'in_stock') {
                inStockCheckbox.checked = false;
            } else if (key === 'on_sale') {
                onSaleCheckbox.checked = false;
            } else if (key === 'top_sellers') {
                topSellersCheckbox.checked = false;
            } else if (key === 'price') {
                priceSlider.value = DEFAULT_MAX_PRICE;
            } else if (key === 'search') {
                searchQuery = '';
            }
            applyFilters(true);
        });

        resetBtn.addEventListener('click', () => {
            searchQuery = '';
            priceSlider.value = DEFAULT_MAX_PRICE;
            inStockCheckbox.checked = false;
            onSaleCheckbox.checked = false;
            topSellersCheckbox.checked = false;
            sortSelect.value = 'featured';
            setCategory('all');
        });

        applyFilters();
    })();
</script>
@endpush

