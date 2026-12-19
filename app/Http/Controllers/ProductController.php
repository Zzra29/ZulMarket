<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of products with search, category, and stock filters.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $stockFilter = $request->query('stock', 'all');
        $viewMode = $request->query('view', 'table');

        $products = Product::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query) use ($categoryId): void {
                $query->where('category_id', $categoryId);
            })
            ->when($stockFilter === 'low', fn ($query) => $query->where('stock', '>', 0)->where('stock', '<=', 10))
            ->when($stockFilter === 'out', fn ($query) => $query->where('stock', '<=', 0))
            ->when($stockFilter === 'available', fn ($query) => $query->where('stock', '>', 0))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        $summary = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'low_stock' => Product::where('stock', '>', 0)->where('stock', '<=', 10)->count(),
            'out_of_stock' => Product::where('stock', '<=', 0)->count(),
        ];

        return view('products.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'stockFilter',
            'viewMode',
            'summary'
        ));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:50', 'unique:products,sku'],
            'description' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (empty($validated['sku'])) {
            $validated['sku'] = 'PRD-'.strtoupper(Str::random(6));
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadImage($request->file('image'));
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        $product = Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', "Produk {$product->name} berhasil ditambahkan.");
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product): View
    {
        $product->load('category');
        $recentItems = $product->orderItems()
            ->with('order')
            ->latest()
            ->take(10)
            ->get();

        return view('products.show', compact('product', 'recentItems'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($product->id)],
            'description' => ['nullable', 'string', 'max:3000'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $this->deleteLocalUpload($product->image);
            $validated['image'] = $this->uploadImage($request->file('image'));
        }

        $validated['is_active'] = $request->boolean('is_active');

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', "Produk {$product->name} berhasil diperbarui.");
    }

    /**
     * Adjust product stock quickly from the product list.
     */
    public function adjustStock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'adjustment' => ['required', 'integer', 'between:-10000,10000'],
        ]);

        $newStock = max(0, $product->stock + $validated['adjustment']);
        $product->update(['stock' => $newStock]);

        return back()->with('success', "Stok {$product->name} diperbarui menjadi {$newStock}.");
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $this->deleteLocalUpload($product->image);
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', "Produk {$name} berhasil dihapus.");
    }

    /**
     * Move an uploaded image to public/uploads/products.
     */
    private function uploadImage(\Illuminate\Http\UploadedFile $file): string
    {
        $uploadDir = public_path('uploads/products');
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = Str::uuid().'.'.$file->getClientOriginalExtension();
        $file->move($uploadDir, $filename);

        return 'uploads/products/'.$filename;
    }

    /**
     * Delete a previously uploaded local product image if present.
     */
    private function deleteLocalUpload(?string $imagePath): void
    {
        if ($imagePath && str_starts_with($imagePath, 'uploads/products/') && file_exists(public_path($imagePath))) {
            @unlink(public_path($imagePath));
        }
    }
}
