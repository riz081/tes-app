<?php

namespace Tests\Feature;

use Tests\TestCase;

class SwaggerDocumentationTest extends TestCase
{
    public function test_swagger_ui_is_available(): void
    {
        $this->get('/api/documentation')
            ->assertOk()
            ->assertSee('Product REST API Documentation')
            ->assertSee('tryItOutEnabled: true', false)
            ->assertSee('supportedSubmitMethods:', false);
    }

    public function test_openapi_document_contains_product_endpoints(): void
    {
        $this->getJson('/docs')
            ->assertOk()
            ->assertJsonPath('info.title', 'Product REST API')
            ->assertJsonStructure([
                'paths' => [
                    '/api/products' => ['get', 'post'],
                    '/api/products/{id}' => ['get', 'put', 'delete'],
                ],
            ]);
    }
}
