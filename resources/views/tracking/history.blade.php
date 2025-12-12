@extends('layouts.app')

@section('title', 'Riwayat Pengiriman')

@section('content')
    <!-- Header & Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1 text-dark">Riwayat Pengiriman</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Riwayat Pengiriman</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Card Table -->
    <div class="card shadow-sm border-0 rounded-4 bg-white hover-lift">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-3 ps-3 rounded-start text-secondary fw-semibold">No</th>
                            <th class="border-0 py-3 text-secondary fw-semibold">Tanggal</th>
                            <th class="border-0 py-3 text-secondary fw-semibold">No. Resi</th>
                            <th class="border-0 py-3 text-secondary fw-semibold">Penerima</th>
                            <th class="border-0 py-3 text-secondary fw-semibold">Tujuan</th>
                            <th class="border-0 py-3 text-secondary fw-semibold text-center">Status</th>
                            <th class="border-0 py-3 pe-3 rounded-end text-end text-secondary fw-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $shipment)
                        <tr>
                            <td class="ps-3 fw-bold text-muted">{{ $loop->iteration }}</td>
                            <td class="text-muted">{{ $shipment['tanggal'] }}</td>
                            <td class="fw-bold text-primary">{{ $shipment['resi'] }}</td>
                            <td class="fw-semibold text-dark">{{ $shipment['penerima'] }}</td>
                            <td class="text-muted">{{ $shipment['tujuan'] }}</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $shipment['status_class'] }} bg-opacity-10 text-{{ $shipment['status_class'] }} px-3 py-2 rounded-pill fw-medium">
                                    {{ $shipment['status_text'] }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <button class="btn btn-sm btn-light text-secondary shadow-sm" onclick="copyToClipboard('{{ $shipment['resi'] }}')" data-bs-toggle="tooltip" title="Salin Resi">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                Belum ada riwayat pengiriman.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection