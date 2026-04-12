<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['categories', 'user'])->latest()->get();

        return view('products.index', compact('products'));
    }

    public function userPage()
    {
        $products = Product::with(['categories', 'user'])->latest()->get();

        return view('user', compact('products'));
    }

    public function adminIndex()
    {
        $this->ensureAdmin();

        $products = Product::with(['categories', 'user'])->latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $this->ensureAdmin();

        $categories = Category::all()->sortBy('name')->values();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $this->validateProduct($request);
        $imagePath = $this->storeImage($request);

        $product = Product::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
        ]);

        $product->categories()->sync($validated['categories']);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $this->ensureAdmin();

        $categories = Category::all()->sortBy('name')->values();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->ensureAdmin();

        $validated = $this->validateProduct($request);
        $imagePath = $this->storeImage($request, $product);

        $product->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
        ]);

        $product->categories()->sync($validated['categories']);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->ensureAdmin();

        $this->deleteImage($product->image);
        $product->categories()->detach();
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    protected function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['exists:categories,id'],
        ]);
    }

    protected function storeImage(Request $request, ?Product $product = null): ?string
    {
        if (! $request->hasFile('image')) {
            return $product?->image;
        }

        $directory = public_path('uploads/products');

        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $this->deleteImage($product?->image);

        $file = $request->file('image');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/products/' . $filename;
    }

    protected function deleteImage(?string $image): void
    {
        if (! $image) {
            return;
        }

        $path = public_path($image);

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    protected function ensureAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->isAdmin(), 403);
    }
}
