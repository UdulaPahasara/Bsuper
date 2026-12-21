<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'B Super Food City')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Montserrat', sans-serif;
            background-color: #FFFFFF;
            color: #222222;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select {
            font-family: 'Montserrat', sans-serif;
        }

        /* Shared Reusable Product Card */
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

        .bsuper-global-toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background-color: #111827;
            color: #FFFFFF;
            padding: 12px 18px;
            border-radius: 8px;
            font-family: 'Montserrat', sans-serif;
            font-size: 13px;
            font-weight: 500;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            display: none;
            z-index: 9999;
        }

        .bsuper-global-toast.is-visible {
            display: block;
        }
    </style>

    @stack('styles')
</head>
<body>
    @include('navbar')

    <main>
        @yield('content')
    </main>

    @include('footer')

    <div id="bsuperGlobalToast" class="bsuper-global-toast" role="status" aria-live="polite"></div>

    <script>
        window.BSuper = {
            getToken() {
                return localStorage.getItem('bsuper_token') || '';
            },
            getUser() {
                try {
                    return JSON.parse(localStorage.getItem('bsuper_user') || 'null');
                } catch (_) {
                    return null;
                }
            },
            toast(message) {
                const el = document.getElementById('bsuperGlobalToast');
                if (!el) return;
                el.textContent = message;
                el.classList.add('is-visible');
                clearTimeout(window.__bsuperToastTimer);
                window.__bsuperToastTimer = setTimeout(() => el.classList.remove('is-visible'), 3000);
            },
            async api(url, options = {}) {
                const token = this.getToken();
                const headers = {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    ...(options.headers || {}),
                };
                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }
                const res = await fetch(url, { ...options, headers });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const err = new Error(data.message || 'Request failed.');
                    err.status = res.status;
                    err.data = data;
                    throw err;
                }
                return data;
            },
            async refreshCartBadge() {
                const badges = document.querySelectorAll('.js-nav-cart-count');
                if (!this.getToken()) {
                    badges.forEach((b) => { b.textContent = '0'; b.style.display = 'none'; });
                    return;
                }
                try {
                    const res = await this.api('/api/cart');
                    const items = res.data?.items || [];
                    const count = items.reduce((sum, item) => sum + Number(item.quantity || 0), 0);
                    badges.forEach((b) => {
                        b.textContent = String(count);
                        b.style.display = count > 0 ? 'inline-flex' : 'none';
                    });
                } catch (_) {
                    badges.forEach((b) => { b.style.display = 'none'; });
                }
            },
            syncNavbarAuth() {
                const user = this.getUser();
                const token = this.getToken();
                const isLoggedIn = Boolean(token && user && user.name);

                document.querySelectorAll('.js-nav-auth-guest').forEach((el) => {
                    el.style.display = isLoggedIn ? 'none' : 'flex';
                });
                document.querySelectorAll('.js-nav-auth-user').forEach((el) => {
                    el.style.display = isLoggedIn ? 'flex' : 'none';
                });
                if (isLoggedIn) {
                    document.querySelectorAll('.js-nav-user-name').forEach((el) => {
                        el.textContent = user.name.split(' ')[0];
                    });
                }
            },
            async logout() {
                try {
                    if (this.getToken()) {
                        await this.api('/api/auth/logout', { method: 'POST' });
                    }
                } catch (_) {}
                localStorage.removeItem('bsuper_token');
                localStorage.removeItem('bsuper_user');
                this.syncNavbarAuth();
                this.refreshCartBadge();
                window.location.href = '{{ url('/') }}';
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            window.BSuper.syncNavbarAuth();
            window.BSuper.refreshCartBadge();

            document.addEventListener('click', async (e) => {
                const addBtn = e.target.closest('.bsuper-product-add-btn[data-product-id]');
                if (!addBtn) return;

                if (!window.BSuper.getToken()) {
                    window.BSuper.toast('Please login to add items to your cart.');
                    setTimeout(() => { window.location.href = '{{ url('/login') }}'; }, 700);
                    return;
                }

                const productId = Number(addBtn.dataset.productId);
                const originalText = addBtn.textContent.trim();
                addBtn.disabled = true;
                addBtn.textContent = 'Adding...';

                try {
                    await window.BSuper.api('/api/cart/items', {
                        method: 'POST',
                        body: JSON.stringify({ product_id: productId, quantity: 1 }),
                    });
                    await window.BSuper.refreshCartBadge();
                    window.BSuper.toast('Added to cart!');
                } catch (err) {
                    window.BSuper.toast(err.message || 'Could not add item to cart.');
                } finally {
                    addBtn.disabled = false;
                    addBtn.textContent = originalText;
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>

