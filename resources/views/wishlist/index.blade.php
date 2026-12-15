@extends('layouts.app')

@section('title', 'My Wishlist - Taigon Investments')

@section('content')
<div class="wishlist-page">
    <div class="section-header tg-reveal">
        <div>
            <h1><i class="fas fa-heart" style="color: #f87171;"></i> Saved Wishlist</h1>
            <p>
                @guest
                    Items saved in this browser. Login or register to sync them to your account automatically.
                @else
                    Your saved IT hardware and accessories ready to move to cart.
                @endguest
            </p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">
            <i class="fas fa-laptop"></i> Continue Shopping
        </a>
    </div>

    @if($items->count() > 0)
        <div class="product-grid">
            @foreach($items as $entry)
                @php
                    $product = $entry->product;
                    $variant = $entry->variant ?? null;
                    $unitPrice = $variant ? (float) $variant->price : $product->effective_price;
                    $stockCount = $variant ? (int) $variant->stock_quantity : (int) $product->quantity;
                @endphp
                <div class="product-card tg-reveal" style="--tg-stagger: {{ $loop->index % 4 }};">
                    <div class="card-image">
                        <a href="{{ route('products.show', $product) }}" style="display:block; width:100%; height:100%;">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="category">{{ $product->category_name }}</div>
                        <div class="name">
                            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                        </div>
                        @if($variant)
                            <div style="font-size:0.78rem; color:var(--emerald-bright);">{{ $variant->name }}</div>
                        @endif
                        <div class="price">TShs {{ number_format($unitPrice, 0) }}</div>
                        <div class="stock-status {{ $stockCount > 0 ? 'in-stock' : 'out-of-stock' }}">
                            <i class="fas {{ $stockCount > 0 ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                            {{ $stockCount > 0 ? 'Available' : 'Out of Stock' }}
                        </div>

                        <div class="actions" style="margin-top:0.85rem;">
                            @if($stockCount > 0)
                                <form action="{{ route('wishlist.move-to-cart', $product) }}" method="POST" style="flex:1;">
                                    @csrf
                                    <button type="submit" class="btn-primary btn-cart">
                                        <i class="fas fa-cart-plus"></i> Move to Cart
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('wishlist.remove', $product) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger" style="padding:0.6rem 0.9rem; border-radius:50%;" title="Remove from wishlist" aria-label="Remove {{ $product->name }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="glass-panel tg-reveal" style="padding: 3.25rem 1.5rem; text-align:center;">
            <i class="far fa-heart" style="font-size: 3rem; color: var(--emerald-bright); margin-bottom: 1rem;"></i>
            <h2 style="margin-bottom:0.5rem;">Your Wishlist is Empty</h2>
            <p style="color: var(--text-light); margin-bottom: 1.5rem;">Save laptops, networking devices, CCTV cameras, or printers to compare or buy later.</p>
            <a href="{{ route('products.index') }}" class="btn-primary">Browse Products</a>
        </div>
    @endif
</div>
@endsection
