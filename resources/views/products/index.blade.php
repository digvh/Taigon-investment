@extends('layouts.app')

@php
    $rawCat = request('category');
    $activeCatName = isset($activeCategory)
        ? (string) $activeCategory->categories_name
        : (is_scalar($rawCat) ? (string) $rawCat : '');
    $seoTitle = $activeCatName !== ''
        ? "{$activeCatName} in Arusha & Tanzania - Taigon Investments"
        : 'IT Hardware & Electronics Catalogue - Taigon Investments';
    $seoDescription = isset($activeCategory) && !empty($activeCategory->description)
        ? (string) $activeCategory->description
        : ($activeCatName !== ''
            ? "Shop genuine {$activeCatName} with local warranty and fast delivery across Arusha and Tanzania."
            : 'Browse laptops, servers, CCTV systems, networking hardware, printers, and IT spares at Taigon Investments Tanzania.');
    $activeCatSlug = isset($activeCategory) ? trim((string) ($activeCategory->seo_slug ?? '')) : '';
    $canonicalHref = ($activeCatSlug !== '')
        ? route('products.category', $activeCatSlug)
        : route('products.index');
@endphp

@section('title', $seoTitle)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($seoDescription), 158))
@section('meta_keywords', implode(', ', array_filter([$activeCatName ?: 'IT Hardware Catalogue', 'Taigon Investments Tanzania', 'Arusha Electronics', 'Laptops CCTV Networking Printers Spares'])))
@section('canonical_url', $canonicalHref)

