<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'sort_price' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $products = Product::query()
            ->when(
                $validated['search'] ?? null,
                fn ($query, $search) => $query->where('name', 'like', "%{$search}%")
            )
            ->when(
                $validated['sort_price'] ?? null,
                fn ($query, $direction) => $query->orderBy('price', $direction),
                fn ($query) => $query->latest()
            )
            ->paginate($validated['per_page'] ?? 10)
            ->withQueryString();

        return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => $products->items(),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
            'links' => [
                'first' => $products->url(1),
                'last' => $products->url($products->lastPage()),
                'previous' => $products->previousPageUrl(),
                'next' => $products->nextPageUrl(),
            ],
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        $validated['picture'] = $request->file('picture')->store('products', 'public');

        $product = Product::create($validated);

        return response()->json([
            'message' => 'Product created successfully',
            'data' => $product,
        ], 201);
    }

    public function show(Product $product)
    {
        return response()->json([
            'message' => 'Product retrieved successfully',
            'data' => $product,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();
        $oldPicture = null;

        if ($request->hasFile('picture')) {
            $oldPicture = $product->getRawOriginal('picture');
            $validated['picture'] = $request->file('picture')->store('products', 'public');
        }

        $product->update($validated);

        if ($oldPicture) {
            Storage::disk('public')->delete($oldPicture);
        }

        return response()->json([
            'message' => 'Product updated successfully',
            'data' => $product->fresh(),
        ]);
    }

    public function destroy(Product $product)
    {
        $picture = $product->getRawOriginal('picture');

        if ($picture && Storage::disk('public')->exists($picture)) {
            Storage::disk('public')->delete($picture);
        }

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully',
        ]);
    }
}
