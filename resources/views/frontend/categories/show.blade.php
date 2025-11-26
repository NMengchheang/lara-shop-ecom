@extends('frontend.layouts.master')

@section('title', $category->name . ' - Shopping')

<style>
    .product-name-fixed {
        height: 3rem;
        overflow: hidden;
    }
    .product-name-fixed h6 {
        line-height: 1.5rem;
        font-size: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .product-discount-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: linear-gradient(135deg, #ff3b30, #ff6b6b);
        color: white;
        font-size: 0.75rem;
        font-weight: bold;
        padding: 4px 8px;
        border-radius: 12px;
        z-index: 5;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .card {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .price-with-discount {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .original-price {
        text-decoration: line-through;
        color: #6c757d;
        font-size: 0.9rem;
    }
    .deal-price {
        color: #dc3545;
        font-weight: bold;
        font-size: 1.1rem;
    }
    .category-stats {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        padding: 20px;
        color: white;
        margin-bottom: 20px;
    }
    .btn-add-to-cart-category {
        background: #2ecc71;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 10px 15px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 4px 10px rgba(46, 204, 113, 0.3);
        width: 100%;
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }
    .btn-add-to-cart-category:hover {
        background: #27ae60;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(46, 204, 113, 0.4);
    }
    .btn-add-to-cart-category i {
        color: white !important;
    }
    .btn-outline-secondary {
        border-radius: 50px !important; /* Match the style of the main button */
        font-weight: 500;
        color: #6c757d;
        border-color: #ced4da;
    }
</style>
@section('content')
    @include('frontend.layouts.navbar')
    <div class="container" style="margin-top: 120px;">
        <div class="category-banner-image mt-0" style="margin-top: 160px; margin-bottom: 20px;">
            <img src="{{ asset('img/banners/bacola-banner-18.jpg') }}" alt="{{ $category->name }} banner" class="img-fluid w-100" style="height: 250px; object-fit: cover; border-radius: 10px;">
        </div>
        <div class="category-stats">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="text-white mb-2">{{ $category->name }}</h1>
                    <p class="text-white-50 mb-0">Discover our premium selection of {{ strtolower($category->name) }}</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="bg-white rounded-3 p-3 shadow-sm">
                        <div class="text-primary small">TOTAL PRODUCTS</div>
                        <div class="h3 mb-0 text-dark fw-bold">{{ $category->products->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4 mt-3">
            @forelse ($category->products as $product)
                @php
                    $unit = 'each';
                    $categoryName = strtolower($category->name);
                    if (str_contains($categoryName, 'fruit') || str_contains($categoryName, 'vegetable')) {
                        $unit = 'kg';
                    } elseif (str_contains($categoryName, 'meal') || str_contains($categoryName, 'dish')) {
                        $unit = 'dish';
                    }
                    $hasDeal = false;
                    $dealPrice = $product->price;
                    $discountPercentage = 0;
                    if ($product->featuredDeal && $product->featuredDeal->deal_ends_at > now()) {
                        $hasDeal = true;
                        $deal = $product->featuredDeal;
                        $discountPercentage = $deal->discount_percentage;
                        $basePrice = $deal->original_price ?? $product->price;
                        $dealPrice = $basePrice - ($basePrice * ($discountPercentage / 100));
                    }
                @endphp
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card p-3 h-100 position-relative">
                        @if($hasDeal)
                            <div class="product-discount-badge">
                                {{ $discountPercentage }}% OFF
                            </div>
                        @endif
                        <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height:150px;object-fit:cover; border-radius: 8px;">
                        <div class="card-body p-0 mt-3">
                            <div class="product-name-fixed">
                                <h6 class="mb-0 fw-semibold">{{ $product->name }}</h6>
                            </div>
                            <div class="mt-2">
                                @if($hasDeal)
                                    <div class="price-with-discount">
                                        <span class="deal-price">${{ number_format($dealPrice, 2) }}</span>
                                        <span class="original-price">${{ number_format($product->price, 2) }}</span>
                                    </div>
                                @else
                                    <span class="text-dark fw-bold fs-5">${{ number_format($product->price, 2) }}</span>
                                @endif
                                <small class="text-muted d-block">/ {{ $unit }}</small>
                            </div>
                            <div class="mt-2">
                                @if($hasDeal)
                                    <span class="badge bg-danger text-white small ms-1" style="background-color: #e74c3c !important;">
                                         <i class="fas fa-bolt me-1"></i>Hot Deal
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-top">
                            @auth
                                <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                    @csrf
                                    <button type="submit" class="btn-add-to-cart-category">
                                        <i class="fa fa-shopping-bag me-2"></i>
                                        @if($hasDeal)
                                            Add to Cart - ${{ number_format($dealPrice, 2) }}
                                        @else
                                            Add to Cart
                                        @endif
                                    </button>
                                    </form>
                            @else
                                <a href="{{ route('login') }}" class="btn-add-to-cart-category">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    Sign In to Purchase
                                </a>
                                @endauth
                            <button type="button" class="btn btn-outline-secondary w-100 mt-2" data-bs-toggle="modal" data-bs-target="#productModal{{ $product->id }}">
                                <i class="fa fa-eye me-2"></i> Quick View
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="productModal{{ $product->id }}" tabindex="-1" aria-labelledby="productModalLabel{{ $product->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="productModalLabel{{ $product->id }}">Product Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <img src="{{ asset($product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
                                        @if($hasDeal)
                                            <div class="text-center mt-3">
                                                <span class="badge bg-danger fs-6">{{ $discountPercentage }}% OFF</span>
                                            <p class="text-success mb-0 mt-1">
                                                <i class="fas fa-tag me-1"></i>Special Deal Active!
                                            </p>
                                            </div>
                                            @endif
                                    </div>
                                    <div class="col-md-6">
                                        <h4>{{ $product->name }}</h4>
                                        <p class="text-muted">Category: {{ $category->name }}</p>
                                        <div class="mb-3">
                                            @if($hasDeal)
                                                <div class="d-flex align-items-center gap-3">
                                                    <h3 class="text-danger mb-0">${{ number_format($dealPrice, 2) }}</h3>
                                                    <span class="original-price fs-5">${{ number_format($product->price, 2) }}</span>
                                                </div>
                                                <small class="text-muted">/ {{ $unit }}</small>
                                            @else
                                                <h3 class="text-dark mb-0">${{ number_format($product->price, 2) }}</h3>
                                                <small class="text-muted">/ {{ $unit }}</small>
                                            @endif
                                        </div>
                                        <p><strong>Description:</strong></p>
                                        <p class="text-muted">{{ $product->description ?: 'No description available.' }}</p>
                                        <div class="mt-4">
                                            @auth
                                                <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                                    @csrf
                                                    <button type="submit" class="btn-add-to-cart-category">
                                                        <i class="fa fa-shopping-bag me-2"></i>
                                                        @if($hasDeal)
                                                            Add to Cart - ${{ number_format($dealPrice, 2) }}
                                                        @else
                                                            Add to Cart
                                                        @endif
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('login') }}" class="btn-add-to-cart-category">
                                                    <i class="fas fa-sign-in-alt me-2"></i>
                                                    Sign In to Purchase
                                                </a>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-box-open fa-4x text-muted"></i>
                        </div>
                        <h4 class="text-muted mb-3">No Products Found</h4>
                        <p class="text-muted mb-4">There are no products available in this category yet.</p>
                        <a href="{{ route('home') }}" class="btn btn-primary px-5">
                            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
