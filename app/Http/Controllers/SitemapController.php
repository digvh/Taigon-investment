<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function index(): Response
    {
        try {
            $urls = [
                ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
                ['loc' => route('products.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
                ['loc' => route('services.create'), 'changefreq' => 'weekly', 'priority' => '0.8'],
                ['loc' => route('quotations.create'), 'changefreq' => 'weekly', 'priority' => '0.8'],
                ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.6'],
                ['loc' => route('contact'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ];

            $categories = Category::where('status', 'active')
                ->orderBy('display_order')
                ->get(['id', 'categories_name', 'updated_at']);

            foreach ($categories as $category) {
                try {
                    $slug = trim((string) ($category->seo_slug ?? ''));
                    if ($slug === '') {
                        continue;
                    }
                    $urls[] = [
                        'loc' => route('products.category', $slug),
                        'lastmod' => $this->formatLastMod($category->updated_at),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                } catch (\Throwable $e) {
                    error_log('Sitemap category skipped: ' . $e->getMessage());
                }
            }

            $products = Product::where('status', 'active')
                ->orderByDesc('updated_at')
                ->get(['id', 'name', 'slug', 'updated_at']);

            foreach ($products as $product) {
                try {
                    if (empty($product->getRouteKey())) {
                        continue;
                    }
                    $urls[] = [
                        'loc' => route('products.show', $product),
                        'lastmod' => $this->formatLastMod($product->updated_at),
                        'changefreq' => 'weekly',
                        'priority' => '0.9',
                    ];
                } catch (\Throwable $e) {
                    error_log('Sitemap product skipped: ' . $e->getMessage());
                }
            }

            $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
            $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
            foreach ($urls as $entry) {
                $loc = htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $xml .= "    <url>\n";
                $xml .= "        <loc>{$loc}</loc>\n";
                if (!empty($entry['lastmod'])) {
                    $lastmod = htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                    $xml .= "        <lastmod>{$lastmod}</lastmod>\n";
                }
                $xml .= "        <changefreq>{$entry['changefreq']}</changefreq>\n";
                $xml .= "        <priority>{$entry['priority']}</priority>\n";
                $xml .= "    </url>\n";
            }
            $xml .= "</urlset>\n";

            return response($xml, 200, [
                'Content-Type' => 'application/xml; charset=UTF-8',
            ]);
        } catch (\Throwable $e) {
            error_log('Sitemap fatal error: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
            throw $e;
        }
    }

    private function formatLastMod($value): ?string
    {
        if (empty($value)) {
            return null;
        }
        try {
            if ($value instanceof \DateTimeInterface) {
                return $value->format(DATE_ATOM);
            }
            return Carbon::parse((string) $value)->toAtomString();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
