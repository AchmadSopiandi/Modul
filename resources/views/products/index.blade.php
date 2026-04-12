@extends('layouts.app')

@section('content')
    <div class="p-4 p-md-5 mb-4 bg-white border rounded-3">
        <h1 class="h3 mb-2">Landing Page Produk</h1>
        <p class="text-muted mb-0">Semua produk ditampilkan di sini beserta kategori masing-masing.</p>
    </div>

    <div class="row g-4">
        @forelse ($products as $product)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        class="card-img-top"
                        style="height: 220px; object-fit: cover;"
                    >
                    <div class="card-body">
                        <h2 class="h5">{{ $product->name }}</h2>
                        <p class="mb-2 text-muted">Harga: Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                        <p class="mb-2 text-muted">Stok: {{ $product->stock }}</p>
                        <p class="mb-2">
                            <strong>Kategori:</strong>
                            {{ $product->categories->pluck('name')->join(', ') ?: '-' }}
                        </p>
                        <p class="mb-3">
                            <strong>Pemilik:</strong> {{ $product->user->name ?? '-' }}
                        </p>

                        @auth
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">Tambah ke Keranjang</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">Login untuk membeli</a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary mb-0">Belum ada produk.</div>
            </div>
        @endforelse
    </div>
@endsection
