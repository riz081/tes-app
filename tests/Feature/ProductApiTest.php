<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_product(): void
    {
        Storage::fake('public');

        $response = $this->post('/api/products', [
            'name' => 'Keyboard Mechanical',
            'description' => 'Keyboard wireless',
            'picture' => UploadedFile::fake()->image('keyboard.jpg'),
            'price' => 350000,
            'stock' => 10,
        ], ['Accept' => 'application/json']);

        $response
            ->assertCreated()
            ->assertJsonPath('message', 'Product created successfully')
            ->assertJsonPath('data.name', 'Keyboard Mechanical')
            ->assertJsonPath('data.price', 350000)
            ->assertJsonPath('data.stock', 10);

        $product = Product::firstOrFail();

        Storage::disk('public')->assertExists($product->getRawOriginal('picture'));
    }

    public function test_it_rejects_invalid_product_data(): void
    {
        $this->postJson('/api/products', [
            'description' => 'Invalid product',
            'price' => 0,
            'stock' => -1,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'picture', 'price', 'stock']);
    }

    public function test_it_returns_a_clear_error_when_product_is_not_found(): void
    {
        $this->getJson('/api/products/999')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Product not found']);
    }

    public function test_it_can_search_sort_and_paginate_products(): void
    {
        Product::create([
            'name' => 'Keyboard Basic',
            'description' => 'Basic keyboard',
            'picture' => 'products/basic.jpg',
            'price' => 100000,
            'stock' => 5,
        ]);

        Product::create([
            'name' => 'Keyboard Pro',
            'description' => 'Pro keyboard',
            'picture' => 'products/pro.jpg',
            'price' => 500000,
            'stock' => 2,
        ]);

        Product::create([
            'name' => 'Mouse',
            'description' => 'Wireless mouse',
            'picture' => 'products/mouse.jpg',
            'price' => 200000,
            'stock' => 8,
        ]);

        $this->getJson('/api/products?search=Keyboard&sort_price=desc&per_page=1')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Keyboard Pro')
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.total', 2);
    }

    public function test_it_updates_a_product(): void
    {
        $product = Product::create([
            'name' => 'Old Product',
            'description' => 'Old description',
            'picture' => 'products/old.jpg',
            'price' => 100000,
            'stock' => 1,
        ]);

        $this->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Product',
            'description' => 'Updated description',
            'price' => 150000,
            'stock' => 3,
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Product updated successfully')
            ->assertJsonPath('data.name', 'Updated Product');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product',
            'stock' => 3,
        ]);
    }

    public function test_it_deletes_a_product_and_its_picture(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/product.jpg', 'image');

        $product = Product::create([
            'name' => 'Product',
            'description' => 'Description',
            'picture' => 'products/product.jpg',
            'price' => 100000,
            'stock' => 1,
        ]);

        $this->deleteJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertExactJson(['message' => 'Product deleted successfully']);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing('products/product.jpg');
    }
}
