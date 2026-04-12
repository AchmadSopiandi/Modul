@extends('layouts.admin')

@section('admin-content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Edit Produk</h1>
        <p class="text-muted mb-0">Perbarui data produk dan kategori yang terkait.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>
                    @if ($product->image)
                        <div class="mb-2">
                            <img
                                src="{{ $product->image_url }}"
                                alt="{{ $product->name }}"
                                style="width: 160px; height: 100px; object-fit: cover;"
                            >
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="categories[]" class="form-select" multiple required>
                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(collect(old('categories', $product->categories->pluck('id')->all()))->contains($category->id))
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection
