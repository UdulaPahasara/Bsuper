@extends('layouts.app')

@section('title', 'Sign Up — B Super Food City')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@500&display=swap" rel="stylesheet">
<style>
    .bsuper-signup-page {
        width: 100%;
        min-height: calc(100vh - 71px);
        background-color: #E5E5E5;
        padding: 28px 20px 64px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .bsuper-signup-breadcrumb-wrap {
        width: 100%;
        max-width: 1248px;
        margin-bottom: 24px;
    }

    .bsuper-signup-breadcrumb {
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #666666;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .bsuper-signup-breadcrumb a:hover {
        color: #DC0D15;
    }

    .bsuper-signup-card {
        width: 100%;
        max-width: 631px;
        background-color: #FFFFFF;
        border: 1px solid #E2E2E2;
        border-radius: 12px;
        padding: 44px 49px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .bsuper-signup-title {
        min-width: 306px;
        min-height: 39px;
        margin: 0 0 8px 0;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 32px;
        line-height: 100%;
        letter-spacing: 0;
        text-align: center;
        color: #111111;
    }

    .bsuper-signup-subtitle {
        max-width: 439px;
        min-height: 33px;
        margin: 0;
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 14px;
        line-height: 140%;
        letter-spacing: 0;
        text-align: center;
        color: #666666;
    }

    .bsuper-signup-login-link {
        max-width: 266px;
        min-height: 33px;
        margin: 4px 0 20px 0;
        font-family: 'Roboto Mono', monospace;
        font-weight: 500;
        font-size: 14px;
        line-height: 140%;
        letter-spacing: 0;
        text-align: center;
        color: #777777;
    }

    .bsuper-signup-login-link a {
        color: rgba(53, 140, 25, 1);
        font-weight: 600;
    }

    .bsuper-signup-form {
        width: 100%;
        max-width: 532px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .bsuper-signup-field {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .bsuper-signup-label {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 14px;
        line-height: 19px;
        color: #222222;
    }

    .bsuper-signup-input-box {
        width: 100%;
        max-width: 532px;
        height: 51px;
        border: 1px solid #D9D9D9;
        border-radius: 6px;
        background-color: #FFFFFF;
        padding: 0 14px 0 17px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: border-color 0.15s ease;
    }

    .bsuper-signup-input-box:focus-within {
        border-color: rgba(53, 140, 25, 1);
    }

    .bsuper-signup-icon {
        width: 24px;
        height: 24px;
        color: #888888;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .bsuper-country-prefix {
        min-width: 61px;
        height: 21px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding-right: 12px;
        border-right: 1px solid #E5E7EB;
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 14px;
        color: #222222;
        flex-shrink: 0;
    }

    .bsuper-lk-flag {
        width: 22px;
        height: 14px;
        border-radius: 2px;
        object-fit: cover;
        display: block;
    }

    .bsuper-signup-control {
        flex: 1;
        min-width: 0;
        border: none;
        outline: none;
        background: transparent;
        font-family: 'Montserrat', sans-serif;
        font-size: 14px;
        color: #222222;
    }

    .bsuper-signup-control::placeholder {
        color: #B5B5B5;
    }

    .bsuper-password-hint {
        margin: 2px 0 0 0;
        font-size: 10px;
        color: #888888;
    }

    .bsuper-eye-toggle {
        border: none;
        background: transparent;
        padding: 4px;
        color: #777777;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .bsuper-terms-row {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 2px;
    }

    .bsuper-terms-checkbox {
        width: 15px;
        height: 15px;
        border-radius: 3px;
        accent-color: rgba(53, 140, 25, 1);
        cursor: pointer;
        margin: 0;
        flex-shrink: 0;
    }

    .bsuper-terms-text {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 13px;
        line-height: 130%;
        color: #333333;
    }

    .bsuper-terms-text a {
        color: rgba(53, 140, 25, 1);
    }

    .bsuper-create-btn {
        width: 100%;
        max-width: 532px;
        height: 51px;
        border-radius: 6px;
        border: none;
        padding: 10px;
        gap: 10px;
        background-color: rgba(53, 140, 25, 1);
        color: #FFFFFF;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease;
    }

    .bsuper-create-btn:hover {
        background-color: rgba(44, 120, 20, 1);
    }

    .bsuper-divider-row {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 6px 0 2px;
    }

    .bsuper-divider-line {
        flex: 1;
        height: 1px;
        background-color: #E5E7EB;
    }

    .bsuper-divider-text {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 12px;
        line-height: 15px;
        color: #888888;
        white-space: nowrap;
    }

    .bsuper-google-btn {
        width: 100%;
        max-width: 532px;
        height: 46px;
        border: 1px solid #E2E2E2;
        border-radius: 6px;
        background-color: #FFFFFF;
        color: #222222;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background-color 0.15s ease;
    }

    .bsuper-google-btn:hover {
        background-color: #FAFAFA;
    }

    .bsuper-signup-alert {
        width: 100%;
        padding: 10px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        display: none;
    }

    .bsuper-signup-alert.is-error {
        display: block;
        background-color: #FEE2E2;
        color: #B91C1C;
        border: 1px solid #FECACA;
    }

    .bsuper-signup-alert.is-success {
        display: block;
        background-color: #DCFCE7;
        color: #166534;
        border: 1px solid #BBF7D0;
    }

    @media (max-width: 640px) {
        .bsuper-signup-card {
            padding: 32px 20px;
        }

        .bsuper-signup-title {
            min-width: auto;
            font-size: 25px;
        }

        .bsuper-terms-text {
            font-size: 12px;
        }
    }
</style>
@endpush

@section('content')
<div class="bsuper-signup-page">
    <div class="bsuper-signup-breadcrumb-wrap">
        <nav class="bsuper-signup-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>&gt;</span>
            <span>Sign Up</span>
        </nav>
    </div>

    <div class="bsuper-signup-card">
        <h1 class="bsuper-signup-title">Create an Account</h1>
        <p class="bsuper-signup-subtitle">
            Join B Super Food City for exclusive deals and faster delivery.
        </p>
        <p class="bsuper-signup-login-link">
            Already have an account? <a href="{{ url('/login') }}">Login</a>
        </p>

        <form id="signupForm" class="bsuper-signup-form" novalidate>
            <div id="signupAlert" class="bsuper-signup-alert" role="alert"></div>

            {{-- Full Name --}}
            <div class="bsuper-signup-field">
                <label for="signupName" class="bsuper-signup-label">Full Name</label>
                <div class="bsuper-signup-input-box">
                    <span class="bsuper-signup-icon" aria-hidden="true">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </span>
                    <input
                        type="text"
                        id="signupName"
                        name="name"
                        class="bsuper-signup-control"
                        placeholder="Enter your full name"
                        required
                        autocomplete="name"
                    >
                </div>
            </div>

            {{-- Mobile Number --}}
            <div class="bsuper-signup-field">
                <label for="signupPhone" class="bsuper-signup-label">Mobile Number</label>
                <div class="bsuper-signup-input-box">
                    <div class="bsuper-country-prefix">
                        <svg class="bsuper-lk-flag" viewBox="0 0 24 16" aria-hidden="true">
                            <rect width="24" height="16" fill="#FFBE29"></rect>
                            <rect x="1.5" y="1.5" width="3.5" height="13" fill="#00534E"></rect>
                            <rect x="5" y="1.5" width="3.5" height="13" fill="#EB7400"></rect>
                            <rect x="10" y="1.5" width="12.5" height="13" fill="#8D153A"></rect>
                        </svg>
                        <span>+94</span>
                    </div>

                    <span class="bsuper-signup-icon" aria-hidden="true">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </span>

                    <input
                        type="tel"
                        id="signupPhone"
                        name="phone"
                        class="bsuper-signup-control"
                        placeholder="7X XXX XXXX"
                        required
                        autocomplete="tel"
                    >
                </div>
            </div>

            {{-- Email Address --}}
            <div class="bsuper-signup-field">
                <label for="signupEmail" class="bsuper-signup-label">Email Address (optional)</label>
                <div class="bsuper-signup-input-box">
                    <span class="bsuper-signup-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </svg>
                    </span>
                    <input
                        type="email"
                        id="signupEmail"
                        name="email"
                        class="bsuper-signup-control"
                        placeholder="name@example.com"
                        autocomplete="email"
                    >
                </div>
            </div>

            {{-- Password --}}
            <div class="bsuper-signup-field">
                <label for="signupPassword" class="bsuper-signup-label">Password</label>
                <div class="bsuper-signup-input-box">
                    <span class="bsuper-signup-icon" aria-hidden="true">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="signupPassword"
                        name="password"
                        class="bsuper-signup-control"
                        placeholder="••••••••"
                        required
                        autocomplete="new-password"
                    >
                    <button
                        type="button"
                        class="bsuper-eye-toggle"
                        aria-label="Toggle password visibility"
                        onclick="const p = document.getElementById('signupPassword'); p.type = p.type === 'password' ? 'text' : 'password';"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
                <p class="bsuper-password-hint">Minimum 8 characters with letters &amp; numbers</p>
            </div>

            {{-- Confirm Password --}}
            <div class="bsuper-signup-field">
                <label for="signupPasswordConfirm" class="bsuper-signup-label">Confirm Password</label>
                <div class="bsuper-signup-input-box">
                    <span class="bsuper-signup-icon" aria-hidden="true">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="signupPasswordConfirm"
                        name="password_confirmation"
                        class="bsuper-signup-control"
                        placeholder="••••••••"
                        required
                        autocomplete="new-password"
                    >
                    <button
                        type="button"
                        class="bsuper-eye-toggle"
                        aria-label="Toggle confirm password visibility"
                        onclick="const p = document.getElementById('signupPasswordConfirm'); p.type = p.type === 'password' ? 'text' : 'password';"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Terms & Conditions --}}
            <label class="bsuper-terms-row">
                <input type="checkbox" id="signupTerms" class="bsuper-terms-checkbox" checked required>
                <span class="bsuper-terms-text">
                    I agree to the <a href="{{ url('/terms') }}">Terms &amp; Conditions</a> and <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
                </span>
            </label>

            <button type="submit" class="bsuper-create-btn">Create Account</button>

            <div class="bsuper-divider-row">
                <span class="bsuper-divider-line"></span>
                <span class="bsuper-divider-text">Or Continue with</span>
                <span class="bsuper-divider-line"></span>
            </div>

            <button type="button" class="bsuper-google-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                </svg>
                <span>Google</span>
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('signupForm');
        const alertBox = document.getElementById('signupAlert');

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            alertBox.className = 'bsuper-signup-alert';
            alertBox.textContent = '';

            if (!document.getElementById('signupTerms').checked) {
                alertBox.className = 'bsuper-signup-alert is-error';
                alertBox.textContent = 'Please agree to the Terms & Conditions and Privacy Policy.';
                return;
            }

            const rawPhone = document.getElementById('signupPhone').value.replace(/\s+/g, '');
            const phone = rawPhone.startsWith('+') ? rawPhone : '+94' + rawPhone.replace(/^0+/, '');

            try {
                const res = await fetch('/api/auth/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        name: document.getElementById('signupName').value.trim(),
                        phone: phone,
                        email: document.getElementById('signupEmail').value.trim(),
                        password: document.getElementById('signupPassword').value,
                        password_confirmation: document.getElementById('signupPasswordConfirm').value,
                    }),
                });

                const data = await res.json();
                if (!res.ok) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
                    alertBox.className = 'bsuper-signup-alert is-error';
                    alertBox.textContent = firstError || data.message || 'Unable to create account.';
                    return;
                }

                if (data.data && data.data.token) {
                    localStorage.setItem('bsuper_token', data.data.token);
                    localStorage.setItem('bsuper_user', JSON.stringify(data.data.user || {}));
                }

                alertBox.className = 'bsuper-signup-alert is-success';
                alertBox.textContent = 'Account created successfully! Redirecting...';
                window.location.href = '{{ url('/') }}';
            } catch (err) {
                alertBox.className = 'bsuper-signup-alert is-error';
                alertBox.textContent = 'Unable to connect to server. Please try again.';
            }
        });
    })();
</script>
@endpush

