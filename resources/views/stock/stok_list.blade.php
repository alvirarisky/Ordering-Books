@extends('layouts.app')

@section('title', 'Daftar Stok Buku')

@section('content')
    <!-- Header & Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1 text-dark">Stok Buku</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Stok Buku</li>
                </ol>
            </nav>
        </div>
        <a href="#" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold">
            <i class="bi bi-plus-lg me-2"></i>Tambah Buku
        </a>
    </div>

    <!-- Card Table -->
    <div class="card shadow-sm border-0 rounded-3 bg-white">
        <div class="card-body p-4">
            
            <!-- Search Bar -->
            <div class="row mb-4">
                <div class="col-md-4 ms-auto">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted ps-3 rounded-start-pill">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control bg-light border-start-0 rounded-end-pill ps-0" placeholder="Cari judul atau kode buku...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-3 ps-3 rounded-start text-secondary fw-semibold">No</th>
                            <th class="border-0 py-3 text-secondary fw-semibold">Kode</th>
                            <th class="border-0 py-3 text-secondary fw-semibold">Judul Buku</th>
                            <th class="border-0 py-3 text-secondary fw-semibold">Kategori</th>
                            <th class="border-0 py-3 text-secondary fw-semibold">Stok</th>
                            <th class="border-0 py-3 text-secondary fw-semibold">Status</th>
                            <th class="border-0 py-3 pe-3 rounded-end text-end text-secondary fw-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                        <tr class="border-bottom-0">
                            <td class="ps-3 fw-bold text-muted">{{ $loop->iteration }}</td>
                            <td class="text-primary fw-semibold">{{ $book['kode'] }}</td>
                            <td class="fw-bold text-dark">{{ $book['judul'] }}</td>
                            <td><span class="badge bg-light text-secondary border fw-normal px-2 py-1">{{ $book['kategori'] }}</span></td>
                            <td class="fw-bold">{{ $book['stok'] }}</td>
                            <td>
                                @if($book['stok'] > 0)
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-medium">Available</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-medium">Out of Stock</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('stock.edit', ['id' => 1]) }}" class="btn btn-sm btn-light text-primary me-1 shadow-sm" data-bs-toggle="tooltip" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-light text-danger shadow-sm" data-bs-toggle="tooltip" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                Belum ada data buku yang tersedia.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection