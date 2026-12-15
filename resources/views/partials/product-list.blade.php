@if($products->count() > 0)
    <div class="product-grid">
        @foreach($products as $product)
            @include('partials.product-card', ['product' => $product, 'staggerIndex' => $loop->index % 4])
        @endforeach
    </div>
@else
    <div class="glass-panel" style="padding: 2.5rem; text-align: center;">
        <h3>No products found</h3>
        <p style="color: var(--text-light); margin: 0.5rem 0 1.25rem;">Try adjusting your filters or browse other categories.</p>
        <a href="{{ route('products.index') }}" class="btn-primary">View All Products</a>
    </div>
@endif
