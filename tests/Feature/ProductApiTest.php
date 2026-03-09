<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductStat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a test product
        $this->product = Product::create([
            'shopify_product_id' => 'gid://shopify/Product/9999',
            'title' => 'Test Product',
            'price' => 19.99,
            'description' => 'A test description',
        ]);
    }

    public function test_can_list_all_products(): void
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
                 ->assertJsonPath('data.0.id', $this->product->id)
                 ->assertJsonPath('data.0.title', 'Test Product');
    }

    public function test_can_track_product_view(): void
    {
        // Assert no stats initially
        $this->assertDatabaseMissing('product_stats', [
            'product_id' => $this->product->id,
        ]);

        $response = $this->postJson('/api/product/view', [
            'product_id' => $this->product->id,
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'message' => 'Product view recorded.',
                     'product_id' => $this->product->id,
                     'views_today' => 1,
                     'purchases_today' => 0,
                 ]);

        // Assert record created
        $this->assertDatabaseHas('product_stats', [
            'product_id' => $this->product->id,
            'views_today' => 1,
            'purchases_today' => 0,
        ]);

        // Tracking again should increment views
        $this->postJson('/api/product/view', ['product_id' => $this->product->id]);
        
        $this->assertDatabaseHas('product_stats', [
            'product_id' => $this->product->id,
            'views_today' => 2,
        ]);
    }

    public function test_can_track_product_purchase(): void
    {
        $response = $this->postJson('/api/product/purchase', [
            'product_id' => $this->product->id,
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'message' => 'Product purchase recorded.',
                     'product_id' => $this->product->id,
                     'views_today' => 0,
                     'purchases_today' => 1,
                 ]);

        $this->assertDatabaseHas('product_stats', [
            'product_id' => $this->product->id,
            'purchases_today' => 1,
            'views_today' => 0,
        ]);
    }

    public function test_can_get_product_stats(): void
    {
        // Track 3 views and 1 purchase
        $this->postJson('/api/product/view', ['product_id' => $this->product->id]);
        $this->postJson('/api/product/view', ['product_id' => $this->product->id]);
        $this->postJson('/api/product/view', ['product_id' => $this->product->id]);
        $this->postJson('/api/product/purchase', ['product_id' => $this->product->id]);

        $response = $this->getJson("/api/product/{$this->product->id}/stats");

        $response->assertStatus(200)
                 ->assertJson([
                     'product_id' => $this->product->id,
                     'views_today' => 3,
                     'purchases_today' => 1,
                 ]);
    }
    
    public function test_view_fails_with_invalid_product_id(): void
    {
        $response = $this->postJson('/api/product/view', [
            'product_id' => 99999, // Doesn't exist
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['product_id']);
    }
}
