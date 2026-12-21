@extends('layouts.app')

@section('title', 'My Orders — B Super Food City')

@push('styles')
<style>
    .bsuper-orders-page {
        width: 100%;
        background-color: #F8FAFC;
        min-height: calc(100vh - 71px);
    }

    .bsuper-orders-container {
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 32px 24px 56px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* Top Header & Summary Stats */
    .bsuper-orders-top {
        width: 100%;
        min-height: 71px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .bsuper-orders-title {
        margin: 0 0 6px 0;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 28px;
        line-height: 110%;
        color: #111827;
    }

    .bsuper-orders-subtitle {
        margin: 0;
        font-family: 'Montserrat', sans-serif;
        font-weight: 400;
        font-size: 13px;
        color: #6B7280;
    }

    .bsuper-orders-stats {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .bsuper-stat-card {
        background-color: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 10px;
        padding: 10px 16px;
        min-height: 45px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 1px;
    }

    .bsuper-stat-card--total {
        min-width: 96px;
    }

    .bsuper-stat-card--transit {
        min-width: 120px;
    }

    .bsuper-stat-card--delivered {
        min-width: 88px;
    }

    .bsuper-stat-value {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 18px;
        line-height: 115%;
        color: #111827;
    }

    .bsuper-stat-value.is-orange {
        color: #EA580C;
    }

    .bsuper-stat-value.is-green {
        color: rgba(21, 128, 61, 1);
    }

    .bsuper-stat-label {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 11px;
        color: #6B7280;
        white-space: nowrap;
    }

    /* Filter Bar */
    .bsuper-orders-filter-bar {
        width: 100%;
        min-height: 78px;
        background-color: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .bsuper-order-tabs {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .bsuper-order-tab {
        height: 34px;
        border-radius: 7px;
        padding: 7px 12px;
        border: 1px solid #E5E7EB;
        background-color: #F3F4F6;
        color: #374151;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.15s ease;
    }

    .bsuper-order-tab--all { min-width: 126px; }
    .bsuper-order-tab--transit { min-width: 113px; }
    .bsuper-order-tab--delivered { min-width: 123px; }
    .bsuper-order-tab--cancelled { min-width: 118px; }

    .bsuper-order-tab.is-active {
        background-color: rgba(21, 128, 61, 1);
        border-color: rgba(21, 128, 61, 1);
        color: #FFFFFF;
    }

    .bsuper-tab-count {
        font-size: 11px;
        font-weight: 600;
        padding: 1px 6px;
        border-radius: 999px;
        background-color: #FFFFFF;
        color: #374151;
    }

    .bsuper-order-tab.is-active .bsuper-tab-count {
        color: rgba(21, 128, 61, 1);
    }

    .bsuper-orders-search-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .bsuper-orders-search-box {
        height: 36px;
        min-width: 220px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        padding: 0 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        background-color: #FFFFFF;
    }

    .bsuper-orders-search-input {
        border: none;
        outline: none;
        background: transparent;
        font-size: 12px;
        color: #111827;
        width: 100%;
    }

    .bsuper-orders-period-select {
        height: 36px;
        padding: 0 12px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        background-color: #FFFFFF;
        font-size: 12px;
        font-weight: 500;
        color: #374151;
        cursor: pointer;
        outline: none;
    }

    /* Order Card Component Styles */
    .bsuper-orders-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .bsuper-order-card {
        width: 100%;
        background-color: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        padding: 20px 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .bsuper-order-header {
        width: 100%;
        min-height: 50px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .bsuper-order-id-block {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .bsuper-order-id-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .bsuper-order-id {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 15px;
        color: #111827;
    }

    .bsuper-order-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 10px;
        letter-spacing: 0.02em;
    }

    .bsuper-order-badge--transit {
        background-color: #FEF3C7;
        color: #B45309;
    }

    .bsuper-order-badge--delivered {
        background-color: #DCFCE7;
        color: rgba(21, 128, 61, 1);
    }

    .bsuper-order-badge--cancelled {
        background-color: #FEE2E2;
        color: #DC2626;
    }

    .bsuper-order-meta {
        margin: 0;
        font-size: 12px;
        color: #6B7280;
    }

    .bsuper-order-total-block {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
    }

    .bsuper-order-total {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 15px;
        color: #111827;
    }

    /* Delivery Progress Box */
    .bsuper-delivery-box {
        width: 100%;
        min-height: 89px;
        border-radius: 8px;
        border: 1px solid #FDE68A;
        background-color: #FFFBEB;
        padding: 12px 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .bsuper-delivery-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.04em;
        color: #9A3412;
    }

    .bsuper-delivery-steps {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }

    .bsuper-step {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .bsuper-step-dot {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .bsuper-step.is-done .bsuper-step-dot {
        background-color: rgba(21, 128, 61, 1);
        color: #FFFFFF;
    }

    .bsuper-step.is-current .bsuper-step-dot {
        background-color: #F59E0B;
        color: #FFFFFF;
    }

    .bsuper-step.is-pending .bsuper-step-dot {
        background-color: #E5E7EB;
        color: #9CA3AF;
    }

    .bsuper-step-text {
        display: flex;
        flex-direction: column;
    }

    .bsuper-step-label {
        font-size: 11px;
        font-weight: 600;
        color: #1F2937;
    }

    .bsuper-step.is-pending .bsuper-step-label {
        color: #9CA3AF;
    }

    .bsuper-step-sub {
        font-size: 10px;
        font-weight: 600;
        color: #B45309;
    }

    .bsuper-step-line {
        flex: 1;
        min-width: 24px;
        height: 2px;
        background-color: #E5E7EB;
    }

    .bsuper-step-line.is-done {
        background-color: rgba(21, 128, 61, 1);
    }

    /* Product Tiles Row */
    .bsuper-order-items {
        width: 100%;
        min-height: 52px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .bsuper-order-item-tile {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 8px 4px 4px;
        border: 1px solid #F3F4F6;
        border-radius: 8px;
        background-color: #FAFAFA;
        max-width: 185px;
    }

    .bsuper-order-thumb-wrap {
        width: 44px;
        height: 44px;
        border-radius: 6px;
        background-color: #FFFFFF;
        border: 1px solid #E5E7EB;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        flex-shrink: 0;
    }

    .bsuper-order-thumb {
        max-width: 36px;
        max-height: 36px;
        object-fit: contain;
    }

    .bsuper-order-qty-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background-color: #111827;
        color: #FFFFFF;
        font-size: 9px;
        font-weight: 700;
        padding: 1px 5px;
        border-radius: 999px;
    }

    .bsuper-order-item-name {
        font-size: 11px;
        font-weight: 500;
        color: #374151;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .bsuper-order-more-tile {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 8px;
        background-color: #F3F4F6;
        color: #6B7280;
        font-size: 11px;
        font-weight: 500;
    }

    .bsuper-order-more-dots {
        font-weight: 700;
        letter-spacing: 1px;
    }

    /* Footer */
    .bsuper-order-footer {
        width: 100%;
        min-height: 42px;
        border-top: 1px solid #F3F4F6;
        padding-top: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .bsuper-order-estimate {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        font-size: 12px;
    }

    .bsuper-estimate-text.is-transit {
        font-weight: 600;
        color: #B45309;
    }

    .bsuper-estimate-text.is-delivered,
    .bsuper-estimate-check {
        font-weight: 600;
        color: rgba(21, 128, 61, 1);
    }

    .bsuper-rider-text {
        color: #4B5563;
        font-weight: 500;
    }

    .bsuper-order-actions {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .bsuper-btn-invoice {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border: 1px solid #D1D5DB;
        border-radius: 7px;
        background-color: #FFFFFF;
        font-size: 12px;
        font-weight: 600;
        color: #374151;
        transition: background-color 0.15s ease;
    }

    .bsuper-btn-invoice:hover {
        background-color: #F9FAFB;
    }

    .bsuper-btn-details {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        font-weight: 600;
        color: rgba(21, 128, 61, 1);
    }

    /* Pagination */
    .bsuper-orders-pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 8px;
    }

    .bsuper-orders-showing {
        font-size: 12px;
        color: #6B7280;
    }

    .bsuper-orders-page-btns {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .bsuper-orders-page-btn {
        min-width: 30px;
        height: 30px;
        padding: 0 10px;
        border-radius: 6px;
        border: 1px solid #E5E7EB;
        background-color: #FFFFFF;
        font-size: 12px;
        font-weight: 500;
        color: #374151;
        cursor: pointer;
    }

    .bsuper-orders-page-btn.is-active {
        background-color: rgba(21, 128, 61, 1);
        border-color: rgba(21, 128, 61, 1);
        color: #FFFFFF;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .bsuper-orders-container {
            padding: 20px 16px 40px;
        }

        .bsuper-order-card {
            padding: 16px;
        }

        .bsuper-order-total-block {
            align-items: flex-start;
        }

        .bsuper-step-line {
            display: none;
        }
    }
</style>
@endpush

@section('content')
@php
    $ordersList = [
        [
            'order_number' => '#BSP-2026-94820',
            'status' => 'out_for_delivery',
            'status_label' => 'Out for delivery',
            'placed_at' => 'Today, 14 Dec 2026, 04:30 PM',
            'total' => 4850.00,
            'payment_text' => 'Payment: Cash on Delivery',
            'show_progress' => true,
            'current_step' => 3,
            'footer_note' => 'Estimated Arrival: Today before 7:00 PM',
            'rider_info' => 'Rider: Kamal (+94 77 123 4567)',
            'more_items_count' => 2,
            'items' => [
                ['name' => 'Keeri Samba Rice 5kg', 'qty' => 1, 'image' => 'image/Product/ReadDhal 1.webp'],
                ['name' => 'Ambewela Set Yoghurt', 'qty' => 6, 'image' => 'image/Product/AMBEWELA Set Yoghurt, 80g.webp'],
                ['name' => 'Maggi Coconut Milk Powder', 'qty' => 2, 'image' => 'image/Product/MAGGI Coconut Milk Powder BIB, 300g.webp'],
                ['name' => 'Fresh Carrots', 'qty' => 1, 'image' => 'image/Product/BIG Onions.webp'],
                ['name' => 'Sunlight Soap', 'qty' => 2, 'image' => 'image/Product/KHOMBASoapOriginal5In1-3010649 1.webp'],
            ],
        ],
        [
            'order_number' => '#BSP-2026-91042',
            'status' => 'delivered',
            'status_label' => 'Delivered',
            'placed_at' => '05 Dec 2026, 11:15 AM',
            'total' => 2340.00,
            'payment_text' => 'Payment: Card Paid',
            'show_progress' => false,
            'current_step' => 4,
            'footer_note' => 'Delivered on 05 Dec 2026, 02:45 PM',
            'rider_info' => null,
            'more_items_count' => 1,
            'items' => [
                ['name' => 'WATAWALA Tea Pouch, 400g', 'qty' => 2, 'image' => 'image/Product/WATAWALA Tea Pouch, 400g.webp'],
                ['name' => 'Surf Excel 1kg', 'qty' => 1, 'image' => 'image/Product/Surf Excel with Comfort Powder, 1kg.webp'],
                ['name' => 'Sunquick Orange 700ml', 'qty' => 1, 'image' => 'image/Product/SUNQUICK Orange,700ml.webp'],
            ],
        ],
        [
            'order_number' => '#BSP-2026-87421',
            'status' => 'delivered',
            'status_label' => 'Delivered',
            'placed_at' => '24 Nov 2026',
            'total' => 6120.00,
            'payment_text' => 'Payment: Paid via DirectPay',
            'show_progress' => false,
            'current_step' => 4,
            'footer_note' => 'Delivered on 24 Nov 2026',
            'rider_info' => null,
            'more_items_count' => 0,
            'items' => [
                ['name' => 'Anchor Yoghurt', 'qty' => 4, 'image' => 'image/Product/Anchor Newdale Yoghurt Strawberry, 80G.webp'],
                ['name' => 'Chicken Breast 1kg', 'qty' => 2, 'image' => 'image/Product/ChickenBreast_Bonein 1.webp'],
                ['name' => 'Big Onions 1kg', 'qty' => 1, 'image' => 'image/Product/BIG Onions.webp'],
                ['name' => 'Coca-Cola 1.5L', 'qty' => 2, 'image' => 'image/Product/COCA COLA, 1.5l.webp'],
            ],
        ],
    ];
@endphp

<div class="bsuper-orders-page">
    <div class="bsuper-orders-container">
        {{-- Header & Summary Cards --}}
        <div class="bsuper-orders-top">
            <div>
                <h1 class="bsuper-orders-title">My Orders</h1>
                <p class="bsuper-orders-subtitle">Manage, track and reorder your grocery purchases</p>
            </div>

            <div class="bsuper-orders-stats">
                <div class="bsuper-stat-card bsuper-stat-card--total">
                    <span class="bsuper-stat-value">12</span>
                    <span class="bsuper-stat-label">Total Orders</span>
                </div>
                <div class="bsuper-stat-card bsuper-stat-card--transit">
                    <span class="bsuper-stat-value is-orange">1</span>
                    <span class="bsuper-stat-label">Out for Delivery</span>
                </div>
                <div class="bsuper-stat-card bsuper-stat-card--delivered">
                    <span class="bsuper-stat-value is-green">11</span>
                    <span class="bsuper-stat-label">Delivered</span>
                </div>
            </div>
        </div>

        {{-- Filter & Search Bar --}}
        <div class="bsuper-orders-filter-bar">
            <div class="bsuper-order-tabs" id="orderFilterTabs">
                <button type="button" class="bsuper-order-tab bsuper-order-tab--all is-active" data-filter="all">
                    <span>All Orders</span>
                    <span class="bsuper-tab-count">12</span>
                </button>
                <button type="button" class="bsuper-order-tab bsuper-order-tab--transit" data-filter="out_for_delivery">
                    <span>In Transit</span>
                    <span class="bsuper-tab-count">1</span>
                </button>
                <button type="button" class="bsuper-order-tab bsuper-order-tab--delivered" data-filter="delivered">
                    <span>Delivered</span>
                    <span class="bsuper-tab-count">10</span>
                </button>
                <button type="button" class="bsuper-order-tab bsuper-order-tab--cancelled" data-filter="cancelled">
                    <span>Cancelled</span>
                    <span class="bsuper-tab-count">1</span>
                </button>
            </div>

            <div class="bsuper-orders-search-group">
                <div class="bsuper-orders-search-box">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="text"
                        id="orderSearchInput"
                        class="bsuper-orders-search-input"
                        placeholder="Search Order ID, item..."
                        aria-label="Search orders"
                    >
                </div>

                <select class="bsuper-orders-period-select" aria-label="Order date range">
                    <option value="3m">Last 3 Months</option>
                    <option value="6m">Last 6 Months</option>
                    <option value="all">All Time</option>
                </select>
            </div>
        </div>

        {{-- Orders List --}}
        <div class="bsuper-orders-list" id="ordersList">
            @foreach ($ordersList as $order)
                <x-order
                    :order-number="$order['order_number']"
                    :status="$order['status']"
                    :status-label="$order['status_label']"
                    :placed-at="$order['placed_at']"
                    :total="$order['total']"
                    :payment-text="$order['payment_text']"
                    :show-progress="$order['show_progress']"
                    :current-step="$order['current_step']"
                    :items="$order['items']"
                    :more-items-count="$order['more_items_count']"
                    :footer-note="$order['footer_note']"
                    :rider-info="$order['rider_info']"
                />
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="bsuper-orders-pagination">
            <span class="bsuper-orders-showing" id="ordersShowingText">Showing 1-3 of 12 orders</span>
            <div class="bsuper-orders-page-btns">
                <button type="button" class="bsuper-orders-page-btn" disabled>&lsaquo; Previous</button>
                <button type="button" class="bsuper-orders-page-btn is-active">1</button>
                <button type="button" class="bsuper-orders-page-btn">2</button>
                <button type="button" class="bsuper-orders-page-btn">3</button>
                <button type="button" class="bsuper-orders-page-btn">Next &rsaquo;</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const tabs = Array.from(document.querySelectorAll('#orderFilterTabs .bsuper-order-tab'));
        const ordersList = document.getElementById('ordersList');
        const searchInput = document.getElementById('orderSearchInput');
        const showingText = document.getElementById('ordersShowingText');

        let activeFilter = 'all';

        function filterOrders() {
            const cards = Array.from(ordersList.querySelectorAll('.bsuper-order-card'));
            const query = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            cards.forEach((card) => {
                const status = card.dataset.status;
                const matchesTab = activeFilter === 'all'
                    || (activeFilter === 'out_for_delivery' ? ['pending', 'confirmed', 'packed', 'out_for_delivery'].includes(status) : status === activeFilter);
                const matchesSearch = !query || card.dataset.search.includes(query);
                const show = matchesTab && matchesSearch;
                card.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            showingText.textContent = visibleCount === 0
                ? 'No matching orders found'
                : `Showing 1-${visibleCount} of ${visibleCount} orders`;
        }

        function mapStep(status) {
            return { pending: 1, confirmed: 1, packed: 2, out_for_delivery: 3, delivered: 4 }[status] || 1;
        }

        function renderLiveOrders(orders) {
            const totalEl = document.querySelector('.bsuper-stat-card--total .bsuper-stat-value');
            const transitEl = document.querySelector('.bsuper-stat-card--transit .bsuper-stat-value');
            const deliveredEl = document.querySelector('.bsuper-stat-card--delivered .bsuper-stat-value');

            const inTransitCount = orders.filter((o) => ['pending', 'confirmed', 'packed', 'out_for_delivery'].includes(o.status)).length;
            const deliveredCount = orders.filter((o) => o.status === 'delivered').length;
            const cancelledCount = orders.filter((o) => o.status === 'cancelled').length;

            if (totalEl) totalEl.textContent = orders.length;
            if (transitEl) transitEl.textContent = inTransitCount;
            if (deliveredEl) deliveredEl.textContent = deliveredCount;

            const counts = { all: orders.length, out_for_delivery: inTransitCount, delivered: deliveredCount, cancelled: cancelledCount };
            tabs.forEach((t) => {
                const badge = t.querySelector('.bsuper-tab-count');
                if (badge && counts[t.dataset.filter] !== undefined) badge.textContent = counts[t.dataset.filter];
            });

            if (!orders.length) {
                ordersList.innerHTML = '<div class="bsuper-order-card"><p style="margin:0;color:#6B7280;font-size:14px;">You have no orders yet. <a href="{{ url('/products') }}" style="color:#358C19;font-weight:600;">Start shopping</a>.</p></div>';
                filterOrders();
                return;
            }

            ordersList.innerHTML = orders.map((order) => {
                const step = mapStep(order.status);
                const items = order.items || [];
                const visibleItems = items.slice(0, 5);
                const moreCount = Math.max(0, items.length - 5);
                const badgeClass = order.status === 'delivered' ? 'bsuper-order-badge--delivered' : (order.status === 'cancelled' ? 'bsuper-order-badge--cancelled' : 'bsuper-order-badge--transit');
                const canCancel = ['pending', 'confirmed'].includes(order.status);

                return `
                <article class="bsuper-order-card" data-status="${order.status}" data-search="${(order.order_number + ' ' + items.map((i) => i.product_name).join(' ')).toLowerCase()}">
                    <div class="bsuper-order-header">
                        <div class="bsuper-order-id-block">
                            <div class="bsuper-order-id-row">
                                <span class="bsuper-order-id">Order ID: #${order.order_number}</span>
                                <span class="bsuper-order-badge ${badgeClass}">${order.status.replaceAll('_', ' ').toUpperCase()}</span>
                            </div>
                            <p class="bsuper-order-meta">Placed: ${new Date(order.created_at).toLocaleString()}</p>
                        </div>
                        <div class="bsuper-order-total-block">
                            <span class="bsuper-order-total">Total: Rs. ${Number(order.total_amount).toFixed(2)}</span>
                            <p class="bsuper-order-meta">Payment: ${order.payment_method.toUpperCase()} (${order.payment_status})</p>
                        </div>
                    </div>
                    <div class="bsuper-order-items">
                        ${visibleItems.map((item) => `
                            <div class="bsuper-order-item-tile">
                                <div class="bsuper-order-thumb-wrap">
                                    <img src="${item.product?.image_url || '{{ asset('image/Product/MAGGI Coconut Milk Powder BIB, 300g.webp') }}'}" alt="" class="bsuper-order-thumb">
                                    <span class="bsuper-order-qty-badge">&times;${item.quantity}</span>
                                </div>
                                <span class="bsuper-order-item-name">${item.product_name}</span>
                            </div>`).join('')}
                        ${moreCount > 0 ? `<div class="bsuper-order-more-tile"><span class="bsuper-order-more-dots">&bull;&bull;&bull;</span><span>+${moreCount} more</span></div>` : ''}
                    </div>
                    <div class="bsuper-order-footer">
                        <div class="bsuper-order-estimate">
                            <span class="bsuper-estimate-text ${order.status === 'delivered' ? 'is-delivered' : 'is-transit'}">
                                ${order.delivery_person_name ? `Rider: ${order.delivery_person_name} (${order.delivery_person_phone || ''})` : `Step ${step} of 4`}
                            </span>
                        </div>
                        <div class="bsuper-order-actions">
                            ${canCancel ? `<button type="button" class="bsuper-btn-invoice" style="color:#DC2626;border-color:#FECACA;" onclick="cancelCustomerOrder(${order.id})">Cancel</button>` : ''}
                            <button type="button" class="bsuper-btn-invoice" onclick="viewCustomerInvoice(${order.id})">View Invoice</button>
                            <button type="button" class="bsuper-btn-details" style="border:none;background:transparent;cursor:pointer;" onclick="trackCustomerOrder(${order.id})">Track Order &rarr;</button>
                        </div>
                    </div>
                </article>`;
            }).join('');

            filterOrders();
        }

        window.viewCustomerInvoice = async (id) => {
            try {
                const res = await window.BSuper.api(`/api/orders/${id}/invoice`);
                const inv = res.data;
                window.BSuper.toast(`Invoice ${inv.invoice_number}: Total Rs. ${inv.totals.grand_total} (${inv.payment_status})`);
            } catch (err) { window.BSuper.toast(err.message); }
        };

        window.trackCustomerOrder = async (id) => {
            try {
                const res = await window.BSuper.api(`/api/orders/${id}/tracking`);
                const latest = (res.data.timeline || []).slice(-1)[0];
                window.BSuper.toast(`Order ${res.data.order_number}: ${res.data.status.toUpperCase()} — ${latest?.note || ''}`);
            } catch (err) { window.BSuper.toast(err.message); }
        };

        window.cancelCustomerOrder = async (id) => {
            try {
                await window.BSuper.api(`/api/orders/${id}/cancel`, { method: 'POST' });
                window.BSuper.toast('Order cancelled.');
                loadCustomerOrders();
            } catch (err) { window.BSuper.toast(err.message); }
        };

        async function loadCustomerOrders() {
            if (!window.BSuper.getToken()) return;
            try {
                const res = await window.BSuper.api('/api/orders');
                renderLiveOrders(res.data || []);
            } catch (err) {
                window.BSuper.toast(err.message);
            }
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                activeFilter = tab.dataset.filter;
                tabs.forEach((t) => t.classList.toggle('is-active', t === tab));
                filterOrders();
            });
        });

        searchInput.addEventListener('input', filterOrders);
        document.addEventListener('DOMContentLoaded', loadCustomerOrders);
    })();
</script>
@endpush

