<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::latest()->take(6)->get();

        Log::info('Storefront homepage rendered', [
            'featured_products' => $products->count(),
        ]);

        return view('front.index', compact('products'));
    }

    public function productDetail($id)
    {
        $product = Product::find($id);
        if (! $product) {
            Log::warning('Requested product not found', ['product_id' => $id]);
            abort(404);
        }

        Log::info('Product detail viewed', [
            'product_id' => $product->id,
            'title' => $product->title,
        ]);

        return view('front.product_detail', compact('product'));
    }
}
