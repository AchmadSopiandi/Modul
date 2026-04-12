@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Halaman User</h1>
            <p class="text-muted mb-0">Halo, {{ auth()->user()->name }}. Berikut daftar produk yang bisa ditambahkan ke keranjang.</p>
        </div>
        <a href="{{ route('cart.index') }}" class="btn btn-success">Lihat Keranjang</a>
    </div>

    <div class="row g-4">
        @forelse ($products as $product)
            <div class="col-md-6">
                <div class="card h-100">
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        class="card-img-top"
                        style="height: 220px; object-fit: cover;"
                    >
                    <div class="card-body">
                        <h2 class="h5">{{ $product->name }}</h2>
                        <p class="mb-2">Harga: Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                        <p class="mb-2">Stok: {{ $product->stock }}</p>
                        <p class="mb-3">Kategori: {{ $product->categories->pluck('name')->join(', ') ?: '-' }}</p>

                        <form action="{{ route('cart.add', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary">Belum ada produk.</div>
            </div>
        @endforelse
    </div>
@endsection
