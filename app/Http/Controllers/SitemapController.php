<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        try {
            $categories = Category::where('status', 'active')
                ->orderBy('display_order')
                ->get();

            $products = Product::where('status', 'active')
                ->orderByDesc('updated_at')
                ->get(['id', 'name', 'slug', 'updated_at']);

            $xml = view('sitemap.xml', compact('categories', 'products'))->render();

            return response($xml, 200, [
                'Content-Type' => 'application/xml; charset=UTF-8',
            ]);
        } catch (\Throwable $e) {
            error_log('Sitemap render error: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
            throw $e;
        }
    }
}
