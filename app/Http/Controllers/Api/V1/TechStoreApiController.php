<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Services\AiAdvisorService;
use Illuminate\Http\Request;

/**
 * RESTful JSON API v1 (Phụ trách: Nguyễn Minh Tự - 20232059)
 */
class TechStoreApiController extends Controller
{
    private const PUBLIC_PRODUCT_COLUMNS = [
        'id',
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'price',
        'sale_price',
        'stock_quantity',
        'sold_count',
        'thumbnail',
        'short_description',
        'cpu',
        'ram',
        'rom',
        'gpu',
        'screen',
        'battery',
        'usage_type',
        'warranty_months',
        'is_featured',
    ];

    public function products(Request $request)
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string', 'max:80'],
            'q'        => ['nullable', 'string', 'max:120'],
        ]);

        $query = Product::query()
            ->select(self::PUBLIC_PRODUCT_COLUMNS)
            ->with(['category:id,name,slug', 'brand:id,name,slug'])
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'rating')
            ->where('is_active', true);

        if (! empty($filters['category'])) {
            $categorySlug = trim($filters['category']);
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }
        if (! empty($filters['q'])) {
            $keyword = trim($filters['q']);
            $query->where('name', ts_like_operator(), '%' . $keyword . '%');
        }

        return response()->json([
            'status' => 'success',
            'data'   => $query->orderByDesc('sold_count')->paginate(12),
        ]);
    }

    public function showProduct(string $slug)
    {
        $product = Product::query()
            ->select(array_merge(self::PUBLIC_PRODUCT_COLUMNS, ['description']))
            ->with([
                'category:id,name,slug',
                'brand:id,name,slug',
                'variants:id,product_id,variant_name,color,ram,rom,price_adjustment,stock_quantity',
                'approvedReviews.user:id,name',
            ])
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json(['status' => 'success', 'data' => $product]);
    }

    public function stats()
    {
        return response()->json([
            'status' => 'success',
            'data'   => [
                'total_products'    => Product::where('is_active', true)->count(),
                'total_orders'      => Order::where('status', '!=', 'cancelled')->count(),
                'total_revenue_vnd' => (float) Order::where('status', '!=', 'cancelled')->sum('total_amount'),
                'avg_rating'        => round((float) Review::where('is_approved', true)->avg('rating'), 2),
                'total_reviews'     => Review::where('is_approved', true)->count(),
            ],
        ]);
    }

    public function recommend(Request $request, AiAdvisorService $advisor)
    {
        $data = $request->validate([
            'category'   => ['nullable', 'string', 'max:60'],
            'budget'     => ['nullable', 'numeric', 'min:0', 'max:500000000'],
            'usage_type' => ['nullable', 'string', 'max:40'],
            'brand'      => ['nullable', 'string', 'max:60'],
        ]);

        $results = $advisor->recommend(
            $data['category'] ?? 'all',
            (float) ($data['budget'] ?? 35000000),
            $data['usage_type'] ?? 'all',
            $data['brand'] ?? null
        );

        return response()->json(['status' => 'success', 'data' => $results]);
    }

    public function trackOrder(Request $request, string $orderCode)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        $query = Order::with('items')
            ->where('order_code', $orderCode);

        if (! $user->isStaffOrAdmin()) {
            $query->where('user_id', $user->id);
        }

        $order = $query->first(['id', 'user_id', 'order_code', 'status', 'payment_method', 'payment_status', 'total_amount', 'created_at', 'delivered_at']);

        if (! $order) {
            return response()->json(['status' => 'error', 'message' => 'Không tìm thấy đơn hàng'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $order]);
    }
}
