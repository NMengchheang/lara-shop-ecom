@extends('frontend.layouts.master')
<style>
    * {
        margin: 0;
        padding: 0;
    }
    .discount-container {
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .discount-badge {
        display: inline-block;
        padding: 10px 30px;
        border-radius: 40px;

        background: linear-gradient(145deg, #1f77d3, #155594);
        border: 2px solid #37b7ff;
        color: #ffffff;
        font-family: 'Arial', sans-serif;
        font-size: 24px;
        font-weight: bold;
        text-transform: uppercase;
        text-shadow: 0 0 5px rgba(255, 255, 255, 0.7);
        box-shadow:
            0 0 10px rgba(55, 183, 255, 0.8),
            0 0 20px rgba(55, 183, 255, 0.6),
            0 0 30px rgba(21, 85, 148, 0.4);
        transform: translateY(0);
        transition: all 0.3s ease;
    }
    .discount-badge:hover {
        box-shadow:
            0 0 15px rgba(55, 183, 255, 1),
            0 0 30px rgba(55, 183, 255, 0.8);
        transform: translateY(-2px);
    }
    .featurs-item {
        background-color: #ffffff;
        border-radius: 10px;
        padding: 20px;
        height: 100%;
        transition: all 0.3s ease;
        text-decoration: none;
        display: block;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    .featurs-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }
    .featurs-image {
        width: 120px;
        height: 120px;
        margin: 0 auto 20px auto;
    }
    .featurs-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .featurs-icon {
        display: none !important;
    }
    .featurs-content h5 {
        color: #333;
        font-weight: 600;
        font-size: 1.1rem;
    }
    .featurs-content p {
        color: #777;
        font-size: 0.9rem;
    }
    .deal-of-the-week-container {
        border: 1px solid #f0f0f0;
        border-radius: 8px;
        padding: 25px;
        background-color: #ffffff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    .deal-feature-card {
        border: 1px solid #e30a5d;
        border-radius: 8px;
        overflow: hidden;
        position: relative;
        height: 100%;
        padding-bottom: 20px;
        background-color: #fff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }
    .deal-badge {
        position: absolute;
        top: 125px;
        left: 50px;
        z-index: 10;
        background-color: #e30a5d;
        color: white;
        font-size: 1rem;
        font-weight: bold;
        padding: 8px 12px;
        border-radius: 20px;
        transform: none;
    }
    .timer-item {
        background-color: #e30a5d;
        color: white;
        font-weight: bold;
        padding: 8px 10px;
        border-radius: 4px;
        margin: 0 2px;
        text-align: center;
    }
    .deal-price {
        font-size: 1.5rem;
        font-weight: bold;
        color: #333;
        margin-top: 10px;
    }
    .deal-price .original {
        font-size: 1rem;
        color: #999;
        text-decoration: line-through;
        margin-right: 10px;
    }
    .product-detail {
        color: #777;
        font-size: 0.85rem;
        margin-bottom: 10px;
    }
    .progress-container {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 0 15px 15px 15px;
    }
    .progress-bar {
        height: 8px;
        border-radius: 4px;
        background-color: #f0f0f0;
    }
    .progress-bar-fill {
        height: 100%;
        width: 90%;
        background: linear-gradient(to right, #ffb300, #ff4d00);
        border-radius: 4px;
        position: relative;
        transition: width 0.6s ease;
    }
    .progress-label {
        position: absolute;
        right: 0;
        top: -20px;
        font-size: 0.8rem;
        color: #777;
        font-weight: 500;
    }
    .product-grid-item {
        border: 1px solid #f0f0f0;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 0;
        height: 100%;
        transition: all 0.3s ease;
        background-color: #fff;
        position: relative;
    }
    .product-grid-item:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transform: translateY(-3px);
    }
    .product-discount-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background-color: #37b7ff;
        color: white;
        font-size: 0.8rem;
        font-weight: bold;
        padding: 4px 8px;
        border-radius: 4px;
        z-index: 5;
    }
    .product-grid-item h6 {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }
    .product-grid-item .price {
        font-weight: bold;
        color: #e30a5d;
    }
    .product-grid-item .old-price {
        color: #999;
        text-decoration: line-through;
    }
    .deal-of-the-week-container h2 {
        font-weight: 700;
    }
    @media (max-width: 1199.98px) {
        .deal-of-the-week-container {
            padding: 15px;
        }
        .product-grid-item {
            padding: 12px;
        }
        .product-grid-item h6 {
            font-size: 0.9rem;
        }
    }
    @media (max-width: 991.98px) {
        .deal-feature-card {
            margin-bottom: 25px;
        }
        .deal-of-the-week-container h2 {
            font-size: 1.6rem;
        }
        .timer-item {
            padding: 6px 8px;
            font-size: 0.9rem;
        }
        .deal-badge {
            font-size: 0.9rem;
            padding: 6px 10px;
        }
    }
    @media (max-width: 767.98px) {
        .deal-of-the-week-container {
            padding: 12px;
        }
        .deal-of-the-week-container h2 {
            font-size: 1.4rem;
            text-align: center;
            margin-bottom: 15px !important;
        }
        .timer-container {
            justify-content: center !important;
            margin-bottom: 15px;
        }
        .timer-item {
            padding: 5px 7px;
            font-size: 0.85rem;
        }
        .remarks-text {
            text-align: center;
        }
        .product-grid-item {
            margin-bottom: 15px;
        }
        .deal-price {
            font-size: 1.3rem;
        }
        .deal-price .original {
            font-size: 0.9rem;
        }
    }
    @media (max-width: 575.98px) {
        .deal-of-the-week-container {
            padding: 10px;
        }
        .deal-of-the-week-container h2 {
            font-size: 1.3rem;
        }
        .timer-item {
            padding: 4px 6px;
            font-size: 0.8rem;
            margin: 0 1px;
        }
        .deal-badge {
            font-size: 0.85rem;
            padding: 5px 8px;
        }
        .product-grid-item {
            padding: 10px;
        }
        .product-grid-item h6 {
            font-size: 0.85rem;
        }
        .deal-price {
            font-size: 1.2rem;
        }
    }
    @media (max-width: 400px) {
        .timer-item {
            padding: 3px 5px;
            font-size: 0.75rem;
        }
        .remarks-text {
            font-size: 0.8rem !important;
        }
    }
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .container {
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
    }
    h1 {
        text-align: center;
        margin-bottom: 40px;
        color: #333;
        font-size: 2.5rem;
        letter-spacing: 2px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }
    .discount-section {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
        margin-bottom: 40px;
    }
    .discount-card {
        flex: 1;
        min-width: 300px;
        max-width: 500px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        background: white;
    }
    .discount-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    .card-header {
        padding: 25px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .card-1 .card-header {
        background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
    }
    .card-2 .card-header {
        background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
    }
    .discount-percent {
        font-size: 5rem;
        font-weight: 900;
        color: white;
        text-shadow: 3px 3px 6px rgba(0,0,0,0.2);
        line-height: 1;
        margin-bottom: 10px;
    }
    .discount-text {
        font-size: 1.8rem;
        font-weight: 700;
        color: white;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }
    .brand-name {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.9);
        font-weight: 600;
        letter-spacing: 1px;
    }
    .card-body {
        padding: 30px;
        text-align: center;
        background: white;
    }
    .product-title {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .product-subtitle {
        font-size: 1.5rem;
        color: #666;
        margin-bottom: 20px;
        font-weight: 500;
    }
    .features {
        list-style: none;
        margin: 20px 0;
    }
    .features li {
        padding: 8px 0;
        color: #555;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .features li i {
        margin-right: 10px;
        color: #ff6b6b;
    }
    .cta-button {
        display: inline-block;
        padding: 12px 30px;
        background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(255, 154, 158, 0.4);
        margin-top: 10px;
    }
    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(255, 154, 158, 0.6);
    }
    .card-2 .cta-button {
        background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
        box-shadow: 0 5px 15px rgba(161, 196, 253, 0.4);
    }
    .card-2 .cta-button:hover {
        box-shadow: 0 8px 20px rgba(161, 196, 253, 0.6);
    }
    .badge {
        position: absolute;
        top: 20px;
        right: 20px;
        background: rgba(255,255,255,0.9);
        color: #333;
        padding: 8px 15px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    @media (max-width: 768px) {
        .discount-card {
            min-width: 100%;
        }

        .discount-percent {
            font-size: 4rem;
        }

        .discount-text {
            font-size: 1.5rem;
        }
    }
    .icon-feature {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 60px;
        height: 60px;
        margin: 10px;
        border-radius: 50%;
        background-color: var(--primary-color);
        color: var(--light-text-color);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        font-size: 24px;
    }
    .fa-face-smile,
    .fa-handshake,
    .fa-certificate,
    .fa-box {
        font-size: 1.5em;
        line-height: 1;
    }
    .icon-feature:hover {
        background-color: var(--accent-color);
        transform: scale(1.05) rotate(3deg);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }
    .icon-feature.smile {
        background-color: #ff9800;
    }
    .icon-feature.handshake {
        background-color: #4caf50;
    }
    .icon-feature.certificate {
        background-color: #f44336;
    }
    .icon-feature.box {
        background-color: #2196f3;
    }
</style>
@section('title', 'Home-Shopping')
@section('content')
        <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-primary" role="status"></div>
        </div>
        @include('frontend.layouts.navbar')
        <div class="container-fluid py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row g-5 align-items-center">
                    <div class="col-md-12 col-lg-7">
                        <div class="discount-container">
                            <span class="discount-badge">EXCLUSIVE OFFER -20% Off</span>
                        </div>
                        <h1 class="mb-3 display-3 text-primary">A different kind of grocery store</h1>
                        <div class="position-relative mx-auto">
                            <p>Only this week. Don't miss...</p>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-5">
                        <div id="carouselId" class="carousel slide position-relative" data-bs-ride="carousel">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid featurs py-5" style="background-color: #f8f9fa;">
            <div class="container py-5">
                <div class="text-center mx-auto mb-5" style="max-width: 700px;">
                    <h1 class="display-4">Shop by Category</h1>
                    <p>Browse our wide selection of groceries, all in one place.</p>
                </div>
                <div class="row g-4">
                    @foreach ($categories as $category)
                    <div class="col-md-6 col-lg-3">
                        <a href="{{ route('category.show', $category->id) }}" class="featurs-item text-center rounded p-4">
                            <div class="featurs-image">
                                <img src="{{ asset($category->image ?? 'img/categories/default.jpg') }}" alt="{{ $category->name }}">
                            </div>
                            <div class="featurs-content text-center">
                                <h5>{{ $category->name }}</h5>
                                <p class="mb-0">{{ $category->products_count }} items</p>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @include('frontend.layouts.fruits_shop');
        <div class="container">
            <h1>Weekend Special Offers</h1>
            <div class="discount-section">
                <div class="discount-card card-1">
                    <div class="card-header" style="background-image: url('{{ asset('img/generals/bacola-banner-12.jpg') }}');">
                        <div class="discount-percent">49%</div>
                        <div class="discount-text">Weekend Discount</div>
                        <div class="brand-name">VETEX</div>
                        <div class="badge">Limited Time</div>
                    </div>
                    <div class="card-body">
                        <h2 class="product-title">Cookie and Ice Cream</h2>
                        <h3 class="product-subtitle">Cookie and Ice Cream</h3>
                        <ul class="features">
                            <li><i class="fas fa-check-circle"></i> Premium Ingredients</li>
                            <li><i class="fas fa-check-circle"></i> Freshly Made Daily</li>
                            <li><i class="fas fa-check-circle"></i> Multiple Flavors</li>
                        </ul>
                        <a href="#" class="cta-button">Shop Now</a>
                    </div>
                </div>
                <div class="discount-card card-2">
                    <div class="card-header" style="background-image: url('{{ asset('img/generals/bacola-banner-11.jpg') }}');">
                        <div class="discount-percent">50%</div>
                        <div class="discount-text">Weekend Discount</div>
                        <div class="brand-name">BANDA</div>
                        <div class="badge">Hot Deal</div>
                    </div>
                    <div class="card-body">
                        <h2 class="product-title">Cookie and Ice Cream</h2>
                        <h3 class="product-subtitle">Cookie and Ice Cream</h3>
                        <ul class="features">
                            <li><i class="fas fa-check-circle"></i> Artisanal Quality</li>
                            <li><i class="fas fa-check-circle"></i> Family Recipe</li>
                            <li><i class="fas fa-check-circle"></i> Special Toppings</li>
                        </ul>
                        <a href="#" class="cta-button">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid py-5">
            <div class="container">
                <div class="bg-light p-5 rounded">
                    <div class="row g-4 justify-content-center">
                        <div class="col-md-6 col-lg-6 col-xl-3">
                            <div class="counter bg-white rounded p-5">
                                <span class="icon-feature smile">
                                    <i class="fa-solid fa-face-smile"></i>
                                </span>
                                <h4 style="color: #ff9800;">Satisfied Customers</h4>
                                <h1 style="color: #ff9800;">1963</h1>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-xl-3">
                            <div class="counter bg-white rounded p-5">
                                <span class="icon-feature handshake">
                                    <i class="fa-solid fa-handshake"></i>
                                </span>
                                <h4 style="color: #4caf50">quality of service</h4>
                                <h1 style="color: #4caf50">99%</h1>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-xl-3">
                            <div class="counter bg-white rounded p-5">
                                <span class="icon-feature certificate">
                                    <i class="fa-solid fa-certificate"></i>
                                </span>
                                <h4 style="color: #f44336">quality certificates</h4>
                                <h1 style="color: #f44336">33</h1>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-6 col-xl-3">
                            <div class="counter bg-white rounded p-5">
                                <span class="icon-feature box">
                                    <i class="fa-solid fa-box"></i>
                                </span>
                                <h4 style="color: #2196f3">Available Products</h4>
                                <h1 style="color: #2196f3">789</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
