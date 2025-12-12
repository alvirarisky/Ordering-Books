@extends('layouts.app')

@section('title', 'Form Pemesanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden hover-lift">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0 fw-bold d-flex align-items-center">
                    <i class="bi bi-bag-plus-fill me-2 fs-3"></i> Form Pemesanan Buku Baru
                </h4>
            </div>
            <div class="card-body p-5">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <form action="{{ route('order.store') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-12">
                            <label for="judul_buku" class="form-label fw-bold text-secondary">Judul Buku</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="bi bi-book-half"></i></span>
                                <input type="text" class="form-control form-control-lg @error('judul_buku') is-invalid @enderror" id="judul_buku" name="judul_buku" placeholder="Masukkan judul buku" value="{{ old('judul_buku') }}" required>
                                @error('judul_buku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="nama_pemesan" class="form-label fw-bold text-secondary">Nama Pemesan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="bi bi-person-fill"></i></span>
                                <input type="text" class="form-control form-control-lg @error('nama_pemesan') is-invalid @enderror" id="nama_pemesan" name="nama_pemesan" placeholder="Masukkan nama pemesan" value="{{ old('nama_pemesan') }}" required>
                                @error('nama_pemesan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="jumlah" class="form-label fw-bold text-secondary">Jumlah Pesanan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="bi bi-123"></i></span>
                                <input type="number" class="form-control form-control-lg @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" min="1" placeholder="Masukkan jumlah" value="{{ old('jumlah') }}" required>
                                @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm fw-bold">
                                <i class="bi bi-send-fill me-2"></i> Kirim Pesanan Sekarang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection