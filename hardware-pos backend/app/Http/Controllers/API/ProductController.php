<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get()
            ->map(function ($product) {
                $product->image_url = $product->image
                    ? asset('storage/' . $product->image)
                    : null;
                $product->is_low_stock = $product->isLowStock();
                return $product;
            });

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                => 'required|string|max:255',
            'category_id'         => 'required|exists:categories,id',
            'price'               => 'required|numeric|min:0',
            'stock'               => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'sku'                 => 'nullable|string|unique:products',
            'barcode'             => 'nullable|string|unique:products',
            'description'         => 'nullable|string',
            'image'               => 'nullable|image|max:2048',
            'image_url'           => 'nullable|url',
            'is_active'           => 'boolean',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        } elseif ($request->image_url) {
            $imagePath = $request->image_url;
        }

        $product = Product::create([
            'name'                => $request->name,
            'category_id'         => $request->category_id,
            'price'               => $request->price,
            'stock'               => $request->stock,
            'low_stock_threshold' => $request->low_stock_threshold ?? 10,
            'sku'                 => $request->sku ?? 'SKU-' . strtoupper(Str::random(8)),
            'barcode'             => $request->barcode,
            'description'         => $request->description,
            'image'               => $imagePath,
            'is_active'           => $request->is_active ?? true,
        ]);

        $product->load('category');
        $product->image_url = $product->image ? asset('storage/' . $product->image) : null;

        return response()->json($product, 201);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'                => 'required|string|max:255',
            'category_id'         => 'required|exists:categories,id',
            'price'               => 'required|numeric|min:0',
            'stock'               => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'sku'                 => 'nullable|string|unique:products,sku,' . $product->id,
            'barcode'             => 'nullable|string|unique:products,barcode,' . $product->id,
            'description'         => 'nullable|string',
            'image'               => 'nullable|image|max:2048',
            'image_url'           => 'nullable|url',
            'is_active'           => 'boolean',
        ]);

        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image && !filter_var($product->image, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        } elseif ($request->image_url) {
            $imagePath = $request->image_url;
        }

        $product->update([
            'name'                => $request->name,
            'category_id'         => $request->category_id,
            'price'               => $request->price,
            'stock'               => $request->stock,
            'low_stock_threshold' => $request->low_stock_threshold ?? 10,
            'sku'                 => $request->sku,
            'barcode'             => $request->barcode,
            'description'         => $request->description,
            'image'               => $imagePath,
            'is_active'           => $request->is_active ?? true,
        ]);

        $product->load('category');
        $product->image_url = $product->image ? asset('storage/' . $product->image) : null;
        $product->is_low_stock = $product->isLowStock();

        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        if ($product->image && !filter_var($product->image, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return response()->json(['message' => 'Product deleted.']);
    }

    public function lowStock()
    {
        $products = Product::with('category')
            ->whereColumn('stock', '<=', 'low_stock_threshold')
            ->get();

        return response()->json($products);
    }
}