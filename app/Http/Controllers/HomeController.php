<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $products = $this->filteredProductsQuery($request)->get();
        $heroProduct = Product::with('category')
            ->where('title', 'like', '%ProBook%')
            ->first() ?? Product::with('category')->latest()->first();

        $spotlightProducts = Product::with('category')
            ->whereIn('title', [
                'StudioQuiet ANC Headphones',
                'UltraView 27" 4K USB-C Monitor',
            ])
            ->get();

        Log::info('Storefront homepage rendered', [
            'featured_products' => $products->count(),
            'category_filter' => $request->query('category'),
            'search_query' => $request->query('q'),
        ]);

        return view('front.index', [
            'products' => $products,
            'heroProduct' => $heroProduct,
            'spotlightProducts' => $spotlightProducts,
            'activeCategory' => $request->query('category'),
            'searchQuery' => $request->query('q', ''),
            'activeSort' => $request->query('sort', 'newest'),
        ]);
    }

    public function shop(Request $request)
    {
        $products = $this->filteredProductsQuery($request)->get();
        $selectedCategory = $request->filled('category')
            ? Category::find($request->query('category'))
            : null;

        Log::info('Shop catalog viewed', [
            'results' => $products->count(),
            'category_id' => $request->query('category'),
            'search_query' => $request->query('q'),
            'sort' => $request->query('sort', 'newest'),
        ]);

        return view('front.shop', [
            'products' => $products,
            'selectedCategory' => $selectedCategory,
            'activeCategory' => $request->query('category'),
            'searchQuery' => $request->query('q', ''),
            'activeSort' => $request->query('sort', 'newest'),
        ]);
    }

    public function productDetail($id)
    {
        $product = Product::with('category')->find($id);
        if (! $product) {
            Log::warning('Requested product not found', ['product_id' => $id]);
            abort(404);
        }

        $relatedProducts = Product::with('category')
            ->where('id', '!=', $product->id)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$product->category_id])
            ->latest()
            ->take(4)
            ->get();

        Log::info('Product detail viewed', [
            'product_id' => $product->id,
            'title' => $product->title,
        ]);

        return view('front.product_detail', compact('product', 'relatedProducts'));
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:120',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
        ]);

        DB::table('contacts')->insert([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Log::info('Customer contact inquiry submitted', [
            'email' => $validated['email'],
            'subject' => $validated['subject'],
        ]);

        return redirect(url('/#contact'))->with('contact_success', 'Thanks! Your message has been received and our support team will reply shortly.');
    }

    private function filteredProductsQuery(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('category')) {
            $query->where('category_id', (int) $request->query('category'));
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($sub) use ($term): void {
                $sub->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('keywords', 'like', "%{$term}%");
            });
        }

        return match ($request->query('sort')) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'discount' => $query->orderBy('discount', 'desc'),
            default => $query->orderBy('id', 'asc'),
        };
    }
}
