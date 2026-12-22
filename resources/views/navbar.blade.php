<style>
    .bsuper-navbar-wrapper {
        width: 100%;
        background-color: #DC0D15;
        color: #FFFFFF;
    }

    .bsuper-navbar {
        width: 100%;
        max-width: 1440px;
        height: 71px;
        margin: 0 auto;
        padding: 0 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .bsuper-navbar-left {
        display: flex;
        align-items: center;
        gap: 36px;
        flex-shrink: 0;
    }

    .bsuper-logo-link {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }

    .bsuper-logo {
        width: 232px;
        height: 71px;
        object-fit: contain;
        display: block;
        margin-left: -32px;
    }

    .bsuper-nav-links {
        display: flex;
        align-items: center;
        gap: 34px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .bsuper-nav-link {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 14px;
        line-height: 100%;
        letter-spacing: 0;
        color: #FFFFFF;
        white-space: nowrap;
        transition: opacity 0.15s ease;
    }

    .bsuper-nav-link:hover {
        opacity: 0.85;
    }

    .bsuper-search-wrap {
        position: relative;
        width: 384px;
        max-width: 100%;
        flex-shrink: 1;
    }

    .bsuper-search-form {
        width: 100%;
        height: 39px;
        border-radius: 24px;
        background: #FFFFFF;
        display: flex;
        align-items: center;
        padding: 3px 4px 3px 16px;
    }

    .bsuper-search-suggestions {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.16);
        z-index: 1000;
        display: none;
        overflow: hidden;
        max-height: 360px;
        overflow-y: auto;
    }

    .bsuper-search-suggestions.is-open {
        display: block;
    }

    .bsuper-suggest-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px;
        color: #111827;
        border-bottom: 1px solid #F3F4F6;
        cursor: pointer;
        transition: background-color 0.12s ease;
    }

    .bsuper-suggest-item:last-child {
        border-bottom: none;
    }

    .bsuper-suggest-item:hover {
        background-color: #F9FAFB;
    }

    .bsuper-suggest-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        flex: 1;
    }

    .bsuper-suggest-thumb {
        width: 34px;
        height: 34px;
        border-radius: 6px;
        border: 1px solid #E5E7EB;
        object-fit: contain;
        background: #FFFFFF;
        flex-shrink: 0;
    }

    .bsuper-suggest-name {
        font-size: 13px;
        font-weight: 600;
        color: #111827;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .bsuper-suggest-cat {
        font-size: 11px;
        color: #6B7280;
    }

    .bsuper-suggest-price {
        font-size: 12px;
        font-weight: 700;
        color: #358C19;
        white-space: nowrap;
    }

    .bsuper-suggest-empty {
        padding: 12px 14px;
        font-size: 12px;
        color: #6B7280;
        text-align: center;
    }

    .bsuper-search-input {
        flex: 1;
        min-width: 0;
        border: none;
        background: transparent;
        font-family: 'Montserrat', sans-serif;
        font-size: 13px;
        color: #222222;
        outline: none;
    }

    .bsuper-search-input::placeholder {
        color: #888888;
    }

    .bsuper-search-btn {
        width: 73px;
        height: 32px;
        border-radius: 24px;
        background: rgba(53, 140, 25, 1);
        color: #FFFFFF;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 12px;
        line-height: 100%;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.15s ease;
    }

    .bsuper-search-btn:hover {
        background: rgba(44, 120, 20, 1);
    }

    .bsuper-navbar-actions {
        display: flex;
        align-items: center;
        gap: 24px;
        flex-shrink: 0;
    }

    .bsuper-cart-link {
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .bsuper-cart-badge {
        position: absolute;
        top: -7px;
        right: -9px;
        min-width: 17px;
        height: 17px;
        padding: 0 4px;
        border-radius: 999px;
        background-color: #358C19;
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 700;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .bsuper-user-menu {
        display: none;
        align-items: center;
        gap: 10px;
        color: #FFFFFF;
        font-family: 'Montserrat', sans-serif;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .bsuper-logout-link {
        border: 1px solid rgba(255, 255, 255, 0.5);
        background: transparent;
        color: #FFFFFF;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .bsuper-logout-link:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .bsuper-cart-icon {
        width: 19px;
        height: 19.36px;
        object-fit: contain;
        display: block;
    }

    .bsuper-auth-link {
        min-width: 132px;
        height: 17px;
        display: flex;
        align-items: center;
        gap: 7px;
        color: #FFFFFF;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 14px;
        line-height: 100%;
        white-space: nowrap;
        transition: opacity 0.15s ease;
    }

    .bsuper-auth-link:hover {
        opacity: 0.85;
    }

    .bsuper-user-icon {
        width: 16px;
        height: 16px;
        object-fit: contain;
        display: block;
    }

    .bsuper-hamburger {
        display: none;
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 6px;
        color: #FFFFFF;
        padding: 6px 8px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
    }

    .bsuper-mobile-menu {
        display: none;
        background-color: #C50B12;
        padding: 16px 20px 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
    }

    .bsuper-mobile-menu.is-open {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .bsuper-mobile-links {
        display: flex;
        flex-direction: column;
        gap: 12px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .bsuper-mobile-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 8px;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
    }

    @media (max-width: 1120px) {
        .bsuper-navbar {
            padding: 0 20px;
            gap: 16px;
        }

        .bsuper-logo {
            width: 180px;
        }

        .bsuper-nav-links {
            gap: 20px;
        }

        .bsuper-search-wrap {
            width: 280px;
        }
    }

    @media (min-width: 961px) {
        .bsuper-mobile-menu,
        .bsuper-mobile-menu.is-open {
            display: none;
        }
    }

    @media (max-width: 960px) {
        .bsuper-nav-links,
        .bsuper-navbar > .bsuper-search-wrap,
        .bsuper-navbar-actions {
            display: none;
        }

        .bsuper-hamburger {
            display: inline-flex;
        }
    }
</style>

@php
    $isAuthPage = request()->is('login', 'signup');
@endphp

<header class="bsuper-navbar-wrapper">
    <nav class="bsuper-navbar" aria-label="Main Navigation">
        <div class="bsuper-navbar-left">
            <a href="{{ url('/') }}" class="bsuper-logo-link">
                <img
                    src="{{ asset('image/logo/logo.webp') }}"
                    alt="B Super Food City"
                    class="bsuper-logo"
                >
            </a>

            @unless ($isAuthPage)
                <ul class="bsuper-nav-links">
                    <li><a href="{{ url('/') }}" class="bsuper-nav-link">Home</a></li>
                    <li><a href="{{ url('/products') }}" class="bsuper-nav-link">Products</a></li>
                    <li><a href="{{ url('/orders') }}" class="bsuper-nav-link">My Orders</a></li>
                </ul>
            @endunless
        </div>

        @unless ($isAuthPage)
            <div class="bsuper-search-wrap">
                <form action="{{ url('/products') }}" method="GET" class="bsuper-search-form" role="search">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search items..."
                        class="bsuper-search-input js-live-search-input"
                        autocomplete="off"
                        aria-label="Search items"
                    >
                    <button type="submit" class="bsuper-search-btn">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <span>Search</span>
                    </button>
                </form>
                <div class="bsuper-search-suggestions js-search-suggestions"></div>
            </div>

            <div class="bsuper-navbar-actions">
                <a href="{{ url('/cart') }}" class="bsuper-cart-link" aria-label="Shopping Cart">
                    <img
                        src="{{ asset('image/Nav icon/Group 3.png') }}"
                        alt="Cart"
                        class="bsuper-cart-icon"
                    >
                    <span class="bsuper-cart-badge js-nav-cart-count">0</span>
                </a>

                <a href="{{ url('/signup') }}" class="bsuper-auth-link js-nav-auth-guest">
                    <img
                        src="{{ asset('image/Nav icon/bx_user.png') }}"
                        alt=""
                        class="bsuper-user-icon"
                        aria-hidden="true"
                    >
                    <span>Sign Up / Login</span>
                </a>

                <div class="bsuper-user-menu js-nav-auth-user">
                    <span>Hi, <span class="js-nav-user-name">User</span></span>
                    <button type="button" class="bsuper-logout-link" onclick="window.BSuper.logout()">Logout</button>
                </div>
            </div>

            <button
                type="button"
                class="bsuper-hamburger"
                aria-label="Toggle navigation menu"
                aria-expanded="false"
                aria-controls="bsuperMobileMenu"
                onclick="const m = document.getElementById('bsuperMobileMenu'); const open = m.classList.toggle('is-open'); this.setAttribute('aria-expanded', String(open));"
            >
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        @endunless
    </nav>

    @unless ($isAuthPage)
        <div id="bsuperMobileMenu" class="bsuper-mobile-menu">
            <div class="bsuper-search-wrap" style="width: 100%;">
                <form action="{{ url('/products') }}" method="GET" class="bsuper-search-form" style="width: 100%;" role="search">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search items..."
                        class="bsuper-search-input js-live-search-input"
                        autocomplete="off"
                        aria-label="Search items"
                    >
                    <button type="submit" class="bsuper-search-btn">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <span>Search</span>
                    </button>
                </form>
                <div class="bsuper-search-suggestions js-search-suggestions"></div>
            </div>

            <ul class="bsuper-mobile-links">
                <li><a href="{{ url('/') }}" class="bsuper-nav-link">Home</a></li>
                <li><a href="{{ url('/products') }}" class="bsuper-nav-link">Products</a></li>
                <li><a href="{{ url('/orders') }}" class="bsuper-nav-link">My Orders</a></li>
            </ul>

            <div class="bsuper-mobile-actions">
                <a href="{{ url('/cart') }}" class="bsuper-cart-link" aria-label="Shopping Cart">
                    <img
                        src="{{ asset('image/Nav icon/Group 3.png') }}"
                        alt="Cart"
                        class="bsuper-cart-icon"
                    >
                    <span class="bsuper-cart-badge js-nav-cart-count">0</span>
                </a>

                <a href="{{ url('/signup') }}" class="bsuper-auth-link js-nav-auth-guest">
                    <img
                        src="{{ asset('image/Nav icon/bx_user.png') }}"
                        alt=""
                        class="bsuper-user-icon"
                        aria-hidden="true"
                    >
                    <span>Sign Up / Login</span>
                </a>

                <div class="bsuper-user-menu js-nav-auth-user">
                    <span>Hi, <span class="js-nav-user-name">User</span></span>
                    <button type="button" class="bsuper-logout-link" onclick="window.BSuper.logout()">Logout</button>
                </div>
            </div>
        </div>
    @endunless
</header>

<script>
    window.addEventListener('resize', function () {
        if (window.innerWidth > 960) {
            const mobileMenu = document.getElementById('bsuperMobileMenu');
            const toggleBtn = document.querySelector('.bsuper-hamburger');
            if (mobileMenu && mobileMenu.classList.contains('is-open')) {
                mobileMenu.classList.remove('is-open');
                if (toggleBtn) {
                    toggleBtn.setAttribute('aria-expanded', 'false');
                }
            }
        }
    });

    (function () {
        const wraps = document.querySelectorAll('.bsuper-search-wrap');
        wraps.forEach((wrap) => {
            const input = wrap.querySelector('.js-live-search-input');
            const box = wrap.querySelector('.js-search-suggestions');
            if (!input || !box) return;

            let timer = null;

            input.addEventListener('input', () => {
                const q = input.value.trim();
                clearTimeout(timer);

                if (q.length < 2) {
                    box.classList.remove('is-open');
                    box.innerHTML = '';
                    return;
                }

                timer = setTimeout(async () => {
                    try {
                        const res = await fetch(`/api/products?search=${encodeURIComponent(q)}&limit=8`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        const data = await res.json();
                        const items = data.data || [];

                        if (!items.length) {
                            box.innerHTML = '<div class="bsuper-suggest-empty">No matching products found.</div>';
                            box.classList.add('is-open');
                            return;
                        }

                        box.innerHTML = items.map((p) => {
                            const effectivePrice = Number(p.discount_price ?? p.price).toFixed(2);
                            const imgHtml = p.image_url
                                ? `<img src="${p.image_url}" alt="" class="bsuper-suggest-thumb" onerror="this.style.display='none'">`
                                : '';
                            return `
                                <a href="/products?search=${encodeURIComponent(p.name)}" class="bsuper-suggest-item">
                                    <div class="bsuper-suggest-left">
                                        ${imgHtml}
                                        <div style="min-width:0;">
                                            <div class="bsuper-suggest-name">${p.name}</div>
                                            <div class="bsuper-suggest-cat">${p.category?.name || ''}</div>
                                        </div>
                                    </div>
                                    <span class="bsuper-suggest-price">Rs. ${effectivePrice}</span>
                                </a>
                            `;
                        }).join('');
                        box.classList.add('is-open');
                    } catch (_) {
                        box.classList.remove('is-open');
                    }
                }, 220);
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    box.classList.remove('is-open');
                }
            });

            document.addEventListener('click', (e) => {
                if (!wrap.contains(e.target)) {
                    box.classList.remove('is-open');
                }
            });
        });
    })();
</script>

