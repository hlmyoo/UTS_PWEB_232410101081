@extends('layouts.guest')

@section('no-layout')

@section('title', 'Login')

@section('content')
<style>
    body { background: var(--primary); }

    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background:
            radial-gradient(ellipse at 20% 50%, rgba(27,154,170,.25) 0%, transparent 50%),
            radial-gradient(ellipse at 80% 20%, rgba(6,214,160,.15) 0%, transparent 50%),
            var(--primary);
    }

    .login-card {
        background: rgba(255,255,255,.97);
        border-radius: 20px;
        padding: 48px 44px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 24px 60px rgba(0,0,0,.25);
    }

    .login-logo {
        text-align: center;
        margin-bottom: 32px;
    }

    .login-logo .brand {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary);
        letter-spacing: -1px;
    }

    .login-logo .brand span { color: var(--accent); }

    .login-logo p {
        font-size: .85rem;
        color: var(--text-muted);
        margin-top: 4px;
    }

    .form-label {
        font-size: .82rem;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 6px;
    }

    .form-control {
        border: 1.5px solid var(--border);
        border-radius: 10px;
        padding: 11px 14px;
        font-size: .9rem;
        transition: border .2s, box-shadow .2s;
    }

    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(27,154,170,.15);
        outline: none;
    }

    .btn-login {
        width: 100%;
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 13px;
        font-size: .95rem;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s, transform .1s;
        margin-top: 8px;
    }

    .btn-login:hover { background: var(--accent); transform: translateY(-1px); }
    .btn-login:active { transform: translateY(0); }

    .hint {
        text-align: center;
        font-size: .75rem;
        color: var(--text-muted);
        margin-top: 20px;
        background: var(--bg);
        border-radius: 8px;
        padding: 10px;
    }
</style>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-logo">
            <div class="brand">Toko<span>Ku</span></div>
            <p>Masuk untuk mengelola toko Anda</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input
                    type="text"
                    class="form-control"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    required
                    autocomplete="off"
                >
            </div>

            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        <div class="hint">
            💡 Untuk demo: gunakan username apapun, password apapun
        </div>
    </div>
</div>
@endsection
