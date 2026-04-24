@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<style>
    .profile-grid {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 768px) {
        .profile-grid { grid-template-columns: 1fr; }
    }

    .profile-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,.04);
    }

    .profile-header {
        background: linear-gradient(135deg, var(--primary), var(--accent));
        padding: 32px 24px;
        text-align: center;
        color: #fff;
    }

    .avatar-big {
        width: 80px; height: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,.2);
        border: 3px solid rgba(255,255,255,.5);
        font-size: 2rem;
        font-weight: 800;
        display: grid;
        place-items: center;
        margin: 0 auto 12px;
    }

    .profile-header h4 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .profile-header .role-badge {
        background: rgba(255,255,255,.2);
        padding: 3px 12px;
        border-radius: 99px;
        font-size: .75rem;
        display: inline-block;
    }

    .profile-body {
        padding: 20px;
    }

    .info-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--border);
        font-size: .85rem;
    }

    .info-row:last-child { border-bottom: none; }

    .info-row i {
        width: 32px; height: 32px;
        background: var(--bg);
        border-radius: 8px;
        display: grid;
        place-items: center;
        color: var(--accent);
        font-size: 1rem;
        flex-shrink: 0;
    }

    .info-label {
        font-size: .72rem;
        color: var(--text-muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .info-value {
        font-weight: 600;
        color: var(--text);
    }

    .activity-list { list-style: none; }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid var(--border);
    }

    .activity-item:last-child { border-bottom: none; }

    .activity-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: var(--accent);
        margin-top: 6px;
        flex-shrink: 0;
    }

    .activity-text { font-size: .86rem; font-weight: 500; }
    .activity-time { font-size: .75rem; color: var(--text-muted); margin-top: 2px; }

    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--border);
    }
</style>

<div class="profile-grid">
    <!-- Kartu Profil -->
    <div class="profile-card">
        <div class="profile-header">
            <div class="avatar-big">{{ strtoupper(substr($username, 0, 1)) }}</div>
            <h4>{{ $profile['nama_lengkap'] }}</h4>
            <span class="role-badge">{{ $profile['role'] }}</span>
        </div>
        <div class="profile-body">
            <div class="info-row">
                <i class="bi bi-person"></i>
                <div>
                    <div class="info-label">Username</div>
                    <div class="info-value">{{ $profile['username'] }}</div>
                </div>
            </div>
            <div class="info-row">
                <i class="bi bi-envelope"></i>
                <div>
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $profile['email'] }}</div>
                </div>
            </div>
            <div class="info-row">
                <i class="bi bi-telephone"></i>
                <div>
                    <div class="info-label">Telepon</div>
                    <div class="info-value">{{ $profile['telepon'] }}</div>
                </div>
            </div>
            <div class="info-row">
                <i class="bi bi-calendar3"></i>
                <div>
                    <div class="info-label">Bergabung Sejak</div>
                    <div class="info-value">{{ $profile['bergabung'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas -->
    <div class="card-custom">
        <div class="section-title">
            <i class="bi bi-clock-history me-2"></i>Aktivitas Terakhir
        </div>
        <ul class="activity-list">
            @foreach ($aktivitas as $item)
            <li class="activity-item">
                <div class="activity-dot"></div>
                <div>
                    <div class="activity-text">{{ $item['aksi'] }}</div>
                    <div class="activity-time"><i class="bi bi-clock me-1"></i>{{ $item['waktu'] }}</div>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
