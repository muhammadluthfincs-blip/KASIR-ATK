@extends('layouts.app')

@section('title', 'Pusat Notifikasi Sistem')
@section('page_title', 'Pusat Notifikasi Sistem')
@section('page_subtitle', 'Riwayat pemberitahuan transaksi penjualan, stok menipis, barang masuk, dan pengeluaran toko')

@section('content')
<div class="card border-0 shadow-sm mb-3" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
    <div class="card-body p-3">
        <form action="{{ route('notifications.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-lg-4 col-md-5 col-12">
                <div class="d-flex align-items-center gap-1 flex-wrap">
                    <a href="{{ route('notifications.index', ['color' => $filterColor]) }}" 
                       class="btn btn-sm {{ empty($filterType) || $filterType === 'all' ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2" style="font-size: 0.78rem;">
                        Semua
                    </a>
                    <a href="{{ route('notifications.index', ['type' => 'variant', 'color' => $filterColor]) }}" 
                       class="btn btn-sm {{ $filterType === 'variant' ? 'btn-primary' : 'btn-outline-secondary' }} py-1 px-2" style="font-size: 0.78rem;">
                        <i class="fa-solid fa-palette me-1"></i>Varian Warna
                    </a>
                    <a href="{{ route('notifications.index', ['type' => 'danger', 'color' => $filterColor]) }}" 
                       class="btn btn-sm {{ $filterType === 'danger' ? 'btn-danger' : 'btn-outline-danger' }} py-1 px-2" style="font-size: 0.78rem;">
                        Habis
                    </a>
                    <a href="{{ route('notifications.index', ['type' => 'warning', 'color' => $filterColor]) }}" 
                       class="btn btn-sm {{ $filterType === 'warning' ? 'btn-warning' : 'btn-outline-warning' }} py-1 px-2" style="font-size: 0.78rem;">
                        Menipis
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-8">
                <input type="hidden" name="type" value="{{ $filterType ?? 'all' }}">
                <select name="color" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Varian Warna</option>
                    @foreach($colorOptions as $cKey => $cLabel)
                        <option value="{{ $cKey }}" {{ ($filterColor ?? '') === $cKey ? 'selected' : '' }}>{{ $cLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-4 col-md-3 col-4 text-end">
                @if(!empty($filterColor) || (!empty($filterType) && $filterType !== 'all'))
                <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-secondary w-100 w-md-auto" title="Reset filter" style="font-size: 0.78rem;">
                    <i class="fa-solid fa-rotate-left me-1"></i>Reset
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
    <div class="card-header bg-white py-3 px-3 px-sm-4 d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-bell text-primary"></i>
            <span class="fw-bold text-dark fs-6">Daftar Pemberitahuan</span>
            @if(count($notifications) > 0)
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1 px-2 py-1" style="font-size: 0.75rem;">
                    {{ count($notifications) }} Aktif
                </span>
            @endif
            @if(!empty($filterColor))
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 0.75rem;">
                    Filter: {{ ucfirst($filterColor) }}
                </span>
            @endif
        </div>

        @if(count($notifications) > 0)
        <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-2 px-3 py-1 shadow-sm" style="font-size: 0.82rem;">
                <i class="fa-solid fa-check"></i>
                <span>Tandai Semua Sudah Dibaca</span>
            </button>
        </form>
        @else
        <button type="button" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-2 px-3 py-1 shadow-sm opacity-50" style="font-size: 0.82rem;" disabled>
            <i class="fa-solid fa-check"></i>
            <span>Tandai Semua Sudah Dibaca</span>
        </button>
        @endif
    </div>

    <div class="card-body p-0">
        @if(empty($notifications))
        <!-- Empty State matching Image 4 -->
        <div class="text-center py-5 my-4 px-3">
            <div class="mb-3">
                <i class="fa-solid fa-bell-slash text-secondary" style="font-size: 2.8rem; opacity: 0.35;"></i>
            </div>
            <div class="text-secondary fw-medium" style="font-size: 0.95rem;">
                Belum ada pemberitahuan baru.
            </div>
            <small class="text-muted d-block mt-1">
                @if(!empty($filterColor) || !empty($filterType))
                    Tidak ada notifikasi yang cocok dengan filter varian warna yang dipilih.
                @else
                    Sistem akan memberi tahu Anda jika ada stok menipis atau pembaruan transaksi kasir.
                @endif
            </small>
        </div>
        @else
        <!-- List Notifications -->
        <div class="list-group list-group-flush">
            @foreach($notifications as $notif)
            <div class="list-group-item p-3 border-bottom transition-all hover-bg">
                <!-- Header Notifikasi: Ikon, Judul, Badge Varian (Kiri) & Waktu (Kanan) -->
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 32px; height: 32px; min-width: 32px; min-height: 32px;
                             @if($notif['type'] === 'danger') background-color: #fee2e2; color: #ef4444;
                             @elseif($notif['type'] === 'warning') background-color: #fef3c7; color: #d97706;
                             @else background-color: #eff6ff; color: #3b82f6; @endif">
                            <i class="fa-solid {{ $notif['icon'] }}" style="font-size: 0.85rem;"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="fw-bold text-dark" style="font-size: 0.92rem; line-height: 1.35;">
                                    {{ str_replace(['[', ']'], '', $notif['title']) }}
                                </span>
                                @if(!empty($notif['variant']))
                                    <span class="badge" style="background-color: {{ $notif['variant']['bg'] }}; color: {{ $notif['variant']['text'] }}; font-size: 0.72rem; padding: 2px 7px; border-radius: 6px; font-weight: 600; border: 1px solid {{ $notif['variant']['dot'] }}33;">
                                        <span style="color: {{ $notif['variant']['dot'] }}; margin-right: 3px;">●</span> {{ $notif['variant']['label'] }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <span class="badge bg-light text-muted border font-monospace flex-shrink-0" style="font-size: 0.72rem; padding: 4px 7px;">
                        <i class="fa-regular fa-clock me-1 text-secondary"></i>{{ $notif['time'] }}
                    </span>
                </div>

                <!-- Deskripsi Notifikasi (Lebar Penuh Menjangkau Seluruh Layar HP Tanpa Ruang Kosong Samping) -->
                <p class="text-secondary mb-3" style="font-size: 0.86rem; line-height: 1.5; word-break: break-word;">
                    {{ $notif['message'] }}
                </p>

                <!-- Baris Bawah: Sejajar Rata Kiri-Kanan Proporsional -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light">
                    <span class="text-muted small d-inline-flex align-items-center gap-1" style="font-size: 0.76rem;">
                        <i class="fa-solid fa-circle-info text-primary"></i>
                        <span>Notifikasi Sistem</span>
                    </span>
                    <a href="{{ $notif['url'] }}" class="btn btn-sm btn-outline-primary px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1 shadow-sm rounded-2" style="font-size: 0.8rem;">
                        <span>{{ $notif['action_label'] }}</span>
                        <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection

