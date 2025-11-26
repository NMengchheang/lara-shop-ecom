<style>
    .product-discount-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: linear-gradient(135deg, #ff3b30, #ff6b6b);
        color: white;
        font-size: 0.75rem;
        font-weight: bold;
        padding: 4px 8px;
        border-radius: 12px;
        z-index: 5;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .btn-add-to-cart {
        background: #2ecc71;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 15px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 4px 10px rgba(46, 204, 113, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .btn-add-to-cart:hover {
        background: #27ae60;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(46, 204, 113, 0.4);
    }
    .btn-add-to-cart i {
        color: white !important;
    }
    .deal-feature-card .btn-primary {
        background-color: #3498db;
        border-color: #3498db;
        border-radius: 50px;
        transition: all 0.3s ease;
    }
    .deal-feature-card .btn-primary:hover {
        background-color: #2980b9;
        border-color: #2980b9;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
    }
    .deal-feature-card, .product-grid-item {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        border: 1px solid #e0e0e0;
        padding: 10px;
        position: relative;
    }
    .deal-price .original {
        color: #888;
        text-decoration: line-through;
        margin-right: 5px;
        font-size: 0.9rem;
    }
    .timer-item {
        background-color: #34495e;
        color: white;
        padding: 5px 8px;
        margin: 0 3px;
        border-radius: 6px;
        font-weight: bold;
        min-width: 30px;
        text-align: center;
        display: inline-block;
    }
    .border-secondary {
        border-color: #685cf1 !important;
    }
    .btn.border-secondary {
        color: #685cf1 !important;
    }
    .btn.border-secondary:hover {
        background-color: #685cf1 !important;
        color: white !important;
    }
</style>
<div class="container-fluid py-4 py-md-5" style="background-color: #f8f9fa;">
    <div class="container py-2 py-md-4">
        <div class="deal-of-the-week-container">
            <div class="row g-3 g-md-4">
                <div class="col-lg-4 col-md-6">
                    @if(isset($mainDeal) && $mainDeal)
                        @php
                            $p = $mainDeal->product;
                            $discount = $mainDeal->discount_percentage ?? 0;
                            $finalPrice = $p->price - ($p->price * ($discount / 100));
                            $percentageSold = ($mainDeal->units_available > 0)
                                ? (100 * $mainDeal->units_sold / $mainDeal->units_available)
                                : 0;
                        @endphp
                        <div class="deal-feature-card h-100">
                            <div class="col-12 mb-2 mb-md-4">
                                <h5 class="text-dark ms-2 mt-2 mb-2 mb-md-0">Deals of the week!</h5>
                                <div class="align-items-md-start ms-2">
                                    <div class="d-flex flex-column">
                                        <div class="d-flex timer-container me-2 mt-2 mb-2" id="deal-timer"
                                            data-endtime="{{ $mainDeal->deal_ends_at->format('Y-m-d H:i:s') }}">
                                            <span class="timer-item" id="days">0</span>
                                            <span class="timer-item">:</span>
                                            <span class="timer-item" id="hours">0</span>
                                            <span class="timer-item">:</span>
                                            <span class="timer-item" id="minutes">0</span>
                                            <span class="timer-item">:</span>
                                            <span class="timer-item" id="seconds">0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="deal-badge">{{ $discount }}%</div>
                            <div class="text-center p-2 p-md-3">
                                <img src="{{ asset($p->image) }}" class="img-fluid" style="max-height: 180px;" alt="{{ $p->name }}">
                            </div>
                            <div class="p-2 p-md-3">
                                <h5 class="text-center mt-1 mt-md-2">{{ $p->name }}</h5>
                                <p class="product-detail text-center text-muted">{{ $p->category->name ?? '' }}</p>

                                <div class="deal-price text-center">
                                    <span class="original">${{ number_format($p->price, 2) }}</span>
                                    <span>${{ number_format($finalPrice, 2) }}</span>
                                </div>

                                <div class="progress-container">
                                    <span class="progress-label">{{ $mainDeal->units_sold }} Sold</span>
                                    <div class="progress-bar">
                                        <div class="progress-bar-fill" style="width: {{ $percentageSold }}%;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-3 mb-3">
                                <a href="{{ route('deal.show', $mainDeal->id) }}"
                                class="btn btn-primary px-4 py-2">
                                    Go Shopping Now
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="deal-feature-card h-100 text-center p-4">
                            <h5>No main deal available right now</h5>
                            <p class="text-muted">Check back soon for new deals!</p>
                        </div>
                    @endif
                </div>
                <div class="col-lg-8 col-md-6">
                    <div class="row g-2 g-md-3">
                        @foreach ($products->slice(0, 6) as $product)
                            @php
                                $unit = 'each';
                                $categoryName = strtolower($product->category->name ?? '');
                                if (in_array($categoryName, ['Fruits & Vegetables'])) {
                                    $unit = 'kg';
                                } elseif (in_array($categoryName, ['', ''])) {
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
                            <div class="col-xl-4 col-md-6 col-sm-6 position-relative">
                                <div class="product-grid-item h-100">
                                    @if($hasDeal)
                                        <div class="product-discount-badge">
                                            {{ $discountPercentage }}% OFF
                                        </div>
                                    @endif
                                    <div class="text-center mb-2 mb-md-3">
                                        <img src="{{ asset('/' . $product->image) }}" class="img-fluid" alt="{{ $product->name }}" style="max-height: 100px;">
                                    </div>
                                    <h6>{{ $product->name }}</h6>
                                    <p class="product-detail text-muted" style="font-size: 0.85rem; margin-bottom: 5px;">{{ $product->category->name ?? 'Category' }}</p>
                                    <p class="product-detail mb-3">
                                        <a href="#" class="text-primary fw-bold text-decoration-none d-flex align-items-center" style="font-size: 0.9rem;"
                                        data-bs-toggle="modal" data-bs-target="#descriptionModal{{ $product->id }}">
                                            <i class="fa fa-eye me-1" style="font-size: 0.8rem;"></i>
                                            View Detail
                                        </a>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div class="price-unit">
                                            @if($hasDeal)
                                                <div class="d-flex flex-column">
                                                    <span class="price text-danger fs-5 fw-bold">${{ number_format($dealPrice, 2) }}</span>
                                                    <small class="old-price text-muted text-decoration-line-through" style="font-size: 0.85rem;">
                                                        ${{ number_format($product->price, 2) }}
                                                    </small>
                                                </div>
                                            @else
                                                <span class="price text-danger fs-5 fw-bold">${{ number_format($product->price, 2) }}</span>
                                            @endif
                                            <small class="text-muted">/ {{ $unit }}</small>
                                        </div>
                                        @auth
                                            <form method="POST" action="{{ route('cart.add', $product->id) }}" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn border border-secondary rounded-circle p-2 text-primary" style="width: 38px; height: 38px; font-size: 1rem;">
                                                    <i class="fa fa-shopping-bag text-primary"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn border border-secondary rounded-circle p-2 text-primary" style="width: 38px; height: 38px; font-size: 1rem;">
                                                <a href="{{ route('login') }}"><i class="fa fa-shopping-bag text-primary"></i></a>
                                            </button>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="descriptionModal{{ $product->id }}" tabindex="-1" aria-labelledby="descModalLabel{{ $product->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="descModalLabel{{ $product->id }}">Product Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-md-5">
                                                    <img src="{{ asset('/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
                                                </div>
                                                <div class="col-md-7">
                                                    <h4>{{ $product->name }}</h4>
                                                    <p class="text-muted">Category: {{ $product->category->name ?? 'N/A' }}</p>

                                                    @if($hasDeal)
                                                        <div class="mb-3">
                                                            <span class="badge bg-danger mb-2">{{ $discountPercentage }}% OFF</span>
                                                            <p class="mb-1">
                                                                <strong>Price:</strong>
                                                                <span class="text-danger fw-bold fs-5">${{ number_format($dealPrice, 2) }}</span>
                                                                <small class="text-muted text-decoration-line-through">${{ number_format($product->price, 2) }}</small>
                                                                <small class="text-muted"> / {{ $unit }}</small>
                                                            </p>
                                                            <small class="text-success">
                                                                <i class="fas fa-tag me-1"></i>Special Deal Active!
                                                            </small>
                                                        </div>
                                                    @else
                                                        <p><strong>Price:</strong>
                                                            <span class="text-danger fw-bold">${{ number_format($product->price, 2) }}</span>
                                                            <small class="text-muted"> / {{ $unit }}</small>
                                                        </p>
                                                    @endif
                                                    <p><strong>Description:</strong></p>
                                                    <p>{{ $product->description }}</p>
                                                    @auth
                                                            <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                                                @csrf
                                                                <button type="submit" class="btn-add-to-cart px-4 py-2">
                                                                    <i class="fa fa-shopping-bag me-2"></i>
                                                                    @if($hasDeal)
                                                                        Add to Cart - ${{ number_format($dealPrice, 2) }}
                                                                    @else
                                                                        Add to Cart
                                                                    @endif
                                                                </button>
                                                                </form>
                                                        @else
                                                            <a href="{{ route('login') }}" class="btn-add-to-cart px-4 py-2">
                                                                <i class="fa fa-sign-in-alt me-2"></i>
                                                                Sign In to Purchase
                                                            </a>
                                                        @endauth
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const timer = document.getElementById('deal-timer');
    if (!timer) return;
    const endTime = new Date(timer.dataset.endtime).getTime();
    function updateCountdown() {
        const now = new Date().getTime();
        let diff = endTime - now;
        if (diff <= 0) {
            document.getElementById('days').textContent = 0;
            document.getElementById('hours').textContent = 0;
            document.getElementById('minutes').textContent = 0;
            document.getElementById('seconds').textContent = 0;
            clearInterval(interval);
            return;
        }
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);
        document.getElementById('days').textContent = days;
        document.getElementById('hours').textContent = hours;
        document.getElementById('minutes').textContent = minutes;
        document.getElementById('seconds').textContent = seconds;
    }
    updateCountdown();
    const interval = setInterval(updateCountdown, 1000);
});
</script>
