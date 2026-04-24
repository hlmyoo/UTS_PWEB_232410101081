@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .welcome-banner {
        background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
        border-radius: 16px;
        padding: 28px 32px;
        color: #fff;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::after {
        position: absolute;
        right: 32px; top: 50%;
        transform: translateY(-50%);
        font-size: 4rem;
        opacity: .2;
    }

    .welcome-banner h2 {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .welcome-banner p {
        font-size: .88rem;
        opacity: .85;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 1px 4px rgba(0,0,0,.04);
        transition: transform .2s, box-shadow .2s;
    }

    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.08); }

    .stat-icon {
        font-size: 2rem;
        width: 52px; height: 52px;
        border-radius: 12px;
        background: var(--bg);
        display: grid;
        place-items: center;
    }

    .stat-value {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1;
    }

    .stat-label {
        font-size: .78rem;
        color: var(--text-muted);
        font-weight: 500;
        margin-top: 3px;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .quick-links {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 14px;
    }

    .quick-link {
        background: var(--card-bg);
        border: 1.5px solid var(--border);
        border-radius: 12px;
        padding: 18px;
        text-decoration: none;
        color: var(--text);
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: .88rem;
        font-weight: 600;
        transition: all .2s;
    }

    .quick-link:hover {
        border-color: var(--accent);
        color: var(--accent);
        background: rgba(27,154,170,.05);
    }

    .quick-link i { font-size: 1.3rem; }
</style>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <h2>Selamat Datang, {{ $username }}! </h2>
    <p>Anda login sebagai Administrator. Berikut ringkasan toko Anda hari ini.</p>
</div>

<!-- Statistik -->
<div class="stats-grid">
    @foreach ($stats as $stat)
    <div class="stat-card">
        <div class="stat-icon">{{ $stat['icon'] }}</div>
        <div>
            <div class="stat-value">{{ number_format($stat['value']) }}</div>
            <div class="stat-label">{{ $stat['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<!-- Akses Cepat -->
<div class="card-custom">
    <div class="section-title">
        <i class="bi bi-lightning-charge-fill text-warning"></i> Akses Cepat
    </div>
    <div class="quick-links">
        <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="quick-link">
            <i class="bi bi-box-seam"></i> Kelola Produk
        </a>
        <a href="{{ route('profile', ['username' => $username]) }}" class="quick-link">
            <i class="bi bi-person-circle"></i> Lihat Profil
        </a>
    </div>
</div>
@endsection
