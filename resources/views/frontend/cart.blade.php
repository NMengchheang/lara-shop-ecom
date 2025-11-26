@extends('frontend.layouts.master')
@section('title', 'Shopping Cart')
@section('content')
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    @include('frontend.layouts.navbar')
    <section class="container py-6" style="margin-top: 130px">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-transparent py-4">
                        <h3 class="text-dark mb-0">
                            <i class="fas fa-shopping-basket me-2 text-primary"></i>
                            Cart Items ({{ $cartItems->count() }})
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        @if($cartItems->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col" class="border-0 ps-4">Product</th>
                                            <th scope="col" class="border-0">Price</th>
                                            <th scope="col" class="border-0 text-center">Quantity</th>
                                            <th scope="col" class="border-0 text-end">Total</th>
                                            <th scope="col" class="border-0 text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cartItems as $item)
                                        <tr class="cart-item">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="product-image me-3">
                                                        <img src="{{ asset($item->product->image) }}"
                                                             class="rounded-3 shadow-sm"
                                                             alt="{{ $item->product->name }}"
                                                             style="width: 80px; height: 80px; object-fit: cover;">
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1 text-dark fw-semibold">{{ $item->product->name }}</h6>
                                                        <p class="text-muted small mb-0">SKU: {{ $item->product->sku ?? 'N/A' }}</p>
                                                        <div class="product-features mt-1">
                                                            @if($item->product->in_stock)
                                                            <span class="badge bg-success bg-opacity-10 text-success small">
                                                                <i class="fas fa-check-circle me-1"></i>In Stock
                                                            </span>
                                                            @else
                                                            <span class="badge bg-danger bg-opacity-10 text-danger small">
                                                                <i class="fas fa-times-circle me-1"></i>Out of Stock
                                                            </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="price-info">
                                                    @if($item->is_deal)
                                                        <span class="h6 text-dark fw-bold">${{ number_format($item->price, 2) }}</span>
                                                        <small class="text-muted text-decoration-line-through d-block">
                                                            ${{ number_format($item->product->price, 2) }}
                                                        </small>
                                                    @else
                                                        <span class="h6 text-dark fw-bold">${{ number_format($item->price, 2) }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="quantity-controls d-flex align-items-center justify-content-center">
                                                    <button type="button"
                                                            class="btn btn-outline-secondary btn-sm rounded-circle decrease-btn"
                                                            data-id="{{ $item->id }}"
                                                            style="width: 36px; height: 36px;">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number"
                                                           class="form-control form-control-sm border-0 text-center mx-2 quantity-input"
                                                           value="{{ $item->quantity }}"
                                                           min="1"
                                                           max="10"
                                                           style="width: 60px;"
                                                           readonly>
                                                    <button type="button"
                                                            class="btn btn-outline-secondary btn-sm rounded-circle increase-btn"
                                                            data-id="{{ $item->id }}"
                                                            style="width: 36px; height: 36px;">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <span class="h6 text-success fw-bold item-total">
                                                    ${{ number_format($item->price * $item->quantity, 2) }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <form method="POST" action="{{ route('cart.remove', $item->id) }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-outline-danger btn-sm rounded-pill remove-btn"
                                                            data-bs-toggle="tooltip"
                                                            title="Remove item">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="empty-cart-icon mb-4">
                                    <i class="fas fa-shopping-cart fa-4x text-muted"></i>
                                </div>
                                <h4 class="text-muted mb-3">Your cart is empty</h4>
                                <p class="text-muted mb-4">Start shopping to add items to your cart</p>
                                <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @if($cartItems->count() > 0)
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg sticky-top" style="top: 100px;">
                    <div class="card-header bg-transparent py-4">
                        <h3 class="text-dark mb-0">
                            <i class="fas fa-receipt me-2 text-primary"></i>
                            Order Summary
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $subtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);
                            $shipping = $shipping ?? 0;
                            $tax = $tax ?? 0;
                            $discount = $discount ?? 0;
                            $total = $subtotal + $shipping + $tax - $discount;
                        @endphp

                        <div class="summary-item d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Subtotal ({{ $cartItems->count() }} {{ Str::plural('item', $cartItems->count()) }})</span>
                            <span class="fw-semibold">${{ number_format($subtotal, 2) }}</span>
                        </div>

                        @if($shipping > 0)
                        <div class="summary-item d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Shipping</span>
                            <span class="fw-semibold">${{ number_format($shipping, 2) }}</span>
                        </div>
                        @endif

                        @if($tax > 0)
                        <div class="summary-item d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Tax</span>
                            <span class="fw-semibold">${{ number_format($tax, 2) }}</span>
                        </div>
                        @endif

                        @if($discount > 0)
                        <div class="summary-item d-flex justify-content-between align-items-center mb-3">
                            <span class="text-success">Discount</span>
                            <span class="fw-semibold text-success">-${{ number_format($discount, 2) }}</span>
                        </div>
                        @endif

                        <hr class="my-4">

                        <div class="summary-item d-flex justify-content-between align-items-center mb-4">
                            <span class="h5 text-dark fw-bold">Total</span>
                            <span class="h4 text-success fw-bold">${{ number_format($total, 2) }}</span>
                        </div>

                        <!-- Checkout Button -->
                        <form action="{{ route('checkout.post') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 mb-3">
                                <i class="fas fa-lock me-2"></i>
                                Proceed to Checkout
                            </button>
                        </form>

                        <!-- Continue Shopping -->
                        <a href="{{ route('home') }}" class="btn btn-outline-primary w-100 py-3">
                            <i class="fas fa-arrow-left me-2"></i>
                            Continue Shopping
                        </a>

                        <!-- Security Badges -->
                        <div class="text-center mt-4 pt-3 border-top">
                            <div class="security-badges">
                                <span class="badge bg-light text-dark me-2 mb-2">
                                    <i class="fas fa-shield-alt text-success me-1"></i>Secure Checkout
                                </span>
                                <span class="badge bg-light text-dark me-2 mb-2">
                                    <i class="fas fa-lock text-success me-1"></i>SSL Encrypted
                                </span>
                                <span class="badge bg-light text-dark mb-2">
                                    <i class="fas fa-truck text-success me-1"></i>Fast Delivery
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>
    @include('frontend.layouts.footer')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .py-6 {
            padding-top: 5rem !important;
            padding-bottom: 5rem !important;
        }

        .breadcrumb-light .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }

        .breadcrumb-light .breadcrumb-item.active {
            color: white;
        }

        .cart-item {
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background-color: #f8f9fa;
        }

        .quantity-controls .btn {
            transition: all 0.3s ease;
        }

        .quantity-controls .btn:hover {
            background-color: #667eea;
            border-color: #667eea;
            color: white;
        }

        .remove-btn {
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            transform: scale(1.1);
        }

        .product-card {
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
        }

        .trust-item {
            transition: transform 0.3s ease;
        }

        .trust-item:hover {
            transform: translateY(-3px);
        }

        .sticky-top {
            position: sticky;
            z-index: 100;
        }

        .summary-item {
            padding: 0.5rem 0;
        }

        .security-badges .badge {
            transition: all 0.3s ease;
        }

        .security-badges .badge:hover {
            transform: translateY(-2px);
        }

        .empty-cart-icon {
            opacity: 0.5;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.increase-btn').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const cartItemId = this.dataset.id;
                    fetch(`/cart/increase/${cartItemId}`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                    })
                    .then(response => {
                        if (response.ok) {
                            location.reload();
                        } else {
                            alert('Something went wrong.');
                        }
                    });
                });
            });
            document.querySelectorAll('.decrease-btn').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const cartItemId = this.dataset.id;
                    fetch(`/cart/decrease/${cartItemId}`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                    })
                    .then(response => {
                        if (response.ok) {
                            location.reload();
                        } else {
                            alert('Something went wrong.');
                        }
                    });
                });
            });
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    </script>
@endsection
