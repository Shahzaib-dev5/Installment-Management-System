<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->when($request->search, fn ($query, $search) => $query->where('name', 'like', "%{$search}%")->orWhere('brand', 'like', "%{$search}%"))
            ->when($request->type, fn ($query, $type) => $query->where('type', $type))
            ->latest()
            ->paginate(15);
        $categories = ProductCategory::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'product_category_id' => ['nullable', 'exists:product_categories,id'],
            'type' => ['required', 'in:mobile,vehicle,general'],
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'imei_number' => ['nullable', 'string', 'max:255', 'unique:products,imei_number'],
            'engine_number' => ['nullable', 'string', 'max:255', 'unique:products,engine_number'],
            'chassis_number' => ['nullable', 'string', 'max:255', 'unique:products,chassis_number'],
            'registration_number' => ['nullable', 'string', 'max:255', 'unique:products,registration_number'],
            'color' => ['nullable', 'string', 'max:100'],
            'cc' => ['nullable', 'integer', 'min:1'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:available,reserved,sold,maintenance,inactive'],
            'warranty' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $product = Product::create($data);
        $logger->log('product.created', $product, [], $product->toArray());

        return back()->with('success', 'Product saved successfully.');
    }

    public function update(Request $request, Product $product, ActivityLogger $logger): RedirectResponse
    {
        $old = $product->toArray();
        $data = $request->validate([
            'sale_price' => ['required', 'numeric', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);
        $product->update($data);
        $logger->log('product.updated', $product, $old, $product->fresh()->toArray());

        return back()->with('success', 'Product updated.');
    }

    public function destroy(Product $product, ActivityLogger $logger): RedirectResponse
    {
        $logger->log('product.deleted', $product, $product->toArray(), []);
        $product->delete();

        return back()->with('success', 'Product moved to trash.');
    }
}
