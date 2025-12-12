@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden hover-lift">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0 fw-bold d-flex align-items-center">
                    <i class="bi bi-pencil-square me-2 fs-3"></i> Edit Data Buku
                </h4>
            </div>
            <div class="card-body p-5">
                <form>
                    <div class="row g-4">
                        <div class="col-12">
                            <label for="kode_buku" class="form-label fw-bold text-secondary">Kode Buku</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="bi bi-upc-scan"></i></span>
                                <input type="text" class="form-control form-control-lg bg-light" id="kode_buku" value="{{ $book['kode'] }}" readonly>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="judul_buku" class="form-label fw-bold text-secondary">Judul Buku</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="bi bi-book-half"></i></span>
                                <input type="text" class="form-control form-control-lg" id="judul_buku" name="judul_buku" value="{{ $book['judul'] }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="kategori" class="form-label fw-bold text-secondary">Kategori</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="bi bi-tag-fill"></i></span>
                                <input type="text" class="form-control form-control-lg" id="kategori" name="kategori" value="{{ $book['kategori'] }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="stok" class="form-label fw-bold text-secondary">Stok</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary"><i class="bi bi-box-seam-fill"></i></span>
                                <input type="number" class="form-control form-control-lg" id="stok" name="stok" value="{{ $book['stok'] }}">
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm fw-bold">Update Data Buku</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection