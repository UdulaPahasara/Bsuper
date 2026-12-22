<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard — B Super Food City</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: #F3F4F6;
            color: #111827;
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; color: inherit; }
        button, input, select, textarea { font-family: inherit; }

        .admin-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar */
        .admin-sidebar {
            width: 256px;
            background-color: #111827;
            color: #F9FAFB;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            transition: transform 0.2s ease;
        }

        .admin-brand {
            height: 71px;
            background-color: #DC0D15;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .admin-brand-logo {
            height: 46px;
            width: auto;
            object-fit: contain;
        }

        .admin-brand-tag {
            font-family: 'Montserrat', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            background: rgba(0, 0, 0, 0.25);
            padding: 4px 8px;
            border-radius: 6px;
            color: #FFFFFF;
        }

        .admin-nav {
            padding: 20px 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }

        .admin-nav-btn {
            width: 100%;
            padding: 11px 14px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #D1D5DB;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            text-align: left;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .admin-nav-btn:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }

        .admin-nav-btn.is-active {
            background-color: #358C19;
            color: #FFFFFF;
            font-weight: 600;
        }

        .admin-sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .admin-store-link {
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 13px;
            color: #D1D5DB;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .admin-store-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }

        /* Main Area */
        .admin-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            height: 71px;
            background-color: #FFFFFF;
            border-bottom: 1px solid #E5E7EB;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .admin-topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .admin-menu-toggle {
            display: none;
            border: 1px solid #D1D5DB;
            background: #FFFFFF;
            border-radius: 6px;
            padding: 6px 8px;
            cursor: pointer;
            color: #374151;
        }

        .admin-page-title {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }

        .admin-topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-user-pill {
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            background-color: #F3F4F6;
            padding: 6px 12px;
            border-radius: 999px;
        }

        .admin-logout-btn {
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            color: #DC0D15;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .admin-content {
            padding: 24px 28px 48px;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        .admin-tab-panel { display: none; }
        .admin-tab-panel.is-active { display: block; }

        /* KPI Grid */
        .admin-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .admin-kpi-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .admin-kpi-label {
            font-size: 12px;
            font-weight: 600;
            color: #6B7280;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .admin-kpi-value {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: #111827;
        }

        .admin-kpi-value.is-green { color: #15803D; }
        .admin-kpi-value.is-orange { color: #EA580C; }
        .admin-kpi-value.is-red { color: #DC0D15; }

        /* Cards & Tables */
        .admin-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .admin-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            position: sticky;
            top: 71px;
            background-color: #FFFFFF;
            z-index: 20;
            padding: 12px 0;
            border-bottom: 1px solid #F3F4F6;
        }

        .admin-card-title {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }

        .admin-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .admin-input, .admin-select, .admin-textarea {
            height: 38px;
            border: 1px solid #D1D5DB;
            border-radius: 6px;
            padding: 0 12px;
            font-size: 13px;
            color: #111827;
            background: #FFFFFF;
            outline: none;
        }

        .admin-textarea {
            height: 76px;
            padding: 8px 12px;
            resize: vertical;
        }

        .admin-btn {
            height: 38px;
            padding: 0 14px;
            border-radius: 6px;
            border: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .admin-btn-primary { background-color: #358C19; color: #FFFFFF; }
        .admin-btn-primary:hover { background-color: #2B7314; }
        .admin-btn-secondary { background-color: #F3F4F6; color: #374151; border: 1px solid #D1D5DB; }
        .admin-btn-danger { background-color: #FEE2E2; color: #B91C1C; }
        .admin-btn-sm { height: 30px; padding: 0 10px; font-size: 12px; }

        .admin-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .admin-table th {
            text-align: left;
            padding: 10px 12px;
            border-bottom: 1px solid #E5E7EB;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #6B7280;
            white-space: nowrap;
        }

        .admin-table td {
            padding: 12px;
            border-bottom: 1px solid #F3F4F6;
            color: #1F2937;
            vertical-align: middle;
        }

        .admin-badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .admin-badge--pending { background: #FEF3C7; color: #B45309; }
        .admin-badge--confirmed, .admin-badge--packed { background: #DBEAFE; color: #1D4ED8; }
        .admin-badge--out_for_delivery { background: #FFEDD5; color: #C2410C; }
        .admin-badge--delivered, .admin-badge--in_stock, .admin-badge--paid { background: #DCFCE7; color: #15803D; }
        .admin-badge--cancelled, .admin-badge--out_of_stock, .admin-badge--failed { background: #FEE2E2; color: #B91C1C; }
        .admin-badge--low_stock { background: #FEF3C7; color: #B45309; }

        /* Modals & Auth Gate */
        .admin-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 50;
        }

        .admin-modal-backdrop.is-open {
            display: flex;
        }

        .admin-modal {
            width: 100%;
            max-width: 460px;
            background: #FFFFFF;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .admin-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-modal-title {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            font-size: 17px;
            font-weight: 700;
        }

        .admin-form-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .admin-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .admin-field label {
            font-size: 12px;
            font-weight: 600;
            color: #374151;
        }

        .admin-upload-box {
            border: 1.5px dashed #D1D5DB;
            border-radius: 10px;
            background: #F9FAFB;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .admin-upload-box:hover {
            border-color: #358C19;
            background: #F0FDF4;
        }

        .admin-upload-preview {
            width: 52px;
            height: 52px;
            border-radius: 8px;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            color: #9CA3AF;
            font-size: 11px;
        }

        .admin-upload-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .admin-upload-meta {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .admin-upload-title {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .admin-upload-sub {
            font-size: 11px;
            color: #6B7280;
        }

        .admin-thumb {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            object-fit: contain;
            padding: 2px;
            display: block;
        }

        .admin-thumb-empty {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: 1px dashed #D1D5DB;
            background: #F9FAFB;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #9CA3AF;
        }

        .admin-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #111827;
            color: #FFFFFF;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            display: none;
            z-index: 60;
        }

        .admin-toast.is-visible { display: block; }

        .admin-overview-split {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .admin-charts-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .admin-chart-box {
            position: relative;
            height: 260px;
            width: 100%;
        }

        @media (max-width: 1024px) {
            .admin-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .admin-overview-split,
            .admin-charts-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 820px) {
            .admin-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                z-index: 40;
                transform: translateX(-100%);
            }
            .admin-sidebar.is-open { transform: translateX(0); }
            .admin-menu-toggle { display: inline-flex; }
            .admin-content { padding: 20px 16px 40px; }
            .admin-topbar { padding: 0 16px; }
        }

        @media (max-width: 520px) {
            .admin-kpi-grid { grid-template-columns: 1fr; }
            .admin-user-pill { display: none; }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    {{-- Sidebar --}}
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-brand">
            <img src="{{ asset('image/logo/logo.webp') }}" alt="B Super" class="admin-brand-logo">
            <span class="admin-brand-tag">ADMIN</span>
        </div>

        <nav class="admin-nav" aria-label="Admin Navigation">
            <button type="button" class="admin-nav-btn is-active" data-tab="overview">Overview</button>
            <button type="button" class="admin-nav-btn" data-tab="orders">Orders &amp; Delivery</button>
            <button type="button" class="admin-nav-btn" data-tab="inventory">Inventory &amp; Stock</button>
            <button type="button" class="admin-nav-btn" data-tab="products">Products</button>
            <button type="button" class="admin-nav-btn" data-tab="categories">Categories</button>
            <button type="button" class="admin-nav-btn" data-tab="customers">Customers</button>
        </nav>

        <div class="admin-sidebar-footer">
            <a href="{{ url('/') }}" class="admin-store-link">&larr; Back to Storefront</a>
        </div>
    </aside>

    {{-- Main --}}
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button type="button" class="admin-menu-toggle" id="sidebarToggleBtn" aria-label="Toggle sidebar">
                    &#9776;
                </button>
                <h1 class="admin-page-title" id="adminPageTitle">Dashboard Overview</h1>
            </div>

            <div class="admin-topbar-right">
                <span class="admin-user-pill" id="adminUserLabel">Not signed in</span>
                <button type="button" class="admin-logout-btn" id="adminLogoutBtn">Logout</button>
            </div>
        </header>

        <main class="admin-content">
            {{-- Overview Tab --}}
            <section class="admin-tab-panel is-active" id="tab-overview">
                <div class="admin-kpi-grid">
                    <div class="admin-kpi-card">
                        <span class="admin-kpi-label">Total Orders</span>
                        <span class="admin-kpi-value" id="kpiTotalOrders">0</span>
                    </div>
                    <div class="admin-kpi-card">
                        <span class="admin-kpi-label">Active / In-Transit</span>
                        <span class="admin-kpi-value is-orange" id="kpiActiveOrders">0</span>
                    </div>
                    <div class="admin-kpi-card">
                        <span class="admin-kpi-label">Low / Out of Stock</span>
                        <span class="admin-kpi-value is-red" id="kpiLowStock">0</span>
                    </div>
                    <div class="admin-kpi-card">
                        <span class="admin-kpi-label">Total Products</span>
                        <span class="admin-kpi-value is-green" id="kpiTotalProducts">0</span>
                    </div>
                </div>

                <div class="admin-charts-grid">
                    <div class="admin-card" style="margin-bottom: 0;">
                        <div class="admin-card-header">
                            <h2 class="admin-card-title">Orders by Status</h2>
                        </div>
                        <div class="admin-chart-box">
                            <canvas id="ordersStatusChart"></canvas>
                        </div>
                    </div>

                    <div class="admin-card" style="margin-bottom: 0;">
                        <div class="admin-card-header">
                            <h2 class="admin-card-title">Inventory Health</h2>
                        </div>
                        <div class="admin-chart-box">
                            <canvas id="inventoryHealthChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="admin-overview-split">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h2 class="admin-card-title">Recent Orders</h2>
                            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="switchTab('orders')">View All</button>
                        </div>
                        <div class="admin-table-wrap">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="overviewOrdersBody">
                                    <tr><td colspan="4">Loading...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h2 class="admin-card-title">Low Stock Alerts</h2>
                            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="switchTab('inventory')">Manage</button>
                        </div>
                        <div class="admin-table-wrap">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Min</th>
                                    </tr>
                                </thead>
                                <tbody id="overviewLowStockBody">
                                    <tr><td colspan="3">Loading...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Orders & Delivery Tab --}}
            <section class="admin-tab-panel" id="tab-orders">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h2 class="admin-card-title">Orders &amp; Delivery Management</h2>
                        <div class="admin-toolbar">
                            <input type="text" id="orderSearchFilter" class="admin-input" placeholder="Search order number...">
                            <select id="orderStatusFilter" class="admin-select">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="packed">Packed</option>
                                <option value="out_for_delivery">Out for Delivery</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <button type="button" class="admin-btn admin-btn-primary" id="refreshOrdersBtn">Filter</button>
                        </div>
                    </div>

                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Rider</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ordersTableBody">
                                <tr><td colspan="7">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="adminProductsFooter" style="display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:12px;margin-top:16px;padding-top:12px;border-top:1px solid #F3F4F6;">
                        <div id="adminProductsPagination" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;"></div>
                    </div>
                </div>
            </section>

            {{-- Inventory & Stock Tab --}}
            <section class="admin-tab-panel" id="tab-inventory">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h2 class="admin-card-title">Inventory Overview</h2>
                        <div class="admin-toolbar">
                            <input type="text" id="invSearchFilter" class="admin-input" placeholder="Search product...">
                            <select id="invStatusFilter" class="admin-select">
                                <option value="">All Stock</option>
                                <option value="low_stock">Low Stock</option>
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                            <button type="button" class="admin-btn admin-btn-primary" id="refreshInvBtn">Filter</button>
                        </div>
                    </div>

                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                    <th>Min Threshold</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="inventoryTableBody">
                                <tr><td colspan="6">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="admin-card">
                    <div class="admin-card-header">
                        <h2 class="admin-card-title">Recent Stock Adjustments</h2>
                    </div>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Type</th>
                                    <th>Change</th>
                                    <th>Before &rarr; After</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody id="adjustmentsTableBody">
                                <tr><td colspan="5">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="adminProductsFooter" style="display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:12px;margin-top:16px;padding-top:12px;border-top:1px solid #F3F4F6;">
                        <div id="adminProductsPagination" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;"></div>
                    </div>
                </div>
            </section>

            {{-- Products Tab --}}
            <section class="admin-tab-panel" id="tab-products">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <div>
                            <h2 class="admin-card-title">Products</h2>
                            <span id="adminProductsCount" style="font-size:12px;color:#6B7280;"></span>
                        </div>
                        <div class="admin-toolbar">
                            <input type="text" id="prodSearchInput" class="admin-input" placeholder="Search products...">
                            <select id="prodCatFilter" class="admin-select">
                                <option value="">All Categories</option>
                            </select>
                            <button type="button" class="admin-btn admin-btn-primary" onclick="openAddProductModal()">+ Add Product</button>
                        </div>
                        <div id="adminProductsPaginationTop" style="width:100%;display:flex;align-items:center;justify-content:flex-end;gap:6px;flex-wrap:wrap;"></div>
                    </div>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="productsTableBody">
                                <tr><td colspan="5">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="adminProductsFooter" style="display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:12px;margin-top:16px;padding-top:12px;border-top:1px solid #F3F4F6;">
                        <div id="adminProductsPagination" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;"></div>
                    </div>
                </div>
            </section>

            {{-- Categories Tab --}}
            <section class="admin-tab-panel" id="tab-categories">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <div>
                            <h2 class="admin-card-title">Categories</h2>
                            <span id="adminCategoriesCount" style="font-size:12px;color:#6B7280;"></span>
                        </div>
                        <div class="admin-toolbar">
                            <input type="text" id="catSearchInput" class="admin-input" placeholder="Search categories...">
                            <button type="button" class="admin-btn admin-btn-primary" onclick="openAddCategoryModal()">+ Add Category</button>
                        </div>
                        <div id="adminCategoriesPaginationTop" style="width:100%;display:flex;align-items:center;justify-content:flex-end;gap:6px;flex-wrap:wrap;"></div>
                    </div>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="categoriesTableBody">
                                <tr><td colspan="4">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="adminCategoriesFooter" style="display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:12px;margin-top:16px;padding-top:12px;border-top:1px solid #F3F4F6;">
                        <div id="adminCategoriesPagination" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;"></div>
                    </div>
                </div>
            </section>

            {{-- Customers Tab --}}
            <section class="admin-tab-panel" id="tab-customers">
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h2 class="admin-card-title">Customer Management</h2>
                        <div class="admin-toolbar">
                            <input type="text" id="customerSearchFilter" class="admin-input" placeholder="Search name, email, or phone...">
                            <button type="button" class="admin-btn admin-btn-primary" id="refreshCustomersBtn">Search</button>
                        </div>
                    </div>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Orders</th>
                                    <th>Total Spent</th>
                                    <th>Joined</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="customersTableBody">
                                <tr><td colspan="7">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="adminProductsFooter" style="display:flex;align-items:center;justify-content:flex-end;flex-wrap:wrap;gap:12px;margin-top:16px;padding-top:12px;border-top:1px solid #F3F4F6;">
                        <div id="adminProductsPagination" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;"></div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>

{{-- Admin Login Modal --}}
<div class="admin-modal-backdrop" id="adminLoginModal">
    <div class="admin-modal">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">Admin Sign In Required</h3>
        </div>
        <form id="adminLoginForm" class="admin-form-grid">
            <div class="admin-field">
                <label for="admEmail">Admin Email</label>
                <input type="email" id="admEmail" class="admin-input" placeholder="admin@bsuper.com" required>
            </div>
            <div class="admin-field">
                <label for="admPassword">Password</label>
                <input type="password" id="admPassword" class="admin-input" placeholder="••••••••" required>
            </div>
            <button type="submit" class="admin-btn admin-btn-primary">Sign In to Admin</button>
        </form>
    </div>
</div>

{{-- Order Status Modal --}}
<div class="admin-modal-backdrop" id="statusModal">
    <div class="admin-modal">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">Update Order Status</h3>
            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="closeModal('statusModal')">Close</button>
        </div>
        <form id="statusForm" class="admin-form-grid">
            <input type="hidden" id="statusOrderId">
            <div class="admin-field">
                <label for="statusSelect">New Status</label>
                <select id="statusSelect" class="admin-select" required>
                    <option value="confirmed">Confirmed</option>
                    <option value="packed">Packed</option>
                    <option value="out_for_delivery">Out for Delivery</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="admin-field">
                <label for="statusNote">Note (optional)</label>
                <textarea id="statusNote" class="admin-textarea" placeholder="Status update note..."></textarea>
            </div>
            <button type="submit" class="admin-btn admin-btn-primary">Save Status</button>
        </form>
    </div>
</div>

{{-- Delivery Assignment Modal --}}
<div class="admin-modal-backdrop" id="deliveryModal">
    <div class="admin-modal">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title">Assign Delivery Rider</h3>
            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="closeModal('deliveryModal')">Close</button>
        </div>
        <form id="deliveryForm" class="admin-form-grid">
            <input type="hidden" id="deliveryOrderId">
            <div class="admin-field">
                <label for="riderName">Rider Name</label>
                <input type="text" id="riderName" class="admin-input" placeholder="Kamal Perera" required>
            </div>
            <div class="admin-field">
                <label for="riderPhone">Rider Phone</label>
                <input type="text" id="riderPhone" class="admin-input" placeholder="+94 77 123 4567" required>
            </div>
            <div class="admin-field">
                <label for="deliveryStatus">Update Status</label>
                <select id="deliveryStatus" class="admin-select">
                    <option value="out_for_delivery">Out for Delivery</option>
                    <option value="packed">Packed</option>
                    <option value="delivered">Delivered</option>
                </select>
            </div>
            <button type="submit" class="admin-btn admin-btn-primary">Assign Rider</button>
        </form>
    </div>
</div>

{{-- Stock Adjustment Modal --}}
<div class="admin-modal-backdrop" id="adjustModal">
    <div class="admin-modal">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title" id="adjustModalTitle">Adjust Stock</h3>
            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="closeModal('adjustModal')">Close</button>
        </div>
        <form id="adjustForm" class="admin-form-grid">
            <input type="hidden" id="adjustProductId">
            <div class="admin-field">
                <label for="adjustType">Adjustment Type</label>
                <select id="adjustType" class="admin-select" required>
                    <option value="stock_in">Stock In (+)</option>
                    <option value="stock_out">Stock Out (-)</option>
                    <option value="adjustment">Manual Adjustment (+/-)</option>
                </select>
            </div>
            <div class="admin-field">
                <label for="adjustQty">Quantity Change</label>
                <input type="number" id="adjustQty" class="admin-input" required>
            </div>
            <div class="admin-field">
                <label for="adjustReason">Reason</label>
                <input type="text" id="adjustReason" class="admin-input" placeholder="Supplier restock / damaged items">
            </div>
            <button type="submit" class="admin-btn admin-btn-primary">Apply Adjustment</button>
        </form>
    </div>
</div>

{{-- Add / Edit Category Modal --}}
<div class="admin-modal-backdrop" id="categoryModal">
    <div class="admin-modal">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title" id="categoryModalTitle">Add Category</h3>
            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="closeModal('categoryModal')">Close</button>
        </div>
        <form id="categoryForm" class="admin-form-grid" enctype="multipart/form-data">
            <input type="hidden" id="catId">
            <div class="admin-field">
                <label for="catName">Category Name</label>
                <input type="text" id="catName" class="admin-input" required>
            </div>
            <div class="admin-field">
                <label for="catDesc">Description</label>
                <textarea id="catDesc" class="admin-textarea"></textarea>
            </div>
            <div class="admin-field">
                <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" id="catActive" checked>
                    <span>Active (visible on storefront)</span>
                </label>
            </div>
            <div class="admin-field">
                <label for="catImage">Category Image (optional)</label>
                <label for="catImage" class="admin-upload-box">
                    <div class="admin-upload-preview" id="catImagePreview">IMG</div>
                    <div class="admin-upload-meta">
                        <span class="admin-upload-title" id="catImageName">Click to upload category image</span>
                        <span class="admin-upload-sub">PNG, JPG or WEBP (max 2MB)</span>
                    </div>
                </label>
                <input type="file" id="catImage" accept="image/jpeg,image/png,image/webp" style="display: none;">
            </div>
            <button type="submit" class="admin-btn admin-btn-primary" id="categorySubmitBtn">Create Category</button>
        </form>
    </div>
</div>

{{-- Add / Edit Product Modal --}}
<div class="admin-modal-backdrop" id="productModal">
    <div class="admin-modal">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title" id="productModalTitle">Add Product</h3>
            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="closeModal('productModal')">Close</button>
        </div>
        <form id="productForm" class="admin-form-grid" enctype="multipart/form-data">
            <input type="hidden" id="prodId">
            <div class="admin-field">
                <label for="prodCategory">Category</label>
                <select id="prodCategory" class="admin-select" required></select>
            </div>
            <div class="admin-field">
                <label for="prodName">Product Name</label>
                <input type="text" id="prodName" class="admin-input" required>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div class="admin-field">
                    <label for="prodPrice">Price (Rs.)</label>
                    <input type="number" step="0.01" min="0" id="prodPrice" class="admin-input" required>
                </div>
                <div class="admin-field">
                    <label for="prodDiscountPrice">Discount Price (optional)</label>
                    <input type="number" step="0.01" min="0" id="prodDiscountPrice" class="admin-input" placeholder="Optional">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div class="admin-field">
                    <label for="prodStock">Stock Qty</label>
                    <input type="number" min="0" id="prodStock" class="admin-input" value="10" required>
                </div>
                <div class="admin-field">
                    <label for="prodMinStock">Min Stock Qty</label>
                    <input type="number" min="0" id="prodMinStock" class="admin-input" value="5">
                </div>
            </div>
            <div class="admin-field">
                <label for="prodDesc">Description (optional)</label>
                <textarea id="prodDesc" class="admin-textarea" style="height: 60px;"></textarea>
            </div>
            <div class="admin-field">
                <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" id="prodActive" checked>
                    <span>Active (visible on storefront)</span>
                </label>
            </div>
            <div class="admin-field">
                <label for="prodImage">Product Image (optional)</label>
                <label for="prodImage" class="admin-upload-box">
                    <div class="admin-upload-preview" id="prodImagePreview">IMG</div>
                    <div class="admin-upload-meta">
                        <span class="admin-upload-title" id="prodImageName">Click to upload product image</span>
                        <span class="admin-upload-sub">PNG, JPG or WEBP (max 2MB)</span>
                    </div>
                </label>
                <input type="file" id="prodImage" accept="image/jpeg,image/png,image/webp" style="display: none;">
            </div>
            <button type="submit" class="admin-btn admin-btn-primary" id="productSubmitBtn">Create Product</button>
        </form>
    </div>
</div>

{{-- Customer Details Modal --}}
<div class="admin-modal-backdrop" id="customerModal">
    <div class="admin-modal" style="max-width: 560px;">
        <div class="admin-modal-header">
            <h3 class="admin-modal-title" id="customerModalTitle">Customer Details</h3>
            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="closeModal('customerModal')">Close</button>
        </div>
        <div id="customerModalBody" style="font-size: 13px; color: #374151; display: flex; flex-direction: column; gap: 14px; max-height: 70vh; overflow-y: auto;">
            Loading...
        </div>
    </div>
</div>

<div class="admin-toast" id="adminToast"></div>

<script>
    const state = {
        token: localStorage.getItem('bsuper_token') || '',
        user: JSON.parse(localStorage.getItem('bsuper_user') || '{}'),
        ordersChart: null,
        inventoryChart: null,
        allCategories: [],
        allProducts: [],
        productsPage: 1,
        productsPerPage: 20,
        categoriesPage: 1,
        categoriesPerPage: 20,
    };

    function showToast(msg) {
        const el = document.getElementById('adminToast');
        el.textContent = msg;
        el.classList.add('is-visible');
        setTimeout(() => el.classList.remove('is-visible'), 3000);
    }

    function openModal(id) { document.getElementById(id).classList.add('is-open'); }
    function closeModal(id) { document.getElementById(id).classList.remove('is-open'); }

    function switchTab(tabName) {
        const titles = {
            overview: 'Dashboard Overview',
            orders: 'Orders & Delivery Management',
            inventory: 'Inventory & Stock Management',
            products: 'Products Management',
            categories: 'Categories Management',
            customers: 'Customer Management',
        };
        document.getElementById('adminPageTitle').textContent = titles[tabName] || 'Admin Dashboard';
        document.querySelectorAll('.admin-nav-btn').forEach((b) => b.classList.toggle('is-active', b.dataset.tab === tabName));
        document.querySelectorAll('.admin-tab-panel').forEach((p) => p.classList.toggle('is-active', p.id === `tab-${tabName}`));
        document.getElementById('adminSidebar').classList.remove('is-open');
    }

    document.querySelectorAll('.admin-nav-btn').forEach((btn) => {
        btn.addEventListener('click', () => switchTab(btn.dataset.tab));
    });

    document.getElementById('sidebarToggleBtn').addEventListener('click', () => {
        document.getElementById('adminSidebar').classList.toggle('is-open');
    });

    async function apiFetch(url, options = {}) {
        const isFormData = options.body instanceof FormData;
        const headers = {
            'Accept': 'application/json',
            'Authorization': `Bearer ${state.token}`,
            ...(options.headers || {}),
        };
        if (!isFormData) {
            headers['Content-Type'] = 'application/json';
        }
        const res = await fetch(url, {
            ...options,
            headers,
        });
        const data = await res.json().catch(() => ({}));
        if (res.status === 401 || res.status === 403) {
            openModal('adminLoginModal');
            throw new Error(data.message || 'Admin authentication required.');
        }
        if (!res.ok) {
            throw new Error(data.message || 'Request failed.');
        }
        return data;
    }

    async function loadDashboard() {
        if (!state.token || state.user?.role !== 'admin') {
            openModal('adminLoginModal');
            return;
        }
        document.getElementById('adminUserLabel').textContent = state.user.name || 'Admin';

        try {
            const [ordersRes, invRes, adjRes, catsRes, custRes] = await Promise.all([
                apiFetch('/api/admin/orders'),
                apiFetch('/api/admin/inventory'),
                apiFetch('/api/admin/inventory/adjustments'),
                apiFetch('/api/categories'),
                apiFetch('/api/admin/customers'),
            ]);

            const orders = ordersRes.data || [];
            const inv = invRes.data || { summary: {}, products: [] };
            const adjustments = adjRes.data || [];
            const categories = catsRes.data || [];
            const customers = custRes.data || [];

            // KPIs
            document.getElementById('kpiTotalOrders').textContent = orders.length;
            document.getElementById('kpiActiveOrders').textContent = orders.filter((o) => ['pending', 'confirmed', 'packed', 'out_for_delivery'].includes(o.status)).length;
            document.getElementById('kpiLowStock').textContent = (inv.summary.low_stock_count || 0) + (inv.summary.out_of_stock_count || 0);
            document.getElementById('kpiTotalProducts').textContent = inv.summary.total_products || 0;

            state.allCategories = categories;
            state.allProducts = inv.products || [];

            renderOverview(orders, state.allProducts);
            renderCharts(orders, inv.summary || {});
            renderOrders(orders);
            renderInventory(state.allProducts, adjustments);
            renderCatalog(state.allCategories, state.allProducts);
            renderCustomers(customers);
        } catch (err) {
            showToast(err.message);
        }
    }

    function renderOverview(orders, products) {
        const recent = orders.slice(0, 6);
        document.getElementById('overviewOrdersBody').innerHTML = recent.length
            ? recent.map((o) => `
                <tr>
                    <td><strong>${o.order_number}</strong></td>
                    <td>${o.user?.name || 'Customer'}</td>
                    <td>Rs. ${Number(o.total_amount).toFixed(2)}</td>
                    <td><span class="admin-badge admin-badge--${o.status}">${o.status.replaceAll('_', ' ')}</span></td>
                </tr>`).join('')
            : '<tr><td colspan="4">No orders yet.</td></tr>';

        const low = products.filter((p) => p.availability_status !== 'in_stock').slice(0, 6);
        document.getElementById('overviewLowStockBody').innerHTML = low.length
            ? low.map((p) => `
                <tr>
                    <td>${p.name}</td>
                    <td><strong>${p.stock_qty}</strong></td>
                    <td>${p.min_stock_qty}</td>
                </tr>`).join('')
            : '<tr><td colspan="3">All products are sufficiently stocked.</td></tr>';
    }

    function renderCharts(orders, summary) {
        if (typeof Chart === 'undefined') return;

        const statusLabels = ['pending', 'confirmed', 'packed', 'out_for_delivery', 'delivered', 'cancelled'];
        const statusCounts = statusLabels.map((s) => orders.filter((o) => o.status === s).length);

        const ordersCtx = document.getElementById('ordersStatusChart');
        if (state.ordersChart) state.ordersChart.destroy();
        state.ordersChart = new Chart(ordersCtx, {
            type: 'bar',
            data: {
                labels: ['Pending', 'Confirmed', 'Packed', 'Out for Delivery', 'Delivered', 'Cancelled'],
                datasets: [{
                    label: 'Orders',
                    data: statusCounts,
                    backgroundColor: ['#F59E0B', '#3B82F6', '#6366F1', '#EA580C', '#15803D', '#DC0D15'],
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                },
            },
        });

        const invCtx = document.getElementById('inventoryHealthChart');
        if (state.inventoryChart) state.inventoryChart.destroy();
        state.inventoryChart = new Chart(invCtx, {
            type: 'doughnut',
            data: {
                labels: ['In Stock', 'Low Stock', 'Out of Stock'],
                datasets: [{
                    data: [
                        summary.in_stock_count || 0,
                        summary.low_stock_count || 0,
                        summary.out_of_stock_count || 0,
                    ],
                    backgroundColor: ['#15803D', '#F59E0B', '#DC0D15'],
                    borderWidth: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                },
            },
        });
    }

    function renderOrders(orders) {
        document.getElementById('ordersTableBody').innerHTML = orders.length
            ? orders.map((o) => `
                <tr>
                    <td><strong>${o.order_number}</strong></td>
                    <td>${o.user?.name || 'Customer'}</td>
                    <td>Rs. ${Number(o.total_amount).toFixed(2)}</td>
                    <td><span class="admin-badge admin-badge--${o.payment_status}">${o.payment_status}</span></td>
                    <td><span class="admin-badge admin-badge--${o.status}">${o.status.replaceAll('_', ' ')}</span></td>
                    <td>${o.delivery_person_name ? `${o.delivery_person_name} (${o.delivery_person_phone || ''})` : '—'}</td>
                    <td>
                        <div class="admin-toolbar">
                            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="openStatusModal(${o.id}, '${o.status}')">Status</button>
                            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="openDeliveryModal(${o.id}, '${o.delivery_person_name || ''}', '${o.delivery_person_phone || ''}')">Delivery</button>
                        </div>
                    </td>
                </tr>`).join('')
            : '<tr><td colspan="7">No orders found.</td></tr>';
    }

    function renderInventory(products, adjustments) {
        document.getElementById('inventoryTableBody').innerHTML = products.length
            ? products.map((p) => `
                <tr>
                    <td>${p.name}</td>
                    <td>${p.category?.name || '—'}</td>
                    <td><strong>${p.stock_qty}</strong></td>
                    <td>${p.min_stock_qty}</td>
                    <td><span class="admin-badge admin-badge--${p.availability_status}">${p.availability_status.replaceAll('_', ' ')}</span></td>
                    <td><button type="button" class="admin-btn admin-btn-primary admin-btn-sm" onclick="openAdjustModal(${p.id}, '${p.name.replace(/'/g, "\\'")}')">Adjust</button></td>
                </tr>`).join('')
            : '<tr><td colspan="6">No products found.</td></tr>';

        document.getElementById('adjustmentsTableBody').innerHTML = adjustments.slice(0, 15).map((a) => `
            <tr>
                <td>${a.product?.name || `#${a.product_id}`}</td>
                <td>${a.type}</td>
                <td>${a.change_qty > 0 ? `+${a.change_qty}` : a.change_qty}</td>
                <td>${a.previous_qty} &rarr; ${a.updated_qty}</td>
                <td>${a.reason || '—'}</td>
            </tr>`).join('') || '<tr><td colspan="5">No adjustments recorded.</td></tr>';
    }

    function buildPaginationHtml(currentPage, totalPages, fnName) {
        if (totalPages <= 1) return '';
        const pages = [1];
        const left = Math.max(2, currentPage - 2);
        const right = Math.min(totalPages - 1, currentPage + 2);
        if (left > 2) pages.push('...');
        for (let i = left; i <= right; i++) pages.push(i);
        if (right < totalPages - 1) pages.push('...');
        pages.push(totalPages);

        return `<button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" ${currentPage === 1 ? 'disabled' : ''} onclick="${fnName}(${currentPage - 1})">&lsaquo; Prev</button>` +
            pages.map((pg) => pg === '...'
                ? '<span style="padding:0 4px;color:#6B7280;">&hellip;</span>'
                : `<button type="button" class="admin-btn ${pg === currentPage ? 'admin-btn-primary' : 'admin-btn-secondary'} admin-btn-sm" onclick="${fnName}(${pg})">${pg}</button>`
            ).join('') +
            `<button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" ${currentPage === totalPages ? 'disabled' : ''} onclick="${fnName}(${currentPage + 1})">Next &rsaquo;</button>`;
    }

    function renderCatalog(categories, products) {
        const catQuery = (document.getElementById('catSearchInput')?.value || '').trim().toLowerCase();
        const filteredCategories = catQuery
            ? categories.filter((c) => c.name.toLowerCase().includes(catQuery) || c.slug.toLowerCase().includes(catQuery))
            : categories;

        const catPerPage = state.categoriesPerPage;
        const catTotalItems = filteredCategories.length;
        const catTotalPages = Math.max(1, Math.ceil(catTotalItems / catPerPage));
        if (state.categoriesPage > catTotalPages) state.categoriesPage = catTotalPages;
        const catStart = (state.categoriesPage - 1) * catPerPage;
        const catPageItems = filteredCategories.slice(catStart, catStart + catPerPage);

        document.getElementById('categoriesTableBody').innerHTML = catPageItems.map((c) => `
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                        ${c.image_url ? `<img src="${c.image_url}" alt="${c.name}" class="admin-thumb">` : '<div class="admin-thumb-empty">No img</div>'}
                        <strong>${c.name}</strong>
                    </div>
                </td>
                <td>${c.slug}</td>
                <td>${c.is_active ? 'Active' : 'Inactive'}</td>
                <td style="white-space:nowrap;">
                    <div style="display:inline-flex;align-items:center;gap:8px;flex-wrap:nowrap;white-space:nowrap;">
                        <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="openEditCategoryModal(${c.id})">Edit</button>
                        <button type="button" class="admin-btn admin-btn-danger admin-btn-sm" onclick="deleteCategory(${c.id})">Delete</button>
                    </div>
                </td>
            </tr>`).join('') || '<tr><td colspan="4">No categories found.</td></tr>';

        const catCountEl = document.getElementById('adminCategoriesCount');
        if (catCountEl) {
            catCountEl.textContent = catTotalItems === 0
                ? 'Showing 0 categories'
                : `Showing ${catStart + 1}-${Math.min(catStart + catPerPage, catTotalItems)} of ${catTotalItems} categories`;
        }
        const catPagHtml = buildPaginationHtml(state.categoriesPage, catTotalPages, 'goAdminCategoriesPage');
        const catPagEl = document.getElementById('adminCategoriesPagination');
        const catPagTopEl = document.getElementById('adminCategoriesPaginationTop');
        if (catPagEl) catPagEl.innerHTML = catPagHtml;
        if (catPagTopEl) catPagTopEl.innerHTML = catPagHtml;

        document.getElementById('prodCategory').innerHTML = categories.map((c) => `<option value="${c.id}">${c.name}</option>`).join('');

        const filterSelect = document.getElementById('prodCatFilter');
        if (filterSelect) {
            const prev = filterSelect.value;
            filterSelect.innerHTML = '<option value="">All Categories</option>' + categories.map((c) => `<option value="${c.id}">${c.name}</option>`).join('');
            filterSelect.value = prev;
        }

        const prodQuery = (document.getElementById('prodSearchInput')?.value || '').trim().toLowerCase();
        const prodCatId = filterSelect?.value || '';
        const filteredProducts = products.filter((p) => {
            const matchesName = !prodQuery || p.name.toLowerCase().includes(prodQuery) || (p.category?.name || '').toLowerCase().includes(prodQuery);
            const matchesCat = !prodCatId || String(p.category_id) === String(prodCatId);
            return matchesName && matchesCat;
        });

        const perPage = state.productsPerPage;
        const totalItems = filteredProducts.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / perPage));
        if (state.productsPage > totalPages) state.productsPage = totalPages;
        const startIdx = (state.productsPage - 1) * perPage;
        const pageItems = filteredProducts.slice(startIdx, startIdx + perPage);

        document.getElementById('productsTableBody').innerHTML = pageItems.map((p) => `
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                        ${p.image_url ? `<img src="${p.image_url}" alt="" class="admin-thumb" onerror="this.outerHTML='<div class=\\'admin-thumb-empty\\'>No img</div>'">` : '<div class="admin-thumb-empty">No img</div>'}
                        <div>
                            <strong>${p.name}</strong>
                            ${p.discount_price ? `<div style="font-size:11px;color:#15803D;">Sale: Rs. ${Number(p.discount_price).toFixed(2)}</div>` : ''}
                        </div>
                    </div>
                </td>
                <td>${p.category?.name || '—'}</td>
                <td>Rs. ${Number(p.price).toFixed(2)}</td>
                <td>${p.stock_qty}</td>
                <td style="white-space:nowrap;">
                    <div style="display:inline-flex;align-items:center;gap:8px;flex-wrap:nowrap;white-space:nowrap;">
                        <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="openEditProductModal(${p.id})">Edit</button>
                        <button type="button" class="admin-btn admin-btn-danger admin-btn-sm" onclick="deleteProduct(${p.id})">Delete</button>
                    </div>
                </td>
            </tr>`).join('') || '<tr><td colspan="5">No products found.</td></tr>';

        const countEl = document.getElementById('adminProductsCount');
        const pagEl = document.getElementById('adminProductsPagination');
        const pagTopEl = document.getElementById('adminProductsPaginationTop');
        if (countEl) {
            countEl.textContent = totalItems === 0
                ? 'Showing 0 products'
                : `Showing ${startIdx + 1}-${Math.min(startIdx + perPage, totalItems)} of ${totalItems} products`;
        }
        let pagHtml = '';
        if (totalPages > 1) {
            const pages = [1];
            const left = Math.max(2, state.productsPage - 2);
            const right = Math.min(totalPages - 1, state.productsPage + 2);
            if (left > 2) pages.push('...');
            for (let i = left; i <= right; i++) pages.push(i);
            if (right < totalPages - 1) pages.push('...');
            pages.push(totalPages);

            pagHtml =
                `<button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" ${state.productsPage === 1 ? 'disabled' : ''} onclick="goAdminProductsPage(${state.productsPage - 1})">&lsaquo; Prev</button>` +
                pages.map((pg) => pg === '...'
                    ? '<span style="padding:0 4px;color:#6B7280;">&hellip;</span>'
                    : `<button type="button" class="admin-btn ${pg === state.productsPage ? 'admin-btn-primary' : 'admin-btn-secondary'} admin-btn-sm" onclick="goAdminProductsPage(${pg})">${pg}</button>`
                ).join('') +
                `<button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" ${state.productsPage === totalPages ? 'disabled' : ''} onclick="goAdminProductsPage(${state.productsPage + 1})">Next &rsaquo;</button>`;
        }
        if (pagEl) pagEl.innerHTML = pagHtml;
        if (pagTopEl) pagTopEl.innerHTML = pagHtml;
    }

    window.goAdminProductsPage = (page) => {
        state.productsPage = page;
        renderCatalog(state.allCategories, state.allProducts);
    };

    window.goAdminCategoriesPage = (page) => {
        state.categoriesPage = page;
        renderCatalog(state.allCategories, state.allProducts);
    };

    document.getElementById('catSearchInput')?.addEventListener('input', () => { state.categoriesPage = 1; renderCatalog(state.allCategories, state.allProducts); });
    document.getElementById('prodSearchInput')?.addEventListener('input', () => { state.productsPage = 1; renderCatalog(state.allCategories, state.allProducts); });
    document.getElementById('prodCatFilter')?.addEventListener('change', () => { state.productsPage = 1; renderCatalog(state.allCategories, state.allProducts); });

    window.openAddCategoryModal = () => {
        document.getElementById('categoryForm').reset();
        document.getElementById('catId').value = '';
        document.getElementById('catActive').checked = true;
        document.getElementById('categoryModalTitle').textContent = 'Add Category';
        document.getElementById('categorySubmitBtn').textContent = 'Create Category';
        document.getElementById('catImagePreview').innerHTML = 'IMG';
        document.getElementById('catImageName').textContent = 'Click to upload category image';
        openModal('categoryModal');
    };

    window.openEditCategoryModal = (id) => {
        const c = state.allCategories.find((item) => item.id === id);
        if (!c) return;

        document.getElementById('categoryForm').reset();
        document.getElementById('catId').value = c.id;
        document.getElementById('catName').value = c.name;
        document.getElementById('catDesc').value = c.description || '';
        document.getElementById('catActive').checked = Boolean(c.is_active);
        document.getElementById('categoryModalTitle').textContent = 'Edit Category';
        document.getElementById('categorySubmitBtn').textContent = 'Save Changes';

        if (c.image_url) {
            document.getElementById('catImagePreview').innerHTML = `<img src="${c.image_url}" alt="Preview">`;
            document.getElementById('catImageName').textContent = 'Current image (click to replace)';
        } else {
            document.getElementById('catImagePreview').innerHTML = 'IMG';
            document.getElementById('catImageName').textContent = 'Click to upload category image';
        }

        openModal('categoryModal');
    };

    window.openAddProductModal = () => {
        document.getElementById('productForm').reset();
        document.getElementById('prodId').value = '';
        document.getElementById('prodActive').checked = true;
        document.getElementById('prodStock').value = 10;
        document.getElementById('prodMinStock').value = 5;
        document.getElementById('productModalTitle').textContent = 'Add Product';
        document.getElementById('productSubmitBtn').textContent = 'Create Product';
        document.getElementById('prodImagePreview').innerHTML = 'IMG';
        document.getElementById('prodImageName').textContent = 'Click to upload product image';
        openModal('productModal');
    };

    window.openEditProductModal = (id) => {
        const p = state.allProducts.find((item) => item.id === id);
        if (!p) return;

        document.getElementById('productForm').reset();
        document.getElementById('prodId').value = p.id;
        document.getElementById('prodCategory').value = p.category_id;
        document.getElementById('prodName').value = p.name;
        document.getElementById('prodPrice').value = Number(p.price).toFixed(2);
        document.getElementById('prodDiscountPrice').value = p.discount_price !== null ? Number(p.discount_price).toFixed(2) : '';
        document.getElementById('prodStock').value = p.stock_qty;
        document.getElementById('prodMinStock').value = p.min_stock_qty ?? 0;
        document.getElementById('prodDesc').value = p.description || '';
        document.getElementById('prodActive').checked = Boolean(p.is_active);

        document.getElementById('productModalTitle').textContent = 'Edit Product';
        document.getElementById('productSubmitBtn').textContent = 'Save Changes';

        if (p.image_url) {
            document.getElementById('prodImagePreview').innerHTML = `<img src="${p.image_url}" alt="Preview">`;
            document.getElementById('prodImageName').textContent = 'Current image (click to replace)';
        } else {
            document.getElementById('prodImagePreview').innerHTML = 'IMG';
            document.getElementById('prodImageName').textContent = 'Click to upload product image';
        }

        openModal('productModal');
    };

    function bindImagePreview(inputId, previewId, nameId, defaultText) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        const nameEl = document.getElementById(nameId);
        if (!input) return;

        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            if (!file) {
                preview.innerHTML = 'IMG';
                nameEl.textContent = defaultText;
                return;
            }
            nameEl.textContent = file.name;
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            };
            reader.readAsDataURL(file);
        });
    }

    bindImagePreview('catImage', 'catImagePreview', 'catImageName', 'Click to upload category image');
    bindImagePreview('prodImage', 'prodImagePreview', 'prodImageName', 'Click to upload product image');

    function renderCustomers(customers) {
        document.getElementById('customersTableBody').innerHTML = customers.length
            ? customers.map((c) => `
                <tr>
                    <td><strong>${c.name}</strong></td>
                    <td>${c.email}</td>
                    <td>${c.phone || '—'}</td>
                    <td>${c.orders_count ?? 0}</td>
                    <td>Rs. ${Number(c.total_spent || 0).toFixed(2)}</td>
                    <td>${c.created_at ? new Date(c.created_at).toLocaleDateString() : '—'}</td>
                    <td>
                        <div class="admin-toolbar">
                            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="viewCustomer(${c.id})">View</button>
                            <button type="button" class="admin-btn admin-btn-danger admin-btn-sm" onclick="deleteCustomer(${c.id})">Delete</button>
                        </div>
                    </td>
                </tr>`).join('')
            : '<tr><td colspan="7">No customers found.</td></tr>';
    }

    window.viewCustomer = async (id) => {
        try {
            const res = await apiFetch(`/api/admin/customers/${id}`);
            const c = res.data;
            document.getElementById('customerModalTitle').textContent = c.name;
            const addressesHtml = (c.addresses || []).length
                ? c.addresses.map((a) => `<div style="padding:8px 10px;border:1px solid #E5E7EB;border-radius:6px;margin-top:6px;">
                    <strong>${a.recipient_name}</strong> (${a.phone})${a.is_default ? ' <span class="admin-badge admin-badge--delivered">Default</span>' : ''}<br>
                    ${a.address_line}, ${a.city} ${a.postal_code}
                </div>`).join('')
                : '<p style="color:#6B7280;margin:4px 0;">No saved addresses.</p>';

            const ordersHtml = (c.orders || []).length
                ? c.orders.map((o) => `<div style="display:flex;justify-content:space-between;padding:8px 10px;border:1px solid #E5E7EB;border-radius:6px;margin-top:6px;">
                    <span><strong>${o.order_number}</strong> &bull; ${o.status}</span>
                    <span>Rs. ${Number(o.total_amount).toFixed(2)}</span>
                </div>`).join('')
                : '<p style="color:#6B7280;margin:4px 0;">No orders placed yet.</p>';

            document.getElementById('customerModalBody').innerHTML = `
                <div>
                    <div><strong>Email:</strong> ${c.email}</div>
                    <div><strong>Phone:</strong> ${c.phone || '—'}</div>
                    <div><strong>Orders:</strong> ${c.orders_count ?? 0} &bull; <strong>Total Spent:</strong> Rs. ${Number(c.total_spent || 0).toFixed(2)}</div>
                </div>
                <div>
                    <strong>Saved Addresses</strong>
                    ${addressesHtml}
                </div>
                <div>
                    <strong>Recent Orders</strong>
                    ${ordersHtml}
                </div>`;
            openModal('customerModal');
        } catch (err) { showToast(err.message); }
    };

    window.deleteCustomer = async (id) => {
        try {
            await apiFetch(`/api/admin/customers/${id}`, { method: 'DELETE' });
            showToast('Customer deleted.');
            loadDashboard();
        } catch (err) { showToast(err.message); }
    };

    document.getElementById('refreshCustomersBtn').addEventListener('click', async () => {
        try {
            const q = document.getElementById('customerSearchFilter').value.trim();
            const res = await apiFetch(`/api/admin/customers?search=${encodeURIComponent(q)}`);
            renderCustomers(res.data || []);
        } catch (err) { showToast(err.message); }
    });

    window.openStatusModal = (id, current) => {
        document.getElementById('statusOrderId').value = id;
        document.getElementById('statusSelect').value = current === 'pending' ? 'confirmed' : current;
        openModal('statusModal');
    };

    window.openDeliveryModal = (id, name, phone) => {
        document.getElementById('deliveryOrderId').value = id;
        document.getElementById('riderName').value = name;
        document.getElementById('riderPhone').value = phone;
        openModal('deliveryModal');
    };

    window.openAdjustModal = (id, name) => {
        document.getElementById('adjustProductId').value = id;
        document.getElementById('adjustModalTitle').textContent = `Adjust Stock: ${name}`;
        openModal('adjustModal');
    };

    window.deleteCategory = async (id) => {
        try {
            await apiFetch(`/api/categories/${id}`, { method: 'DELETE' });
            showToast('Category deleted.');
            loadDashboard();
        } catch (err) { showToast(err.message); }
    };

    window.deleteProduct = async (id) => {
        try {
            await apiFetch(`/api/products/${id}`, { method: 'DELETE' });
            showToast('Product deleted.');
            loadDashboard();
        } catch (err) { showToast(err.message); }
    };

    document.getElementById('adminLoginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const res = await fetch('/api/auth/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    email: document.getElementById('admEmail').value.trim(),
                    password: document.getElementById('admPassword').value,
                }),
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Invalid credentials.');
            if (data.data?.user?.role !== 'admin') throw new Error('This account does not have admin privileges.');

            state.token = data.data.token;
            state.user = data.data.user;
            localStorage.setItem('bsuper_token', state.token);
            localStorage.setItem('bsuper_user', JSON.stringify(state.user));
            closeModal('adminLoginModal');
            loadDashboard();
        } catch (err) { showToast(err.message); }
    });

    document.getElementById('adminLogoutBtn').addEventListener('click', async () => {
        try { if (state.token) await apiFetch('/api/auth/logout', { method: 'POST' }); } catch (_) {}
        localStorage.removeItem('bsuper_token');
        localStorage.removeItem('bsuper_user');
        state.token = '';
        state.user = {};
        openModal('adminLoginModal');
    });

    document.getElementById('refreshOrdersBtn').addEventListener('click', async () => {
        const params = new URLSearchParams({
            search: document.getElementById('orderSearchFilter').value.trim(),
            status: document.getElementById('orderStatusFilter').value,
        });
        const res = await apiFetch(`/api/admin/orders?${params.toString()}`);
        renderOrders(res.data || []);
    });

    document.getElementById('refreshInvBtn').addEventListener('click', async () => {
        const params = new URLSearchParams({
            search: document.getElementById('invSearchFilter').value.trim(),
            filter: document.getElementById('invStatusFilter').value,
        });
        const [invRes, adjRes] = await Promise.all([
            apiFetch(`/api/admin/inventory?${params.toString()}`),
            apiFetch('/api/admin/inventory/adjustments'),
        ]);
        renderInventory(invRes.data?.products || [], adjRes.data || []);
    });

    document.getElementById('statusForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const id = document.getElementById('statusOrderId').value;
            await apiFetch(`/api/admin/orders/${id}/status`, {
                method: 'PATCH',
                body: JSON.stringify({
                    status: document.getElementById('statusSelect').value,
                    note: document.getElementById('statusNote').value.trim() || null,
                }),
            });
            closeModal('statusModal');
            showToast('Order status updated.');
            loadDashboard();
        } catch (err) { showToast(err.message); }
    });

    document.getElementById('deliveryForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const id = document.getElementById('deliveryOrderId').value;
            await apiFetch(`/api/admin/orders/${id}/delivery`, {
                method: 'PATCH',
                body: JSON.stringify({
                    delivery_person_name: document.getElementById('riderName').value.trim(),
                    delivery_person_phone: document.getElementById('riderPhone').value.trim(),
                    status: document.getElementById('deliveryStatus').value,
                }),
            });
            closeModal('deliveryModal');
            showToast('Delivery rider assigned.');
            loadDashboard();
        } catch (err) { showToast(err.message); }
    });

    document.getElementById('adjustForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/api/admin/inventory/adjustments', {
                method: 'POST',
                body: JSON.stringify({
                    product_id: Number(document.getElementById('adjustProductId').value),
                    type: document.getElementById('adjustType').value,
                    quantity_change: Number(document.getElementById('adjustQty').value),
                    reason: document.getElementById('adjustReason').value.trim() || null,
                }),
            });
            closeModal('adjustModal');
            showToast('Stock adjusted.');
            loadDashboard();
        } catch (err) { showToast(err.message); }
    });

    document.getElementById('categoryForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const editId = document.getElementById('catId').value;
            const formData = new FormData();
            formData.append('name', document.getElementById('catName').value.trim());
            const desc = document.getElementById('catDesc').value.trim();
            if (desc) formData.append('description', desc);
            formData.append('is_active', document.getElementById('catActive').checked ? '1' : '0');
            const imageFile = document.getElementById('catImage').files[0];
            if (imageFile) formData.append('image', imageFile);

            if (editId) {
                formData.append('_method', 'PUT');
                await apiFetch(`/api/categories/${editId}`, {
                    method: 'POST',
                    body: formData,
                });
                showToast('Category updated.');
            } else {
                await apiFetch('/api/categories', {
                    method: 'POST',
                    body: formData,
                });
                showToast('Category created.');
            }

            closeModal('categoryModal');
            document.getElementById('categoryForm').reset();
            document.getElementById('catId').value = '';
            document.getElementById('catImagePreview').innerHTML = 'IMG';
            document.getElementById('catImageName').textContent = 'Click to upload category image';
            loadDashboard();
        } catch (err) { showToast(err.message); }
    });

    document.getElementById('productForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const editId = document.getElementById('prodId').value;
            const formData = new FormData();
            formData.append('category_id', document.getElementById('prodCategory').value);
            formData.append('name', document.getElementById('prodName').value.trim());
            formData.append('price', document.getElementById('prodPrice').value);

            const discountPrice = document.getElementById('prodDiscountPrice').value.trim();
            if (discountPrice !== '') {
                formData.append('discount_price', discountPrice);
            }

            formData.append('stock_qty', document.getElementById('prodStock').value);
            formData.append('min_stock_qty', document.getElementById('prodMinStock').value || '0');

            const desc = document.getElementById('prodDesc').value.trim();
            if (desc !== '') {
                formData.append('description', desc);
            }

            formData.append('is_active', document.getElementById('prodActive').checked ? '1' : '0');

            const imageFile = document.getElementById('prodImage').files[0];
            if (imageFile) {
                formData.append('image', imageFile);
            }

            if (editId) {
                formData.append('_method', 'PUT');
                await apiFetch(`/api/products/${editId}`, {
                    method: 'POST',
                    body: formData,
                });
                showToast('Product updated.');
            } else {
                await apiFetch('/api/products', {
                    method: 'POST',
                    body: formData,
                });
                showToast('Product created.');
            }

            closeModal('productModal');
            document.getElementById('productForm').reset();
            document.getElementById('prodId').value = '';
            document.getElementById('prodImagePreview').innerHTML = 'IMG';
            document.getElementById('prodImageName').textContent = 'Click to upload product image';
            loadDashboard();
        } catch (err) { showToast(err.message); }
    });

    loadDashboard();
</script>
</body>
</html>

