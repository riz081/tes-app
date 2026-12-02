<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(Product::latest()->get());
    }

    public function create()
    {
        return response()->json(['message' => 'Use POST /api/products to create a product.'], 405);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $validated['picture'] = $request->file('picture')->store('products', 'public');

        $product = Product::create($validated);

        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }

    public function edit(Product $product)
    {
        return response()->json(['message' => 'Use PUT or PATCH /api/products/'.$product->id.' to update a product.'], 405);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('picture')) {
            $oldPicture = $product->getRawOriginal('picture');

            if ($oldPicture && Storage::disk('public')->exists($oldPicture)) {
                Storage::disk('public')->delete($oldPicture);
            }

            $validated['picture'] = $request->file('picture')->store('products', 'public');
        }

        $product->update($validated);

        return response()->json($product->fresh());
    }

    public function destroy(Product $product)
    {
        $picture = $product->getRawOriginal('picture');

        if ($picture && Storage::disk('public')->exists($picture)) {
            Storage::disk('public')->delete($picture);
        }

        $product->delete();

        return response()->noContent();
    }
}
