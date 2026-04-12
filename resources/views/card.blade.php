<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Sparepart Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">MOTOR PARTS</a>

        <div class="collapse navbar-collapse justify-content-end">
            @if(session()->has('user'))
                <span class="text-white me-3">{{ session('user') }}</span>
                <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">Logout</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-warning btn-sm">Login</a>
            @endif
        </div>
    </div>
</nav>

<!-- HERO -->
<div class="hero-section text-center text-white d-flex align-items-center">
    <div class="container">
        <h1>Sistem Manajemen Sparepart Motor</h1>
        <p>Kelola Data Sparepart Motor Dengan Mudah</p>
    </div>
</div>

<!-- DAFTAR PRODUK -->
<div class="container mt-5">
    <h3 class="mb-4">Daftar Sparepart Motor</h3>

    @if(session()->has('user'))
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahProdukModal">
        Tambah Produk
    </button>
    @endif

    <div class="row" id="container-barang">
        @foreach ($products as $item)
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title mt-2">{{ $item->product_name }}</h5>

                    <span class="badge bg-secondary mb-2">
                        {{ $item->category->category_name }}
                    </span>

                    <span class="badge bg-info mb-2">
                        {{ $item->brand->nama_brand }}
                    </span>

                    <p class="card-text text-danger">
                        Rp{{ number_format($item->product_price, 0, ',', '.') }}
                    </p>

                    <p class="card-text">
                        Stok: {{ $item->product_stock }}
                    </p>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-primary w-50 me-2">Beli</button>
                        <button class="btn btn-outline-danger w-50">♥ Wishlist</button>
                    </div>

                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- MODAL TAMBAH PRODUK -->
<div class="modal fade" id="tambahProdukModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Sparepart Motor</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Sparepart</label>
                        <input type="text" name="product_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="product_price" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="product_stock" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach ($category as $c)
                                <option value="{{ $c->category_id }}">
                                    {{ $c->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Brand</label>
                        <select name="brand_id" class="form-select" required>
                            @foreach ($brand as $b)
                                <option value="{{ $b->brand_id }}">
                                    {{ $b->nama_brand }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">
                        Simpan
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3 mt-5">
    &copy; 2026 Sistem Manajemen Sparepart Motor
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>