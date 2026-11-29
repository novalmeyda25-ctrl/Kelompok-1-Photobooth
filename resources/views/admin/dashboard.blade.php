@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - WhimsyBooth')

@section('page-title', 'Dashboard')

@section('page-subtitle', 'Selamat datang di panel admin WhimsyBooth!')

@push('styles')
<style>
    .dash-alert {
        background: #fff4e0;
        color: #9a6a1f;
        border: 1px solid #f0dcb5;
        padding: 15px 18px;
        border-radius: 12px;
        margin-top: 22px;
        line-height: 1.5;
    }

    .dash-alert a {
        color: #765b83;
        font-weight: 600;
        margin-left: 4px;
    }

    .quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin: 22px 0 0;
    }

    .quick-btn {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        color: white;
        background: #8d6eac;
        transition: opacity 0.2s ease;
    }

    .quick-btn.light {
        background: #efe7f6;
        color: #765b83;
    }

    .quick-btn:hover {
        opacity: 0.85;
    }

    .dash-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 22px;
        margin-top: 30px;
    }

    .dash-card {
        background: white;
        border: 1px solid #eee5df;
        border-radius: 16px;
        padding: 22px;
    }

    .dash-card h3 {
        color: #765b83;
        font-size: 18px;
        margin-bottom: 14px;
    }

    .mini-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-top: 1px solid #f1ebe6;
    }

    .mini-row:first-of-type {
        border-top: none;
    }

    .mini-row img {
        width: 44px;
        height: 60px;
        object-fit: contain;
        background: #f5f1ed;
        border-radius: 6px;
        flex-shrink: 0;
    }

    .mini-row strong {
        display: block;
        color: #51436d;
        margin-bottom: 3px;
    }

    .mini-row small {
        color: #8b817b;
    }

    .mini-row code {
        background: #f5eff9;
        color: #765b83;
        padding: 3px 6px;
        border-radius: 5px;
        font-size: 12px;
        word-break: break-all;
    }

    .dash-empty {
        color: #8b817b;
        font-size: 14px;
    }

    .dash-more {
        display: inline-block;
        margin-top: 12px;
        color: #8d6eac;
        font-size: 14px;
        text-decoration: none;
        font-weight: 600;
    }
</style>
@endpush

@section('content')

    <!-- STATISTIK -->
    <section class="stats">

        <div class="stat-card">
            <p>Total Frame</p>
            <h2>{{ $totalFrame }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Filter</p>
            <h2>{{ $totalFilter }}</h2>
        </div>

        <div class="stat-card">
            <p>Total Pengguna</p>
            <h2>{{ $totalPengguna }}</h2>
        </div>

    </section>

    <!-- PERINGATAN: frame yang belum tampil di website -->
    @if(($frameBelumDiatur ?? 0) > 0)
        <div class="dash-alert">
            ⚠ {{ $frameBelumDiatur }} frame belum diatur posisi fotonya, jadi belum tampil di website.
            <a href="{{ route('admin.frames.index') }}">Atur sekarang</a>
        </div>
    @endif

    <!-- AKSI CEPAT -->
    <div class="quick-actions">
        <a href="{{ route('admin.frames.create') }}" class="quick-btn">+ Tambah Frame</a>
        <a href="{{ route('admin.filters.create') }}" class="quick-btn">+ Tambah Filter</a>
        <a href="{{ route('home') }}" target="_blank" class="quick-btn light">Lihat Website</a>
    </div>

    <!-- DATA TERBARU -->
    <div class="dash-grid">

        <div class="dash-card">
            <h3>Frame Terbaru</h3>

            @forelse(($frameTerbaru ?? collect()) as $frame)
                <div class="mini-row">
                    <img src="{{ asset('storage/' . $frame->image_path) }}" alt="{{ $frame->name }}">

                    <div>
                        <strong>{{ $frame->name }}</strong>
                        <small>
                            {{ $frame->is_active ? 'Aktif' : 'Nonaktif' }}
                            @if($frame->slots && $frame->width)
                                · {{ count($frame->slots) }} foto
                            @else
                                · posisi foto belum diatur
                            @endif
                        </small>
                    </div>
                </div>
            @empty
                <p class="dash-empty">Belum ada frame.</p>
            @endforelse

            <a href="{{ route('admin.frames.index') }}" class="dash-more">Kelola semua frame →</a>
        </div>

        <div class="dash-card">
            <h3>Filter Terbaru</h3>

            @forelse(($filterTerbaru ?? collect()) as $filter)
                <div class="mini-row">
                    <div>
                        <strong>{{ $filter->name }}</strong>
                        <code>{{ \Illuminate\Support\Str::limit($filter->css_filter, 40) }}</code>
                    </div>
                </div>
            @empty
                <p class="dash-empty">Belum ada filter.</p>
            @endforelse

            <a href="{{ route('admin.filters.index') }}" class="dash-more">Kelola semua filter →</a>
        </div>

    </div>

@endsection
