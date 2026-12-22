<style>
    .bsuper-footer-wrapper {
        width: 100%;
        background-color: rgba(254, 140, 8, 1);
        color: #FFFFFF;
    }

    .bsuper-footer {
        width: 100%;
        max-width: 1440px;
        min-height: 421px;
        margin: 0 auto;
        padding: 48px 88px 28px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 32px;
    }

    .bsuper-footer-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 48px;
        flex-wrap: wrap;
    }

    .bsuper-footer-brand {
        max-width: 349px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .bsuper-footer-logo {
        width: 243px;
        height: 220px;
        object-fit: contain;
        display: block;
    }

    .bsuper-footer-tagline {
        width: 100%;
        max-width: 334px;
        margin: 0;
        padding-left: 8px;
        font-family: 'Montserrat', sans-serif;
        font-weight: 400;
        font-size: 15px;
        line-height: 24px;
        letter-spacing: 0;
        color: rgba(255, 255, 255, 0.92);
    }

    .bsuper-footer-columns {
        display: flex;
        align-items: flex-start;
        gap: 32px;
        flex-wrap: wrap;
        padding-top: 12px;
    }

    .bsuper-footer-col-quick {
        min-width: 140px;
    }

    .bsuper-footer-col-wide {
        min-width: 224px;
    }

    .bsuper-footer-heading {
        margin: 0 0 12px 0;
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 18px;
        line-height: 100%;
        letter-spacing: 0;
        color: #FFFFFF;
    }

    .bsuper-footer-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .bsuper-footer-link {
        display: inline-block;
        font-family: 'Inter', sans-serif;
        font-weight: 400;
        font-size: 16px;
        line-height: 36px;
        letter-spacing: 0;
        color: rgba(255, 255, 255, 0.85);
        transition: color 0.15s ease;
    }

    .bsuper-footer-link:hover {
        color: #FFFFFF;
    }

    .bsuper-footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.25);
        padding-top: 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        text-align: center;
    }

    .bsuper-footer-payments {
        margin: 0;
        font-family: 'Montserrat', sans-serif;
        font-size: 13px;
        font-weight: 500;
        color: #1F1F1F;
    }

    .bsuper-footer-copyright {
        margin: 0;
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 400;
        color: rgba(255, 255, 255, 0.88);
    }

    @media (max-width: 1120px) {
        .bsuper-footer {
            padding: 40px 32px 24px;
        }

        .bsuper-footer-columns {
            gap: 24px;
        }

        .bsuper-footer-col-wide {
            min-width: 180px;
        }
    }

    @media (max-width: 640px) {
        .bsuper-footer {
            padding: 32px 20px 24px;
        }

        .bsuper-footer-top {
            gap: 28px;
        }

        .bsuper-footer-tagline {
            padding-left: 0;
            font-size: 14px;
        }

        .bsuper-footer-columns {
            width: 100%;
            flex-direction: column;
            gap: 24px;
            padding-top: 0;
        }

        .bsuper-footer-col-quick,
        .bsuper-footer-col-wide {
            min-width: 100%;
        }
    }
</style>

<footer class="bsuper-footer-wrapper">
    <div class="bsuper-footer">
        <div class="bsuper-footer-top">
            <div class="bsuper-footer-brand">
                <a href="{{ url('/') }}" aria-label="B Super Food City Home">
                    <img
                        src="{{ asset('image/footer/footer.png') }}"
                        alt="B Super Food City"
                        class="bsuper-footer-logo"
                    >
                </a>
                <p class="bsuper-footer-tagline">
                    Your trusted Sri Lankan neighborhood supermarket offering farm-fresh produce, quality groceries, and reliable doorstep delivery.
                </p>
            </div>

            <div class="bsuper-footer-columns">
                <div class="bsuper-footer-col-quick">
                    <h3 class="bsuper-footer-heading">Quick Links</h3>
                    <ul class="bsuper-footer-list">
                        <li><a href="{{ url('/') }}" class="bsuper-footer-link">Home</a></li>
                        <li><a href="{{ url('/products') }}" class="bsuper-footer-link">Products</a></li>
                        <li><a href="{{ url('/orders') }}" class="bsuper-footer-link">My Orders</a></li>
                    </ul>
                </div>

                <div class="bsuper-footer-col-wide">
                    <h3 class="bsuper-footer-heading">Top Categories</h3>
                    <ul class="bsuper-footer-list">
                        <li><a href="{{ url('/products?category=fruits-vegetables') }}" class="bsuper-footer-link">Fruits &amp; Vegetables</a></li>
                        <li><a href="{{ url('/products?category=dairy-eggs') }}" class="bsuper-footer-link">Dairy</a></li>
                        <li><a href="{{ url('/products?category=bakery') }}" class="bsuper-footer-link">Bakery</a></li>
                        <li><a href="{{ url('/products?category=beverages') }}" class="bsuper-footer-link">Beverages</a></li>
                        <li><a href="{{ url('/products?category=grocery-essentials') }}" class="bsuper-footer-link">Grocery Essentials</a></li>
                        <li><a href="{{ url('/products?category=household') }}" class="bsuper-footer-link">Household</a></li>
                    </ul>
                </div>

                <div class="bsuper-footer-col-wide">
                    <h3 class="bsuper-footer-heading">Customer Care</h3>
                    <ul class="bsuper-footer-list">
                        <li><a href="{{ url('/help') }}" class="bsuper-footer-link">Help Center</a></li>
                        <li><a href="{{ url('/contact') }}" class="bsuper-footer-link">Contact Us</a></li>
                        <li><a href="{{ url('/delivery-info') }}" class="bsuper-footer-link">Delivery Info</a></li>
                        <li><a href="{{ url('/returns') }}" class="bsuper-footer-link">Returns &amp; Refunds</a></li>
                        <li><a href="{{ url('/privacy-policy') }}" class="bsuper-footer-link">Privacy Policy</a></li>
                        <li><a href="{{ url('/terms') }}" class="bsuper-footer-link">Terms &amp; Conditions</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="bsuper-footer-bottom">
            <p class="bsuper-footer-payments">
                Payments: DirectPay &nbsp;|&nbsp; Card &nbsp;|&nbsp; Online Banking &nbsp;|&nbsp; Cash on Delivery
            </p>
            <p class="bsuper-footer-copyright">
                &copy; {{ date('Y') }} B Super Food City. All rights reserved.
            </p>
        </div>
    </div>
</footer>
