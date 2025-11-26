@php
    $unit = 'each';
    $categoryName = strtolower($product->category->name ?? '');
    if (in_array($categoryName, ['Fruits & Vegetables', '', '', ''])) {
        $unit = 'kg';
    } elseif (in_array($categoryName, ['', ''])) {
        $unit = 'dish';
    }
@endphp

<div class="container-fluid vesitable py-5">
    <div class="container py-5">
        <h1 class="mb-0">Fresh Organic Vegetables</h1>
        <div class="owl-carousel vegetable-carousel justify-content-center">
            @foreach ($products as $product)
                @if ($product->category && $product->category->name === 'Vegetables')
                    <div class="border border-primary rounded position-relative vesitable-item">
                        <div class="vesitable-img">
                            <img src="{{ asset('/' . $product->image) }}" class="img-fluid w-100 rounded-top" alt="{{ $product->name }}">
                        </div>
                        <div class="text-white bg-primary px-3 py-1 rounded position-absolute" style="top: 10px; right: 10px;">{{ $product->category->name ?? 'Category' }}</div>
                        <div class="p-4 rounded-bottom">
                            <h4>
                                {{ $product->name }}
                            </h4>
                            <p>
                                @if (strlen($product->description) > 15)
                                    {{ \Illuminate\Support\Str::limit($product->description, 15) }}
                                    <a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#descriptionModal{{ $product->id }}">Read more</a>
                                @else
                                    {{ $product->description }}
                                @endif
                            </p>
                            <div class="d-flex justify-content-between flex-lg-wrap">
                                <p class="text-dark fs-5 fw-bold mb-0">${{ number_format($product->price, 2) }}</p>
                                @auth
                                    <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                        @csrf
                                        <button type="submit" class="btn border border-secondary rounded-pill px-3 text-primary">
                                            <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn border border-secondary rounded-pill px-3 text-primary">
                                        <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart
                                    </button>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>
