@extends('layouts.app')

@section('title', 'Pengelolaan Produk')

@section('content')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .page-header h3 {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--primary);
    }

    .page-header p {
        font-size: .82rem;
        color: var(--text-muted);
        margin: 0;
    }

    .table-wrapper {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,.04);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: var(--primary);
        color: #fff;
    }

    thead th {
        padding: 14px 18px;
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .15s;
    }

    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: rgba(27,154,170,.04); }

    tbody td {
        padding: 14px 18px;
        font-size: .88rem;
        vertical-align: middle;
    }

    .badge-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 99px;
        font-size: .72rem;
        font-weight: 700;
    }

    .badge-status.tersedia  { background: #d1fae5; color: #065f46; }
    .badge-status.tipis     { background: #fef3c7; color: #92400e; }
    .badge-status.habis     { background: #fee2e2; color: #991b1b; }

    .product-no {
        font-family: 'Space Mono', monospace;
        font-size: .75rem;
        color: var(--text-muted);
    }

    .harga-col {
        font-weight: 700;
        color: var(--primary);
        font-family: 'Space Mono', monospace;
        font-size: .82rem;
    }

    .summary-bar {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .summary-chip {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 99px;
        padding: 6px 16px;
        font-size: .8rem;
        font-weight: 600;
        color: var(--text-muted);
    }

    .summary-chip b { color: var(--primary); }
</style>

<div class="page-header">
    <div>
        <h3><i class=""></i>Daftar Produk</h3>
        <p>Menampilkan semua produk yang tersedia di toko</p>
    </div>
</div>

<div class="summary-bar">
    <div class="summary-chip">Total: <b>{{ count($produk) }} produk</b></div>
    <div class="summary-chip">
        Tersedia: <b>{{ collect($produk)->where('status', 'Tersedia')->count() }}</b>
    </div>
    <div class="summary-chip">
        Stok Tipis: <b>{{ collect($produk)->where('status', 'Stok Tipis')->count() }}</b>
    </div>
    <div class="summary-chip">
        Habis: <b>{{ collect($produk)->where('status', 'Habis')->count() }}</b>
    </div>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produk as $item)
            <tr>
                <td class="product-no">{{ str_pad($item['id'], 3, '0', STR_PAD_LEFT) }}</td>
                <td><strong>{{ $item['nama'] }}</strong></td>
                <td>
                    <span style="background:var(--bg);padding:3px 10px;border-radius:6px;font-size:.78rem;font-weight:600;">
                        {{ $item['kategori'] }}
                    </span>
                </td>
                <td class="harga-col">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                <td>{{ $item['stok'] }} unit</td>
                <td>
                    @if ($item['status'] === 'Tersedia')
                        <span class="badge-status tersedia"> Tersedia</span>
                    @elseif ($item['status'] === 'Stok Tipis')
                        <span class="badge-status tipis"> Stok Tipis</span>
                    @else
                        <span class="badge-status habis"> Habis</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
