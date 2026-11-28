<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductCategory;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $category = (string) $request->query('category', '');
        $query = Product::query()->ordered();

        if ($category !== '' && ProductCategory::tryFrom($category) !== null) {
            $query->where('category', $category);
        }

        return view('admin.products.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => ProductCategory::cases(),
            'activeCategory' => $category,
        ]);
    }

    public function create(): View
    {
        $nextOrder = ((int) Product::query()->max('sort_order')) + 1;

        return view('admin.products.create', [
            'categories' => ProductCategory::cases(),
            'nextOrder' => $nextOrder,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'category' => ['required', Rule::enum(ProductCategory::class)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $path = $request->file('image')->store('products', 'public');

        Product::query()->create([
            'image' => $path,
            'category' => $validated['category'],
            'sort_order' => $validated['sort_order'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => ProductCategory::cases(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'category' => ['required', Rule::enum(ProductCategory::class)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $path = $product->image;
        if ($request->hasFile('image')) {
            if ($product->hasLocalImage()) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'image' => $path,
            'category' => $validated['category'],
            'sort_order' => $validated['sort_order'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->hasLocalImage()) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
