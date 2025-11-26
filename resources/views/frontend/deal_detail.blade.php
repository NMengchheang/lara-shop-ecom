@extends('frontend.layouts.master')
@section('title', 'Deal Details')
@section('content')
@include('frontend.layouts.navbar')
<style>
    .deal-page-wrapper {
        margin-top: 160px;
    }
    .deal-img-box {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: 0.3s;
    }
    .deal-img-box:hover {
        transform: scale(1.02);
    }
    .deal-info-box {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    .deal-badge {
        background: #ff3b30;
        padding: 8px 14px;
        font-weight: 600;
        border-radius: 12px;
        color: white;
        display: inline-block;
        margin-bottom: 15px;
        font-size: 1rem;
    }
    .price-box .old-price {
        text-decoration: line-through;
        color: #888;
        font-size: 1.1rem;
    }
    .price-box .new-price {
        color: #28a745;
        font-size: 2rem;
        font-weight: 700;
    }
    .deal-meta {
        background: #f5f5f5;
        padding: 12px 18px;
        border-radius: 12px;
        margin-top: 15px;
    }

    .btn-shopping-now {
        background: #1abc9c;
        color: white;
        padding: 14px 30px;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 12px;
        border: none;
        box-shadow: 0 6px 15px rgba(26, 188, 156, 0.4);
        transition: all 0.3s ease-in-out;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .btn-shopping-now:hover {
        background: #16a085;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(26, 188, 156, 0.6);
    }
    .logged-out-cart-btn {
        padding: 14px 30px;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 12px;
        text-decoration: none;
        color: #2c3e50;
        border-color: #bdc3c7 !important;
        transition: all 0.3s ease-in-out;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .logged-out-cart-btn:hover {
        background: #ecf0f1;
        color: #2c3e50;
        text-decoration: none;
    }
</style>
<div class="container deal-page-wrapper">
    <h2 class="fw-bold mb-4">🔥 Deal of the Week – Full Details</h2>
    <div class="row g-4">
        <div class="col-md-5">
            <div class="deal-img-box">
                <img src="{{ asset($deal->product->image) }}"
                    class="img-fluid rounded"
                    alt="{{ $deal->product->name }}">
            </div>
        </div>
        <div class="col-md-7">
            <div class="deal-info-box">
                <span class="deal-badge">{{ $deal->discount_percentage }}% OFF</span>
                <h2 class="fw-bold">{{ $deal->product->name }}</h2>
                <p class="text-muted">{{ $deal->product->category->name ?? 'N/A' }}</p>
                @php
                    $price = $deal->product->price;
                    $finalPrice = $price - ($price * ($deal->discount_percentage / 100));
                @endphp
                <div class="price-box mb-3">
                    <div class="old-price">${{ number_format($deal->product->price, 2) }}</div>
                    <div class="new-price">${{ number_format($deal->getDiscountedPriceAttribute(), 2) }}</div>
                </div>
                <p class="text-secondary">{{ $deal->product->description }}</p>
                <div class="deal-meta mt-3">
                    <p class="mb-1">
                        <strong>Units Available:</strong> {{ $deal->units_available }}
                    </p>
                    <p class="mb-1">
                        <strong>Units Sold:</strong> {{ $deal->units_sold }}
                    </p>
                    <p class="mb-0">
                        <strong>Ends:</strong> {{ $deal->deal_ends_at->format('M d, Y H:i') }}
                    </p>
                </div>
                <div class="mt-4">
                    @auth
                        <form method="POST" action="{{ route('cart.add', $deal->product->id) }}" style="display: inline;">
                            @csrf
                            <input type="hidden" name="is_deal" value="1">
                            <input type="hidden" name="deal_id" value="{{ $deal->id }}">
                            <button type="submit" class="btn btn-shopping-now">
                                <i class="fas fa-cart-plus"></i> ADD TO CART <span style="font-size: 1.1em; margin-left: 5px;">${{ number_format($deal->getDiscountedPriceAttribute(), 2) }}</span>
                            </button>
                            </form>
                    @else
                        <button type="button" class="btn logged-out-cart-btn border">
                            <a href="{{ route('login') }}" class="w-100 logged-out-cart-btn-link">
                                <i class="fas fa-sign-in-alt me-2"></i> SIGN IN TO PURCHASE (${{ number_format($deal->getDiscountedPriceAttribute(), 2) }})
                            </a>
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
