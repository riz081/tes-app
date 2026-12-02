<?php

namespace App\OpenApi;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Product REST API",
 *     description="Dokumentasi CRUD produk, upload gambar, pencarian, pagination, dan sorting harga."
 * )
 *
 * @OA\Server(
 *     url="http://127.0.0.1:8000",
 *     description="Local development server"
 * )
 *
 * @OA\Tag(
 *     name="Products",
 *     description="Product management endpoints"
 * )
 *
 * @OA\Schema(
 *     schema="Product",
 *     type="object",
 *     required={"id", "name", "picture", "description", "price", "stock"},
 *
 *     @OA\Property(property="id", type="integer", format="int64", example=1),
 *     @OA\Property(property="name", type="string", example="Keyboard Mechanical"),
 *     @OA\Property(property="picture", type="string", format="uri", example="http://127.0.0.1:8000/storage/products/keyboard.jpg"),
 *     @OA\Property(property="description", type="string", example="Keyboard wireless"),
 *     @OA\Property(property="price", type="number", format="float", minimum=0, exclusiveMinimum=true, example=350000),
 *     @OA\Property(property="stock", type="integer", minimum=0, example=10)
 * )
 *
 * @OA\Schema(
 *     schema="ProductResponse",
 *     type="object",
 *     required={"message", "data"},
 *
 *     @OA\Property(property="message", type="string", example="Product retrieved successfully"),
 *     @OA\Property(property="data", ref="#/components/schemas/Product")
 * )
 *
 * @OA\Schema(
 *     schema="PaginationMeta",
 *     type="object",
 *     required={"current_page", "last_page", "per_page", "total"},
 *
 *     @OA\Property(property="current_page", type="integer", example=1),
 *     @OA\Property(property="last_page", type="integer", example=2),
 *     @OA\Property(property="per_page", type="integer", example=10),
 *     @OA\Property(property="total", type="integer", example=15)
 * )
 *
 * @OA\Schema(
 *     schema="PaginationLinks",
 *     type="object",
 *
 *     @OA\Property(property="first", type="string", format="uri"),
 *     @OA\Property(property="last", type="string", format="uri"),
 *     @OA\Property(property="previous", type="string", format="uri", nullable=true),
 *     @OA\Property(property="next", type="string", format="uri", nullable=true)
 * )
 *
 * @OA\Schema(
 *     schema="ProductListResponse",
 *     type="object",
 *     required={"message", "data", "meta", "links"},
 *
 *     @OA\Property(property="message", type="string", example="Products retrieved successfully"),
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Product")),
 *     @OA\Property(property="meta", ref="#/components/schemas/PaginationMeta"),
 *     @OA\Property(property="links", ref="#/components/schemas/PaginationLinks")
 * )
 *
 * @OA\Schema(
 *     schema="UpdateProductRequest",
 *     type="object",
 *     required={"name", "description", "price", "stock"},
 *
 *     @OA\Property(property="name", type="string", maxLength=255, example="Keyboard Mechanical Pro"),
 *     @OA\Property(property="description", type="string", example="Keyboard wireless terbaru"),
 *     @OA\Property(property="price", type="number", format="float", minimum=0, exclusiveMinimum=true, example=450000),
 *     @OA\Property(property="stock", type="integer", minimum=0, example=8)
 * )
 *
 * @OA\Schema(
 *     schema="ErrorResponse",
 *     type="object",
 *     required={"message"},
 *
 *     @OA\Property(property="message", type="string", example="Product not found")
 * )
 *
 * @OA\Schema(
 *     schema="ValidationErrorResponse",
 *     type="object",
 *     required={"message", "errors"},
 *
 *     @OA\Property(property="message", type="string", example="The name field is required."),
 *     @OA\Property(
 *         property="errors",
 *         type="object",
 *
 *         @OA\AdditionalProperties(type="array", @OA\Items(type="string"))
 *     )
 * )
 */
class ProductApi
{
    /**
     * @OA\Get(
     *     path="/api/products",
     *     operationId="listProducts",
     *     tags={"Products"},
     *     summary="Menampilkan semua produk",
     *
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Cari berdasarkan nama produk",
     *
     *         @OA\Schema(type="string", maxLength=255)
     *     ),
     *
     *     @OA\Parameter(
     *         name="sort_price",
     *         in="query",
     *         description="Urutkan berdasarkan harga",
     *
     *         @OA\Schema(type="string", enum={"asc", "desc"})
     *     ),
     *
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *
     *         @OA\Schema(type="integer", minimum=1, maximum=100, default=10)
     *     ),
     *
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *
     *         @OA\Schema(type="integer", minimum=1, default=1)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Products retrieved successfully",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ProductListResponse")
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Invalid query parameter",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ValidationErrorResponse")
     *     )
     * )
     */
    public function index(): void {}

    /**
     * @OA\Post(
     *     path="/api/products",
     *     operationId="createProduct",
     *     tags={"Products"},
     *     summary="Menambahkan produk",
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *
     *             @OA\Schema(
     *                 required={"name", "picture", "description", "price", "stock"},
     *
     *                 @OA\Property(property="name", type="string", maxLength=255, example="Keyboard Mechanical"),
     *                 @OA\Property(property="picture", type="string", format="binary"),
     *                 @OA\Property(property="description", type="string", example="Keyboard wireless"),
     *                 @OA\Property(property="price", type="number", format="float", minimum=0, exclusiveMinimum=true, example=350000),
     *                 @OA\Property(property="stock", type="integer", minimum=0, example=10)
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Product created successfully",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ProductResponse")
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Invalid product data",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ValidationErrorResponse")
     *     )
     * )
     */
    public function store(): void {}

    /**
     * @OA\Get(
     *     path="/api/products/{id}",
     *     operationId="showProduct",
     *     tags={"Products"},
     *     summary="Menampilkan detail produk",
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer", format="int64", minimum=1)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Product retrieved successfully",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ProductResponse")
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Product not found",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function show(): void {}

    /**
     * @OA\Put(
     *     path="/api/products/{id}",
     *     operationId="updateProduct",
     *     tags={"Products"},
     *     summary="Memperbarui produk",
     *     description="Request JSON mempertahankan gambar lama. Untuk mengganti gambar multipart, gunakan POST dengan field _method=PUT seperti contoh di README.",
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer", format="int64", minimum=1)
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(ref="#/components/schemas/UpdateProductRequest")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Product updated successfully",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ProductResponse")
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Product not found",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Invalid product data",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ValidationErrorResponse")
     *     )
     * )
     */
    public function update(): void {}

    /**
     * @OA\Delete(
     *     path="/api/products/{id}",
     *     operationId="deleteProduct",
     *     tags={"Products"},
     *     summary="Menghapus produk",
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer", format="int64", minimum=1)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Product deleted successfully",
     *
     *         @OA\JsonContent(
     *             required={"message"},
     *
     *             @OA\Property(property="message", type="string", example="Product deleted successfully")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Product not found",
     *
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     */
    public function destroy(): void {}
}
