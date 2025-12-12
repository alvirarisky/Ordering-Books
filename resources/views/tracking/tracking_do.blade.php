@extends('layouts.app')

@section('title', 'Lacak Status Pengiriman')

@section('content')
<style>
    /* Custom Timeline Styles */
    .timeline-wrapper {
        padding-left: 1rem;
    }
    @media (min-width: 768px) {
        .timeline-wrapper {
            padding-left: 10rem; /* Memberi ruang untuk tanggal di sebelah kiri */
        }
    }
    .timeline-item {
        position: relative;
        padding-left: 2.5rem;
        border-left: 2px solid #e9ecef; /* Garis hubung vertikal */
        padding-bottom: 2.5rem;
    }
    .timeline-item:last-child {
        border-left: 2px solid transparent; /* Hilangkan garis pada item terakhir */
    }
    .timeline-dot {
        position: absolute;
        left: -9px; /* Mengatur posisi dot agar pas di tengah garis */
        top: 0;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background-color: #fff;
        border: 2px solid #adb5bd;
    }
    /* Styling untuk status terbaru (Active) */
    .timeline-item.active .timeline-dot {
        background-color: #0d6efd;
        border-color: #0d6efd;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15);
    }
    .timeline-date {
        font-size: 0.875rem;
        color: #6c757d;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }
    /* Responsif: Tanggal di kiri pada layar besar */
    @media (min-width: 768px) {
        .timeline-date {
            position: absolute;
            left: -11rem;
            top: -2px;
            width: 10rem;
            text-align: right;
            margin-bottom: 0;
        }
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-9">
        
        <!-- Header & Search Section -->
        <div class="text-center mb-5 mt-4">
            <h2 class="fw-bold mb-2 text-dark">Lacak Paket</h2>
            <p class="text-muted mb-4">Pantau status pengiriman barang Anda secara real-time.</p>
            
            <div class="card shadow-sm border-0 rounded-pill mx-auto" style="max-width: 600px;">
                <div class="card-body p-2">
                    <form action="{{ route('tracking.do') }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="nomor_resi" class="form-control border-0 rounded-pill ps-4 form-control-lg" placeholder="Masukkan Nomor Resi..." aria-label="Nomor Resi" value="{{ $nomorResi ?? '' }}">
                            <button class="btn btn-primary rounded-pill px-4 fw-bold" type="submit">Lacak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if(!empty($trackingHistory))
        <!-- Timeline Card -->
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mb-4 pb-2 border-bottom">Riwayat Perjalanan</h5>
                
                <div class="timeline-wrapper">
                    <!-- Menggunakan array_reverse agar status terbaru muncul paling atas -->
                    @foreach(array_reverse($trackingHistory) as $item)
                        <div class="timeline-item {{ $loop->first ? 'active' : '' }}">
                            <div class="timeline-dot"></div>
                            <div class="timeline-date">{{ $item['tanggal'] }}</div>
                            <div class="timeline-content">
                                <h6 class="fw-bold mb-1 {{ $loop->first ? 'text-primary' : 'text-dark' }}">
                                    {{ $item['status'] }}
                                </h6>
                                <p class="text-muted small mb-0">
                                    {{ $item['deskripsi'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
        @elseif($nomorResi)
            <!-- Alert Merah: Jika sudah mencari tapi tidak ketemu -->
            <div class="alert alert-danger text-center shadow-sm border-0 rounded-4 p-4 fade-in-up">
                <i class="bi bi-exclamation-circle-fill fs-1 d-block mb-3 text-danger"></i>
                <h5 class="fw-bold">Nomor Resi Tidak Ditemukan!</h5>
                <p class="mb-0">Maaf, kami tidak dapat menemukan data pengiriman untuk nomor resi <strong>{{ $nomorResi }}</strong>.</p>
            </div>
        @else
            <!-- Default State: Belum mencari -->
            <div class="text-center py-5 text-muted fade-in-up">
                <i class="bi bi-search fs-1 d-block mb-3 opacity-50"></i>
                <p class="fs-5">Silakan masukkan nomor resi untuk melacak.</p>
            </div>
        @endif

    </div>
</div>
@endsection