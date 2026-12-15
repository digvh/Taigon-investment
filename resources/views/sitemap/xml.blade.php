{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route('products.index') }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('services.create') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('quotations.create') }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('about') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
    <url>
        <loc>{{ route('contact') }}</loc>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
@foreach($categories as $category)
@php
    $catSlug = trim((string) ($category->seo_slug ?? ''));
    $catUpdated = null;
    try {
        if (!empty($category->updated_at)) {
            $catUpdated = $category->updated_at instanceof \DateTimeInterface
                ? $category->updated_at->format(DATE_ATOM)
                : \Illuminate\Support\Carbon::parse((string) $category->updated_at)->toAtomString();
        }
    } catch (\Throwable $e) {
        $catUpdated = null;
    }
@endphp
@if($catSlug !== '')
    <url>
        <loc>{{ route('products.category', $catSlug) }}</loc>
        @if($catUpdated)<lastmod>{{ $catUpdated }}</lastmod>@endif
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
@endif
@endforeach
@foreach($products as $product)
@php
    $prodKey = $product->getRouteKey();
    $prodUpdated = null;
    try {
        if (!empty($product->updated_at)) {
            $prodUpdated = $product->updated_at instanceof \DateTimeInterface
                ? $product->updated_at->format(DATE_ATOM)
                : \Illuminate\Support\Carbon::parse((string) $product->updated_at)->toAtomString();
        }
    } catch (\Throwable $e) {
        $prodUpdated = null;
    }
@endphp
@if(!empty($prodKey))
    <url>
        <loc>{{ route('products.show', $product) }}</loc>
        @if($prodUpdated)<lastmod>{{ $prodUpdated }}</lastmod>@endif
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
@endif
@endforeach
</urlset>
