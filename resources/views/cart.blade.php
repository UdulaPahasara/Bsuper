@extends('layouts.app')

@section('title', 'Shopping Cart & Checkout — B Super Food City')

@push('styles')
<style>
    .bsuper-cart-page {
        width: 100%;
        background-color: #F8FAFC;
        min-height: calc(100vh - 71px);
    }

    .bsuper-cart-container {
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 32px 24px 56px;
    }

    .bsuper-cart-title {
        margin: 0 0 20px 0;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 28px;
        color: #111827;
    }

    .bsuper-cart-layout {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 24px;
        align-items: start;
    }

    .bsuper-cart-card {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        padding: 20px 24px;
    }

    .bsuper-cart-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 0;
        border-bottom: 1px solid #F3F4F6;
        flex-wrap: wrap;
    }

    .bsuper-cart-item:last-child { border-bottom: none; }

    .bsuper-cart-item-info {
        display: flex;
        align-items: center;
        gap: 14px;
        flex: 1;
        min-width: 200px;
    }

    .bsuper-cart-thumb {
        width: 56px;
        height: 56px;
        object-fit: contain;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        padding: 4px;
        background: #FFFFFF;
    }

    .bsuper-cart-item-name {
        font-weight: 600;
        font-size: 14px;
        color: #111827;
        margin: 0 0 4px 0;
    }

    .bsuper-cart-item-price {
        font-size: 12px;
        color: #6B7280;
        margin: 0;
    }

    .bsuper-qty-controls {
        display: inline-flex;
        align-items: center;
        border: 1px solid #D1D5DB;
        border-radius: 6px;
        overflow: hidden;
    }

    .bsuper-qty-btn {
        width: 30px;
        height: 30px;
        border: none;
        background: #F9FAFB;
        font-weight: 700;
        cursor: pointer;
    }

    .bsuper-qty-val {
        min-width: 34px;
        text-align: center;
        font-size: 13px;
        font-weight: 600;
    }

    .bsuper-remove-btn {
        border: none;
        background: transparent;
        color: #DC2626;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .bsuper-checkout-section {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .bsuper-checkout-heading {
        margin: 0 0 8px 0;
        font-family: 'Montserrat', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: #111827;
    }

    .bsuper-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 12px;
    }

    .bsuper-field label {
        font-size: 12px;
        font-weight: 600;
        color: #374151;
    }

    .bsuper-input, .bsuper-select {
        height: 40px;
        border: 1px solid #D1D5DB;
        border-radius: 6px;
        padding: 0 12px;
        font-size: 13px;
        background: #FFFFFF;
        width: 100%;
    }

    .bsuper-promo-row {
        display: flex;
        gap: 8px;
    }

    .bsuper-btn {
        height: 40px;
        padding: 0 16px;
        border-radius: 6px;
        border: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .bsuper-btn-green {
        background-color: #358C19;
        color: #FFFFFF;
    }

    .bsuper-btn-green:hover { background-color: #2B7314; }

    .bsuper-btn-outline {
        background: #FFFFFF;
        border: 1px solid #D1D5DB;
        color: #374151;
    }

    .bsuper-summary-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: #4B5563;
        margin-bottom: 8px;
    }

    .bsuper-summary-total {
        display: flex;
        justify-content: space-between;
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        border-top: 1px solid #E5E7EB;
        padding-top: 12px;
        margin-top: 8px;
    }

    .bsuper-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(17, 24, 39, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 60;
    }

    .bsuper-modal-backdrop.is-open { display: flex; }

    .bsuper-modal {
        width: 100%;
        max-width: 440px;
        background: #FFFFFF;
        border-radius: 12px;
        padding: 24px;
    }

    @media (max-width: 900px) {
        .bsuper-cart-layout { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="bsuper-cart-page">
    <div class="bsuper-cart-container">
        <h1 class="bsuper-cart-title">Shopping Cart &amp; Checkout</h1>

        <div id="cartAuthPrompt" class="bsuper-cart-card" style="display: none; text-align: center; padding: 48px 20px;">
            <p style="margin: 0 0 16px; font-size: 15px; color: #374151;">Please login to view your cart and place orders.</p>
            <a href="{{ url('/login') }}" class="bsuper-btn bsuper-btn-green" style="display: inline-flex; align-items: center;">Login Now</a>
        </div>

        <div id="cartMainLayout" class="bsuper-cart-layout" style="display: none;">
            <div class="bsuper-cart-card">
                <h2 class="bsuper-checkout-heading">Cart Items</h2>
                <div id="cartItemsList">Loading...</div>
            </div>

            <div class="bsuper-checkout-section">
                <div class="bsuper-cart-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h2 class="bsuper-checkout-heading" style="margin: 0;">Delivery &amp; Payment</h2>
                        <button type="button" class="bsuper-btn bsuper-btn-outline" style="height: 30px; font-size: 11px; padding: 0 10px;" onclick="document.getElementById('addressModal').classList.add('is-open')">+ Add Address</button>
                    </div>

                    <div class="bsuper-field">
                        <label for="checkoutAddress">Delivery Address</label>
                        <select id="checkoutAddress" class="bsuper-select"></select>
                    </div>

                    <div class="bsuper-field">
                        <label for="checkoutSlot">Delivery Slot</label>
                        <select id="checkoutSlot" class="bsuper-select"></select>
                    </div>

                    <div class="bsuper-field">
                        <label for="checkoutPayment">Payment Method</label>
                        <select id="checkoutPayment" class="bsuper-select">
                            <option value="cod">Cash on Delivery</option>
                            <option value="card">Card (DirectPay)</option>
                            <option value="online_banking">Online Banking</option>
                        </select>
                    </div>

                    <div class="bsuper-field">
                        <label for="promoInput">Promo Code</label>
                        <div class="bsuper-promo-row">
                            <input type="text" id="promoInput" class="bsuper-input" placeholder="e.g. WELCOME10">
                            <button type="button" id="applyPromoBtn" class="bsuper-btn bsuper-btn-outline">Apply</button>
                        </div>
                    </div>

                    <div style="margin-top: 16px;">
                        <div class="bsuper-summary-row"><span>Subtotal</span><span id="sumSubtotal">Rs. 0.00</span></div>
                        <div class="bsuper-summary-row"><span>Discount</span><span id="sumDiscount">- Rs. 0.00</span></div>
                        <div class="bsuper-summary-row"><span>Delivery Fee</span><span id="sumDelivery">Rs. 0.00</span></div>
                        <div class="bsuper-summary-total"><span>Total</span><span id="sumTotal">Rs. 0.00</span></div>
                    </div>

                    <button type="button" id="placeOrderBtn" class="bsuper-btn bsuper-btn-green" style="width: 100%; margin-top: 16px; height: 46px;">
                        Place Order
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Add Address Modal --}}
<div id="addressModal" class="bsuper-modal-backdrop">
    <div class="bsuper-modal">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
            <h3 style="margin: 0; font-size: 16px; font-weight: 700;">Add Delivery Address</h3>
            <button type="button" class="bsuper-btn bsuper-btn-outline" style="height: 30px; padding: 0 10px;" onclick="document.getElementById('addressModal').classList.remove('is-open')">Close</button>
        </div>
        <form id="addAddressForm">
            <div class="bsuper-field"><label>Recipient Name</label><input type="text" id="addrName" class="bsuper-input" required></div>
            <div class="bsuper-field"><label>Phone</label><input type="text" id="addrPhone" class="bsuper-input" required></div>
            <div class="bsuper-field"><label>Address Line</label><input type="text" id="addrLine" class="bsuper-input" required></div>
            <div class="bsuper-field"><label>City</label><input type="text" id="addrCity" class="bsuper-input" required></div>
            <div class="bsuper-field"><label>Postal Code</label><input type="text" id="addrPostal" class="bsuper-input" required></div>
            <button type="submit" class="bsuper-btn bsuper-btn-green" style="width: 100%;">Save Address</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        let appliedPromoCode = '';

        async function loadCartPage() {
            if (!window.BSuper.getToken()) {
                document.getElementById('cartAuthPrompt').style.display = 'block';
                document.getElementById('cartMainLayout').style.display = 'none';
                return;
            }

            document.getElementById('cartAuthPrompt').style.display = 'none';
            document.getElementById('cartMainLayout').style.display = 'grid';

            try {
                const [cartRes, addrRes, slotsRes] = await Promise.all([
                    window.BSuper.api('/api/cart'),
                    window.BSuper.api('/api/addresses'),
                    window.BSuper.api('/api/delivery-slots'),
                ]);

                renderCart(cartRes.data);
                renderAddresses(addrRes.data || []);
                renderSlots(slotsRes.data || []);
            } catch (err) {
                window.BSuper.toast(err.message || 'Failed to load cart.');
            }
        }

        function renderCart(cart) {
            const items = cart?.items || [];
            const list = document.getElementById('cartItemsList');
            if (!items.length) {
                list.innerHTML = '<p style="color:#6B7280;font-size:13px;">Your cart is empty. <a href="{{ url('/products') }}" style="color:#358C19;font-weight:600;">Browse groceries</a>.</p>';
            } else {
                list.innerHTML = items.map((item) => `
                    <div class="bsuper-cart-item">
                        <div class="bsuper-cart-item-info">
                            <img src="${item.product?.image_url || '{{ asset('image/Product/MAGGI Coconut Milk Powder BIB, 300g.webp') }}'}" alt="" class="bsuper-cart-thumb">
                            <div>
                                <p class="bsuper-cart-item-name">${item.product?.name || 'Product'}</p>
                                <p class="bsuper-cart-item-price">Rs. ${item.effective_price} &times; ${item.quantity} = <strong>Rs. ${item.item_total}</strong></p>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="bsuper-qty-controls">
                                <button type="button" class="bsuper-qty-btn" onclick="updateCartQty(${item.id}, ${item.quantity - 1})">-</button>
                                <span class="bsuper-qty-val">${item.quantity}</span>
                                <button type="button" class="bsuper-qty-btn" onclick="updateCartQty(${item.id}, ${item.quantity + 1})">+</button>
                            </div>
                            <button type="button" class="bsuper-remove-btn" onclick="removeCartItem(${item.id})">Remove</button>
                        </div>
                    </div>
                `).join('');
            }

            const s = cart?.summary || {};
            document.getElementById('sumSubtotal').textContent = `Rs. ${s.subtotal || '0.00'}`;
            document.getElementById('sumDiscount').textContent = `- Rs. ${s.discount_total || '0.00'}`;
            document.getElementById('sumDelivery').textContent = `Rs. ${s.delivery_charge || '0.00'}`;
            document.getElementById('sumTotal').textContent = `Rs. ${s.total || '0.00'}`;
        }

        function renderAddresses(addresses) {
            const sel = document.getElementById('checkoutAddress');
            sel.innerHTML = addresses.length
                ? addresses.map((a) => `<option value="${a.id}" ${a.is_default ? 'selected' : ''}>${a.recipient_name} — ${a.address_line}, ${a.city}</option>`).join('')
                : '<option value="">No saved address — click + Add Address</option>';
        }

        function renderSlots(slots) {
            const sel = document.getElementById('checkoutSlot');
            sel.innerHTML = slots.length
                ? slots.map((s) => `<option value="${s.id}">${s.date} (${s.start_time.slice(0, 5)} - ${s.end_time.slice(0, 5)})</option>`).join('')
                : '<option value="">Standard Next-Day Delivery</option>';
        }

        window.updateCartQty = async (itemId, qty) => {
            if (qty < 1) return window.removeCartItem(itemId);
            try {
                const res = await window.BSuper.api(`/api/cart/items/${itemId}`, {
                    method: 'PATCH',
                    body: JSON.stringify({ quantity: qty }),
                });
                renderCart(res.data);
                window.BSuper.refreshCartBadge();
            } catch (err) { window.BSuper.toast(err.message); }
        };

        window.removeCartItem = async (itemId) => {
            try {
                const res = await window.BSuper.api(`/api/cart/items/${itemId}`, { method: 'DELETE' });
                renderCart(res.data);
                window.BSuper.refreshCartBadge();
            } catch (err) { window.BSuper.toast(err.message); }
        };

        document.getElementById('applyPromoBtn').addEventListener('click', async () => {
            const code = document.getElementById('promoInput').value.trim();
            if (!code) return;
            try {
                const res = await window.BSuper.api('/api/checkout/apply-promo', {
                    method: 'POST',
                    body: JSON.stringify({ promo_code: code }),
                });
                appliedPromoCode = res.data.promo_code;
                document.getElementById('sumDiscount').textContent = `- Rs. ${res.data.discount_amount}`;
                document.getElementById('sumDelivery').textContent = `Rs. ${res.data.delivery_fee}`;
                document.getElementById('sumTotal').textContent = `Rs. ${res.data.grand_total}`;
                window.BSuper.toast(`Promo ${appliedPromoCode} applied!`);
            } catch (err) { window.BSuper.toast(err.message); }
        });

        document.getElementById('addAddressForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            try {
                await window.BSuper.api('/api/addresses', {
                    method: 'POST',
                    body: JSON.stringify({
                        recipient_name: document.getElementById('addrName').value.trim(),
                        phone: document.getElementById('addrPhone').value.trim(),
                        address_line: document.getElementById('addrLine').value.trim(),
                        city: document.getElementById('addrCity').value.trim(),
                        postal_code: document.getElementById('addrPostal').value.trim(),
                        is_default: true,
                    }),
                });
                document.getElementById('addressModal').classList.remove('is-open');
                document.getElementById('addAddressForm').reset();
                const addrRes = await window.BSuper.api('/api/addresses');
                renderAddresses(addrRes.data || []);
                window.BSuper.toast('Address saved!');
            } catch (err) { window.BSuper.toast(err.message); }
        });

        document.getElementById('placeOrderBtn').addEventListener('click', async () => {
            const addressId = document.getElementById('checkoutAddress').value;
            if (!addressId) {
                window.BSuper.toast('Please add/select a delivery address.');
                return;
            }
            const slotId = document.getElementById('checkoutSlot').value;
            try {
                await window.BSuper.api('/api/checkout', {
                    method: 'POST',
                    body: JSON.stringify({
                        address_id: Number(addressId),
                        delivery_slot_id: slotId ? Number(slotId) : null,
                        promo_code: appliedPromoCode || null,
                        payment_method: document.getElementById('checkoutPayment').value,
                    }),
                });
                window.BSuper.refreshCartBadge();
                window.BSuper.toast('Order placed successfully!');
                setTimeout(() => { window.location.href = '{{ url('/orders') }}'; }, 800);
            } catch (err) { window.BSuper.toast(err.message); }
        });

        document.addEventListener('DOMContentLoaded', loadCartPage);
    })();
</script>
@endpush

