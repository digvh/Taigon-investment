@extends('layouts.app')

@section('title', 'Search Results for "' . $query . '" - Taigon Investments')
@section('meta_description', 'Search results for "' . $query . '" at Taigon Investments')

@section('content')
<div class="search-page">
    <div class="search-header">
        <h1>
            <i class="fas fa-search"></i> 
            Search Results for <span>"{{ $query }}"</span>
        </h1>
        <p>Found {{ $products->total() }} product(s)</p>
    </div>

    @if($products->count() > 0)
        <div class="search-filters">
            <div class="results-count">
                Showing <strong>{{ $products->firstItem() }}</strong> – <strong>{{ $products->lastItem() }}</strong> 
                of <strong>{{ $products->total() }}</strong> results
            </div>
            <div>
                <form method="GET" action="{{ route('products.search') }}" style="display:inline;">
                    <input type="hidden" name="query" value="{{ $query }}">
                    <select name="sort" onchange="this.form.submit()" class="sort-select">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Latest First</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="products-grid">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>

        <div class="pagination-wrap">
            {{ $products->appends(['query' => $query, 'sort' => request('sort')])->links() }}
        </div>
    @else
        <div class="no-results">
            <div class="no-results-icon">
                <i class="fas fa-search"></i>
            </div>
            <h3>No products found</h3>
            <p>We couldn't find any products matching "<strong>{{ $query }}</strong>".</p>
            <p class="suggestions">Try checking your spelling or use more general keywords.</p>
            <div class="no-results-actions">
                <a href="{{ route('products.index') }}" class="btn-primary">
                    <i class="fas fa-shop"></i> Browse All Products
                </a>
                <a href="{{ route('home') }}" class="btn-secondary">
                    <i class="fas fa-home"></i> Go Home
                </a>
            </div>
            <div class="popular-searches">
                <span>Popular searches:</span>
                <a href="{{ route('products.search', ['query' => 'laptop']) }}">Laptop</a>
                <a href="{{ route('products.search', ['query' => 'printer']) }}">Printer</a>
                <a href="{{ route('products.search', ['query' => 'cctv']) }}">CCTV</a>
                <a href="{{ route('products.search', ['query' => 'dell']) }}">Dell</a>
                <a href="{{ route('products.search', ['query' => 'hp']) }}">HP</a>
            </div>
        </div>
    @endif
</div>

<style>
    .search-page {
        padding: 1rem 0 3rem;
    }

    .search-header {
        margin-bottom: 2rem;
    }

    .search-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-dark);
    }

    .search-header h1 span {
        color: var(--primary-dark);
        background: rgba(14,165,233,0.1);
        padding: 0.1rem 0.8rem;
        border-radius: 2rem;
    }

    .search-header p {
        color: var(--text-mid);
        font-size: 0.95rem;
        margin-top: 0.25rem;
    }

    .search-filters {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        padding: 1rem 1.25rem;
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        margin-bottom: 1.5rem;
    }

    .results-count {
        font-size: 0.9rem;
        color: var(--text-mid);
    }

    .results-count strong {
        color: var(--text-dark);
    }

    .sort-select {
        padding: 0.5rem 1rem;
        border: 1.5px solid rgba(148, 163, 184, 0.28);
        border-radius: 2rem;
        font-size: 0.85rem;
        background: rgba(15, 23, 42, 0.78);
        color: #f8fafc;
        cursor: pointer;
    }

    .sort-select:focus {
        outline: none;
        border-color: var(--primary);
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.5rem;
    }

    .pagination-wrap {
        margin-top: 2rem;
        display: flex;
        justify-content: center;
    }

    /* No Results */
    .no-results {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-xl);
        border: 1px solid var(--glass-border);
        max-width: 600px;
        margin: 2rem auto;
    }

    .no-results-icon {
        width: 80px;
        height: 80px;
        background: var(--surface-muted);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .no-results-icon i {
        font-size: 2.5rem;
        color: var(--text-light);
    }

    .no-results h3 {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        color: var(--text-dark);
    }

    .no-results p {
        color: var(--text-mid);
        margin-bottom: 0.25rem;
    }

    .no-results .suggestions {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
    }

    .no-results-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 2rem;
    }

    .popular-searches {
        font-size: 0.85rem;
        color: var(--text-mid);
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        justify-content: center;
        align-items: center;
    }

    .popular-searches span {
        font-weight: 600;
        color: var(--text-dark);
    }

    .popular-searches a {
        color: var(--primary);
        text-decoration: none;
        padding: 0.2rem 0.8rem;
        border-radius: 2rem;
        background: rgba(14, 165, 233, 0.08);
        transition: all 0.2s;
    }

    .popular-searches a:hover {
        background: var(--primary);
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .search-header h1 {
            font-size: 1.4rem;
        }

        .search-filters {
            flex-direction: column;
            align-items: stretch;
        }

        .results-count {
            text-align: center;
        }

        .sort-select {
            width: 100%;
        }

        .no-results-actions {
            flex-direction: column;
        }

        .no-results-actions a {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection