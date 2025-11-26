@php
    $unit = 'each';
    $categoryName = strtolower($product->category->name ?? '');
    if (in_array($categoryName, ['Fruits & Vegetables'])) {
        $unit = 'kg';
    } elseif (in_array($categoryName, ['', ''])) {
        $unit = 'dish';
    }
@endphp

<div class="col-md-6 col-lg-4 col-xl-3">
    <div class="rounded position-relative fruite-item">
        <div class="fruite-img">
            <img src="{{ asset('/' . $product->image) }}" class="img-fluid w-100 rounded-top" alt="{{ $product->name }}">
        </div>
        <div class="text-white bg-secondary px-3 py-1 rounded position-absolute" style="top: 10px; left: 10px;">{{ $product->category->name ?? 'Category' }}</div>
        <div class="p-4 border border-secondary border-top-0 rounded-bottom">
            <h4>{{ $product->name }}</h4>
            <p>
                @if (strlen($product->description) > 15)
                    {{ \Illuminate\Support\Str::limit($product->description, 15) }}
                    <a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#descriptionModal{{ $product->id }}">Read more</a>
                @else
                    {{ $product->description }}
                @endif
            </p>
            <div class="d-flex justify-content-between flex-lg-wrap">
                <p class="text-dark fs-5 fw-bold mb-0">${{ $product->price }} / {{ $unit }}</p>
                @auth
                    <form method="POST" action="{{ route('cart.add', $product->id) }}">
                        @csrf
                        <button type="submit" class="btn border border-secondary rounded-pill px-3 text-primary">
                            <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart
                        </button>
                    </form>
                @else

                    <button type="button" class="btn border border-secondary rounded-pill px-3 text-primary" data-bs-toggle="modal" data-bs-target="#loginRequiredModal">
                        <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart
                    </button>

                @endauth
            </div>
        </div>
    </div>

    <div class="modal fade" id="descriptionModal{{ $product->id }}" tabindex="-1" aria-labelledby="descModalLabel{{ $product->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="descModalLabel{{ $product->id }}">{{ $product->name }} Details</h5>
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
                            <p><strong>Price:</strong>${{ $product->price }} / {{ $unit }}</p>
                            <p><strong>Description:</strong></p>
                            <p>{{ $product->description }}</p>

                            @auth
                                <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                    @csrf
                                    <button type="submit" class="btn border border-secondary rounded-pill px-3 text-primary">
                                        <i class="fa fa-shopping-bag me-2"></i> Add to cart
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn border border-secondary rounded-pill px-3 text-primary" data-bs-toggle="modal" data-bs-target="#loginRequiredModal">
                                    <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart
                                </button>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
