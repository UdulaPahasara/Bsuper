@extends('layouts.app')

@section('title', 'Login — B Super Food City')

@push('styles')
<style>
    .bsuper-auth-page {
        width: 100%;
        min-height: calc(100vh - 71px);
        background-color: #E5E5E5;
        padding: 28px 20px 64px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .bsuper-auth-breadcrumb-wrap {
        width: 100%;
        max-width: 1248px;
        margin-bottom: 24px;
    }

    .bsuper-auth-breadcrumb {
        font-family: 'Montserrat', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #666666;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .bsuper-auth-breadcrumb a:hover {
        color: #DC0D15;
    }

    .bsuper-login-card {
        width: 100%;
        max-width: 631px;
        min-height: 458px;
        background-color: #FFFFFF;
        border: 1px solid #E2E2E2;
        border-radius: 12px;
        padding: 48px 49px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .bsuper-login-title {
        min-width: 213px;
        height: 39px;
        margin: 0 0 8px 0;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 32px;
        line-height: 100%;
        letter-spacing: 0;
        text-align: center;
        color: #111111;
    }

    .bsuper-login-subtitle {
        margin: 0 0 28px 0;
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 14px;
        line-height: 140%;
        text-align: center;
        color: #666666;
    }

    .bsuper-login-subtitle a {
        color: rgba(53, 140, 25, 1);
        font-weight: 600;
    }

    .bsuper-login-form {
        width: 100%;
        max-width: 533px;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .bsuper-field-group {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .bsuper-field-label {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        font-size: 14px;
        line-height: 19px;
        color: #222222;
    }

    .bsuper-input-box {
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

    .bsuper-input-box:focus-within {
        border-color: rgba(53, 140, 25, 1);
    }

    .bsuper-input-icon {
        width: 24px;
        height: 24px;
        color: #888888;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .bsuper-input-control {
        flex: 1;
        min-width: 0;
        border: none;
        outline: none;
        background: transparent;
        font-family: 'Montserrat', sans-serif;
        font-size: 14px;
        color: #222222;
    }

    .bsuper-input-control::placeholder {
        color: #B5B5B5;
    }

    .bsuper-eye-btn {
        border: none;
        background: transparent;
        padding: 4px;
        color: #777777;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .bsuper-auth-submit-btn {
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
        margin-top: 6px;
        transition: background-color 0.15s ease;
    }

    .bsuper-auth-submit-btn:hover {
        background-color: rgba(44, 120, 20, 1);
    }

    .bsuper-auth-alert {
        width: 100%;
        padding: 10px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        display: none;
    }

    .bsuper-auth-alert.is-error {
        display: block;
        background-color: #FEE2E2;
        color: #B91C1C;
        border: 1px solid #FECACA;
    }

    .bsuper-auth-alert.is-success {
        display: block;
        background-color: #DCFCE7;
        color: #166534;
        border: 1px solid #BBF7D0;
    }

    @media (max-width: 640px) {
        .bsuper-login-card {
            padding: 32px 20px;
            min-height: auto;
        }

        .bsuper-login-title {
            font-size: 26px;
        }
    }
</style>
@endpush

@section('content')
<div class="bsuper-auth-page">
    <div class="bsuper-auth-breadcrumb-wrap">
        <nav class="bsuper-auth-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span>&gt;</span>
            <span>Login</span>
        </nav>
    </div>

    <div class="bsuper-login-card">
        <h1 class="bsuper-login-title">Login</h1>
        <p class="bsuper-login-subtitle">
            Don't have an account? <a href="{{ url('/signup') }}">Sign Up</a>
        </p>

        <form id="loginForm" class="bsuper-login-form" novalidate>
            <div id="loginAlert" class="bsuper-auth-alert" role="alert"></div>

            <div class="bsuper-field-group">
                <label for="loginEmail" class="bsuper-field-label">Email Address (optional)</label>
                <div class="bsuper-input-box">
                    <span class="bsuper-input-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </svg>
                    </span>
                    <input
                        type="email"
                        id="loginEmail"
                        name="email"
                        class="bsuper-input-control"
                        placeholder="name@example.com"
                        required
                        autocomplete="email"
                    >
                </div>
            </div>

            <div class="bsuper-field-group">
                <label for="loginPassword" class="bsuper-field-label">Password</label>
                <div class="bsuper-input-box">
                    <span class="bsuper-input-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="loginPassword"
                        name="password"
                        class="bsuper-input-control"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                    <button
                        type="button"
                        class="bsuper-eye-btn"
                        aria-label="Toggle password visibility"
                        onclick="const p = document.getElementById('loginPassword'); p.type = p.type === 'password' ? 'text' : 'password';"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="bsuper-auth-submit-btn">Login</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('loginForm');
        const alertBox = document.getElementById('loginAlert');

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            alertBox.className = 'bsuper-auth-alert';
            alertBox.textContent = '';

            try {
                const res = await fetch('/api/auth/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        email: document.getElementById('loginEmail').value.trim(),
                        password: document.getElementById('loginPassword').value,
                    }),
                });

                const data = await res.json();
                if (!res.ok) {
                    alertBox.className = 'bsuper-auth-alert is-error';
                    alertBox.textContent = data.message || 'Invalid login credentials.';
                    return;
                }

                if (data.data && data.data.token) {
                    localStorage.setItem('bsuper_token', data.data.token);
                    localStorage.setItem('bsuper_user', JSON.stringify(data.data.user || {}));
                }

                alertBox.className = 'bsuper-auth-alert is-success';
                alertBox.textContent = 'Login successful! Redirecting...';
                window.location.href = '{{ url('/') }}';
            } catch (err) {
                alertBox.className = 'bsuper-auth-alert is-error';
                alertBox.textContent = 'Unable to connect to server. Please try again.';
            }
        });
    })();
</script>
@endpush

