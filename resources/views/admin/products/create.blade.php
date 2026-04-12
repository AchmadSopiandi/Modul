@extends('layouts.admin')

@section('admin-content')
    <div class="mb-4">
        <h1 class="h3 mb-1">Tambah Produk</h1>
        <p class="text-muted mb-0">Setiap produk bisa memiliki lebih dari satu kategori.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price') }}" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>
                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="categories[]" class="form-select" multiple required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(collect(old('categories', []))->contains($category->id))>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Tekan Ctrl atau Cmd untuk memilih lebih dari satu kategori.</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection
