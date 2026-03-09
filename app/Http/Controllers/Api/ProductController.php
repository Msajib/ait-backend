<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductStat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * List all products.
     * GET /api/products
     */
    public function index(): JsonResponse
    {
        $products = Product::all();

        return response()->json([
            'data' => $products,
        ]);
    }

    /**
     * Show a single product with today's stats.
     * GET /api/product/{id}
     */
    public function show(int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $stats = $this->getTodayStats($product);

        return response()->json([
            'data' => array_merge($product->toArray(), [
                'views_today' => $stats->views_today,
                'purchases_today' => $stats->purchases_today,
            ]),
        ]);
    }

    /**
     * Track a product view event.
     * POST /api/product/view
     *
     * Body: { "product_id": 1 }
     */
    public function trackView(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $stats = $this->getTodayStats($product);

        $stats->increment('views_today');

        return response()->json([
            'message' => 'Product view recorded.',
            'product_id' => $product->id,
            'views_today' => $stats->fresh()->views_today,
            'purchases_today' => $stats->purchases_today,
        ]);
    }

    /**
     * Track a product purchase / add-to-cart event.
     * POST /api/product/purchase
     *
     * Body: { "product_id": 1 }
     */
    public function trackPurchase(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $stats = $this->getTodayStats($product);

        $stats->increment('purchases_today');

        return response()->json([
            'message' => 'Product purchase recorded.',
            'product_id' => $product->id,
            'views_today' => $stats->views_today,
            'purchases_today' => $stats->fresh()->purchases_today,
        ]);
    }

    /**
     * Get today's stats for a product.
     * GET /api/product/{id}/stats
     */
    public function stats(int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $stats = $this->getTodayStats($product);

        return response()->json([
            'product_id' => $product->id,
            'views_today' => $stats->views_today,
            'purchases_today' => $stats->purchases_today,
        ]);
    }

    /**
     * Get or create today's stats record for a product.
     */
    private function getTodayStats(Product $product): ProductStat
    {
        return ProductStat::firstOrCreate(
            [
                'product_id' => $product->id,
                'date' => today()->toDateString(),
            ],
            [
                'views_today' => 0,
                'purchases_today' => 0,
            ]
        );
    }
}
