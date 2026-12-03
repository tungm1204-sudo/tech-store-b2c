<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;

/**
 * Điều khiển Trang chủ & chuyển đổi ngôn ngữ (Phụ trách trang chủ: Tuyến).
 */
class HomeController extends Controller
{
    public function index()
    {
        $categories = collect();
        $brands = collect();
        $categoryThumbs = [];
        $sections = [];
        $heroDeal = null;

        if (Schema::hasTable('categories')) {
            $categories = Category::query()
                ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
                ->orderBy('name')
                ->get();
        }

        if (Schema::hasTable('brands')) {
            $brands = Brand::query()
                ->whereHas('products', fn ($q) => $q->where('is_active', true))
                ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
                ->orderByDesc('products_count')
                ->get();
        }

        if (Schema::hasTable('products')) {
            $fallbackThumbs = Product::query()
                ->where('is_active', true)
                ->whereNotNull('thumbnail')
                ->orderByDesc('is_featured')
                ->orderBy('id')
                ->get(['category_id', 'thumbnail'])
                ->unique('category_id')
                ->pluck('thumbnail', 'category_id');

            foreach ($categories as $category) {
                $catImage = 'images/categories/' . $category->slug . '.jpg';
                $categoryThumbs[$category->id] = file_exists(public_path($catImage))
                    ? $catImage
                    : $fallbackThumbs->get($category->id);
            }

            $base = Product::with(['brand', 'category'])
                ->withCount('approvedReviews')
                ->withAvg('approvedReviews', 'rating')
                ->where('is_active', true);

            // Giảm giá sâu nhất: tỷ lệ (giá gốc - giá khuyến mãi) / giá gốc lớn nhất
            $topDiscount = (clone $base)
                ->whereNotNull('sale_price')
                ->where('sale_price', '>', 0)
                ->whereColumn('sale_price', '<', 'price')
                ->orderByRaw('(price - sale_price) / price DESC')
                ->take(4)
                ->get();

            $bestSellers = (clone $base)->orderByDesc('sold_count')->take(4)->get();
            $featured = (clone $base)->where('is_featured', true)->take(4)->get();

            $heroDeal = $topDiscount->first();

            $sections = [
                ['title' => __('shop.sec_discount_title'), 'subtitle' => __('shop.sec_discount_sub'), 'icon' => 'bi-lightning-charge-fill text-danger', 'query' => ['sort' => 'newest'], 'items' => $topDiscount],
                ['title' => __('shop.sec_bestseller_title'), 'subtitle' => __('shop.sec_bestseller_sub'), 'icon' => 'bi-fire text-warning', 'query' => ['sort' => 'bestseller'], 'items' => $bestSellers],
                ['title' => __('shop.sec_featured_title'), 'subtitle' => __('shop.sec_featured_sub'), 'icon' => 'bi-award-fill text-primary', 'query' => [], 'items' => $featured],
            ];
        }

        return view('home', compact('categories', 'categoryThumbs', 'sections', 'brands', 'heroDeal'));
    }

    public function switchLocale(string $locale)
    {
        if (in_array($locale, ['vi', 'en'], true)) {
            session(['app_locale' => $locale]);
        }

        return back();
    }

    public function health()
    {
        return response()->json([
            'status' => 'ok',
            'app' => config('app.name', 'TechStore B2C'),
        ]);
    }
}