@push('structured_data')
@php
    $catBreadcrumbs = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_values(array_filter([
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => route('products.index')],
            $activeCatName !== '' ? ['@type' => 'ListItem', 'position' => 3, 'name' => $activeCatName, 'item' => $canonicalHref] : null,
        ])),
    ];
    $collectionListItems = [];
    foreach ($products as $idx => $prod) {
        $collectionListItems[] = [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'url' => route('products.show', $prod),
            'name' => $prod->name,
        ];
    }
    $collectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $seoTitle,
        'description' => \Illuminate\Support\Str::limit(strip_tags($seoDescription), 158),
        'url' => $canonicalHref,
        'mainEntity' => [
            '@type' => 'ItemList',
            'numberOfItems' => count($collectionListItems),
            'itemListElement' => $collectionListItems,
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($catBreadcrumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
<script type="application/ld+json">{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
<nav aria-label="Breadcrumb" style="font-size:0.84rem; color:var(--text-light); margin-bottom:1rem; display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
    <a href="{{ route('home') }}" style="color:var(--text-light); text-decoration:none;">Home</a>
    <span>/</span>
    <a href="{{ route('products.index') }}" style="color:{{ $activeCatName ? 'var(--text-light)' : 'var(--emerald-bright)' }}; text-decoration:none;">Products</a>
    @if($activeCatName)
        <span>/</span>
        <span style="color:var(--emerald-bright); font-weight:600;">{{ $activeCatName }}</span>
    @endif
</nav>
<style>
    /* ============================================================
       LAYOUT & SIDEBAR
       ============================================================ */
    .product-layout {
        display: flex;
        gap: 2rem;
    }
    .product-sidebar {
        width: 280px;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }
    .product-main {
        flex: 1;
        min-width: 0;
    }

    /* Filter Toggle (mobile) */
    .filter-toggle {
        display: none;
        width: 100%;
        padding: 0.75rem 1rem;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: var(--radius-md);
        font-weight: 600;
        cursor: pointer;
        margin-bottom: 1rem;
        transition: background 0.2s;
    }
    .filter-toggle:hover {
        background: var(--primary-dark);
    }
    .filter-toggle i {
        margin-right: 0.5rem;
    }

    /* ============================================================
       CATEGORY LIST
       ============================================================ */
    .category-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1.25rem;
        color: var(--text-mid);
        text-decoration: none;
        transition: all 0.2s;
    }
    .category-link i {
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
        transition: transform 0.3s;
    }
    .category-link:hover i {
        transform: scale(1.1) rotate(5deg);
    }
    .category-link .badge {
        margin-left: auto;
        background: var(--surface-muted);
        padding: 0.2rem 0.6rem;
        border-radius: 20px;
        font-size: 0.7rem;
        color: var(--text-light);
        transition: all 0.2s;
    }
    .category-link.active {
        font-weight: 600;
        color: var(--primary);
    }
    .category-link.active .badge {
        background: var(--primary);
        color: white;
    }

    /* ============================================================
       FILTER BAR
       ============================================================ */
    .filter-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding: 1rem 1.25rem;
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
    }
    .filter-bar .count {
        font-size: 0.85rem;
        color: var(--text-mid);
    }
    .filter-bar .count strong {
        color: var(--text-dark);
    }
    .sort-select {
        padding: 0.5rem 1rem;
        border: 1.5px solid var(--glass-border);
        border-radius: 2rem;
        font-size: 0.85rem;
        background: rgba(255, 255, 255, 0.06);
        color: var(--text-dark);
        cursor: pointer;
    }
    .sort-select:focus {
        outline: none;
        border-color: var(--primary);
    }

    /* ============================================================
       PRODUCTS GRID
       ============================================================ */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.5rem;
    }

    /* ============================================================
       PAGINATION – No arrows, only page numbers
       ============================================================ */
    .pagination-wrap {
        margin-top: 2rem;
        display: flex;
        justify-content: center;
    }
    .pagination-wrap .pagination {
        display: flex;
        gap: 0.25rem;
        flex-wrap: wrap;
        justify-content: center;
        margin: 0;
        padding: 0;
        list-style: none;
    }
    .pagination-wrap .pagination li {
        display: inline-block;
    }
    .pagination-wrap .pagination a,
    .pagination-wrap .pagination span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 0.6rem;
        border-radius: 6px;
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        color: var(--text-mid);
        font-size: 0.85rem;
        transition: all 0.2s;
        text-decoration: none;
        line-height: 1;
    }
    .pagination-wrap .pagination a:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }
    .pagination-wrap .pagination .active span {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        border-color: transparent;
    }
    .pagination-wrap .pagination .disabled span {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* ============================================================
       EMPTY STATE
       ============================================================ */
    .no-products {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
    }
    .no-products i {
        font-size: 4rem;
        color: var(--text-light);
        margin-bottom: 1rem;
    }
    .no-products h3 {
        font-size: 1.2rem;
    }
    .no-products p {
        color: var(--text-mid);
    }
    .no-products .btn-primary {
        margin-top: 1rem;
        display: inline-flex;
    }

    /* ============================================================
       RESPONSIVE
       ============================================================ */
    @media (max-width: 1024px) {
        .product-sidebar {
            width: 100%;
        }
        .product-layout {
            flex-direction: column;
        }
        .products-grid {
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .filter-toggle {
            display: block;
        }
        .product-sidebar {
            display: none;
            margin-bottom: 1.5rem;
        }
        .product-sidebar.open {
            display: block;
        }
        .filter-bar {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-bar .count {
            text-align: center;
        }
        .sort-select {
            width: 100%;
        }
        .products-grid {
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .pagination-wrap .pagination a,
        .pagination-wrap .pagination span {
            min-width: 32px;
            height: 32px;
            font-size: 0.75rem;
            padding: 0 0.4rem;
        }
    }

    @media (max-width: 480px) {
        .products-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        .filter-bar {
            padding: 0.75rem 1rem;
        }
        .pagination-wrap .pagination {
            gap: 0.15rem;
        }
        .pagination-wrap .pagination a,
        .pagination-wrap .pagination span {
            min-width: 28px;
            height: 28px;
            font-size: 0.7rem;
            padding: 0 0.3rem;
        }
        .card-header {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
        .category-link {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }
        .category-link i {
            font-size: 1rem;
            width: 20px;
        }
    }

    /* ============================================================
       CARDS & UTILITY
       ============================================================ */
    .card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        box-shadow: var(--shadow-glass);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .card-header {
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        font-weight: 600;
    }
    .category-list {
        list-style: none;
        padding: 0.5rem 0;
        margin: 0;
    }
    .filter-area {
        padding: 1rem 1.25rem;
    }
    .filter-row {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    .filter-row input {
        flex: 1;
        padding: 0.5rem 1rem;
        background: rgba(15, 23, 42, 0.78);
        color: #f8fafc;
        border: 1.5px solid rgba(148, 163, 184, 0.28);
        border-radius: 12px;
        min-width: 0; /* prevent overflow */
        width: 100%;
        box-sizing: border-box;
    }
    .filter-row input:focus {
        outline: none;
        border-color: var(--primary);
    }
    .filter-btn {
        width: 100%;
        justify-content: center;
    }
    .clear-link {
        display: block;
        text-align: center;
        margin-top: 0.5rem;
        font-size: 0.8rem;
        color: var(--text-mid);
        text-decoration: none;
    }
    .clear-link:hover {
        color: var(--primary);
    }
</style>

<!-- ============================================= -->
<!-- FILTER TOGGLE (mobile) -->
<!-- ============================================= -->
<button class="filter-toggle" id="filterToggle">
    <i class="fas fa-sliders-h"></i> Filters & Categories
</button>

<div class="product-layout">
    <!-- Sidebar -->
    <aside class="product-sidebar" id="productSidebar">
        <!-- Categories -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-folder-tree"></i> Categories
            </div>
            <ul class="category-list">
                <li>
                    <a href="{{ route('products.index') }}" class="category-link {{ !request('category') ? 'active' : '' }}">
                        <i class="fas fa-th-large"></i> All Products
                        <span class="badge">{{ $activeProductCount ?? $categories->sum('products_count') }}</span>
                    </a>
                </li>
                @foreach($categories as $cat)
                    @php
                        $catName = (string) ($cat->categories_name ?? '');
                        $icon = 'fa-folder';
                        if (str_contains($catName, 'Laptops - Dell')) $icon = 'fab fa-dell';
                        elseif (str_contains($catName, 'Laptops - HP')) $icon = 'fab fa-hp';
                        elseif (str_contains($catName, 'Laptops - Lenovo')) $icon = 'fab fa-lenovo';
                        elseif (str_contains($catName, 'Apple MacBook')) $icon = 'fab fa-apple';
                        elseif (str_contains($catName, 'Desktop')) $icon = 'fas fa-desktop';
                        elseif (str_contains($catName, 'Printers')) $icon = 'fas fa-print';
                        elseif (str_contains($catName, 'CCTV')) $icon = 'fas fa-video';
                        elseif (str_contains($catName, 'Network')) $icon = 'fas fa-network-wired';
                        elseif (str_contains($catName, 'Spare Parts')) $icon = 'fas fa-microchip';
                        elseif (str_contains($catName, 'Accessories')) $icon = 'fas fa-mouse';
                        $catSlug = trim((string) ($cat->seo_slug ?? ''));
                        $catHref = $catSlug !== ''
                            ? route('products.category', $catSlug)
                            : route('products.index', ['category' => $catName]);
                    @endphp
                    <li>
                        <a href="{{ $catHref }}"
                           class="category-link {{ ($activeCatName === $catName || (isset($activeCategory) && $activeCategory->id === $cat->id)) ? 'active' : '' }}">
                            <i class="{{ $icon }}"></i>
                            {{ $catName }}
                            <span class="badge">{{ $cat->products_count ?? 0 }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Price & Technical Spec Filters -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-sliders-h"></i> Refine Catalog
            </div>
            <div class="filter-area">
                @php
                    $reqCategory = is_scalar(request('category')) ? (string) request('category') : '';
                    $reqCollection = is_scalar(request('collection')) ? (string) request('collection') : '';
                    $reqSearch = is_scalar(request('search')) ? (string) request('search') : '';
                    $reqBrand = is_scalar(request('brand')) ? (string) request('brand') : '';
                    $reqMinPrice = is_scalar(request('min_price')) ? (string) request('min_price') : '';
                    $reqMaxPrice = is_scalar(request('max_price')) ? (string) request('max_price') : '';
                @endphp
                <form method="GET" action="{{ route('products.index') }}">
                    @if($reqCategory !== '') <input type="hidden" name="category" value="{{ $reqCategory }}"> @endif
                    @if($reqCollection !== '') <input type="hidden" name="collection" value="{{ $reqCollection }}"> @endif

                    <div style="margin-bottom:0.85rem;">
                        <input type="text" name="search" placeholder="Search model, SKU, specs..." value="{{ $reqSearch }}">
                    </div>

                    @if(isset($brands) && count($brands) > 0)
                        <div style="margin-bottom:0.85rem;">
                            <select name="brand">
                                <option value="">All Brands</option>
                                @foreach($brands as $brandName)
                                    <option value="{{ $brandName }}" {{ $reqBrand === (string) $brandName ? 'selected' : '' }}>
                                        {{ $brandName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="filter-row">
                        <input type="number" name="min_price" placeholder="Min Price" value="{{ $reqMinPrice }}">
                        <input type="number" name="max_price" placeholder="Max Price" value="{{ $reqMaxPrice }}">
                    </div>

                    <label style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.85rem; font-size:0.85rem; cursor:pointer;">
                        <input type="checkbox" name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }} style="width:auto;">
                        In Stock Only
                    </label>

                    @if(!empty($specOptions) && is_array($specOptions))
                        <div style="border-top:1px solid rgba(255,255,255,0.08); padding-top:0.85rem; margin-bottom:0.85rem; display:grid; gap:0.65rem;">
                            @foreach($specOptions as $specKey => $specGroup)
                                @if(is_array($specGroup))
                                    @php $selectedSpec = request("spec.{$specKey}"); @endphp
                                    <div>
                                        <label style="font-size:0.78rem; color:var(--text-light); display:block; margin-bottom:0.25rem;">
                                            {{ $specGroup['label'] ?? $specKey }}
                                        </label>
                                        <select name="spec[{{ $specKey }}]">
                                            <option value="">Any {{ $specGroup['label'] ?? $specKey }}</option>
                                            @foreach(($specGroup['values'] ?? []) as $specVal)
                                                <option value="{{ $specVal }}" {{ (is_scalar($selectedSpec) && (string) $selectedSpec === (string) $specVal) ? 'selected' : '' }}>
                                                    {{ $specVal }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <button type="submit" class="btn-primary filter-btn">Apply Filters</button>
                    <a href="{{ route('products.index') }}" class="clear-link">Clear All</a>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="product-main">
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1rem;">
            @foreach(['' => 'All', 'featured' => 'Featured', 'new_arrivals' => 'New Arrivals', 'best_sellers' => 'Best Sellers', 'on_sale' => 'On Sale'] as $colKey => $colLabel)
                <a href="{{ route('products.index', array_merge(request()->except('collection', 'page'), $colKey ? ['collection' => $colKey] : [])) }}"
                   class="nav-link {{ request('collection', '') === $colKey ? 'active' : '' }}"
                   style="border:1px solid rgba(255,255,255,0.12);">
                    {{ $colLabel }}
                </a>
            @endforeach
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <div class="count">
                <i class="fas fa-box"></i> Showing <strong>{{ $products->firstItem() ?? 0 }}</strong> – <strong>{{ $products->lastItem() ?? 0 }}</strong> of <strong>{{ $products->total() }}</strong> products
            </div>
            <div>
                <form method="GET" action="{{ route('products.index') }}" style="display:inline;">
                    @foreach(request()->except('sort') as $key => $value)
                        @if(is_array($value))
                            @foreach($value as $subKey => $subVal)
                                @if(is_scalar($subVal))
                                    <input type="hidden" name="{{ $key }}[{{ $subKey }}]" value="{{ $subVal }}">
                                @endif
                            @endforeach
                        @elseif(is_scalar($value))
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach
                    <select name="sort" onchange="this.form.submit()" class="sort-select">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Latest First</option>
                        <option value="best_selling" {{ request('sort') == 'best_selling' ? 'selected' : '' }}>Best Selling</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Products -->
        @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="pagination-wrap">
                {{ $products->appends(request()->query())->onEachSide(2)->links('vendor.pagination.numbers-only') }}
            </div>
        @else
            <div class="no-products">
                <i class="fas fa-box-open"></i>
                <h3>No products found</h3>
                <p>Try adjusting your filters or browse other categories</p>
                <a href="{{ route('products.index') }}" class="btn-primary">View All Products</a>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('filterToggle');
        const sidebar = document.getElementById('productSidebar');

        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('open');
                this.innerHTML = sidebar.classList.contains('open')
                    ? '<i class="fas fa-times"></i> Close Filters'
                    : '<i class="fas fa-sliders-h"></i> Filters & Categories';
            });
        }
    });
</script>
@endsection
