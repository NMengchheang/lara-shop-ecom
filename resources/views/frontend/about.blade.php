@extends('frontend.layouts.master')

@section('title', 'About Us - Your E-commerce Store')

@section('content')
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    @include('frontend.layouts.navbar')
    <section class="container-fluid bg-gradient-primary position-relative overflow-hidden py-8" style="margin-top: 125px;">
        <div class="container">
            <div class="row align-items-center min-vh-60">
                <div class="col-lg-6">
                    <div class="text-white">
                        <h6 class="text-white-50 mb-3 text-uppercase fw-semibold">Welcome to Our Store</h6>
                        <h1 class="display-3 fw-bold mb-4">Your Trusted Online Shopping Destination</h1>
                        <p class="lead mb-5 opacity-75">We're passionate about bringing you the best products at unbeatable prices. From fresh groceries to household essentials, we've got everything you need delivered right to your doorstep.</p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#our-story" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-semibold">
                                <i class="fas fa-store me-2"></i>Our Story
                            </a>
                            <a href="{{ route('home') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-semibold">
                                <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <div class="floating-shape-1"></div>
                        <div class="floating-shape-2"></div>
                        <img src="https://images.unsplash.com/photo-1607082350899-7e105aa886ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                             alt="Online Shopping"
                             class="img-fluid rounded-3 shadow-lg floating-image">
                    </div>
                </div>
            </div>
        </div>
        <div class="wave-divider">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="shape-fill"></path>
                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="shape-fill"></path>
                <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>
    <section class="container-fluid bg-light py-6">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6 text-center">
                    <div class="counter-card p-4">
                        <div class="text-primary mb-3">
                            <i class="fas fa-shopping-cart fa-3x"></i>
                        </div>
                        <h2 class="display-4 fw-bold text-dark mb-2" data-count="50000">0</h2>
                        <p class="text-muted fw-semibold">Happy Customers</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="counter-card p-4">
                        <div class="text-success mb-3">
                            <i class="fas fa-box-open fa-3x"></i>
                        </div>
                        <h2 class="display-4 fw-bold text-dark mb-2" data-count="10000">0</h2>
                        <p class="text-muted fw-semibold">Products Available</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="counter-card p-4">
                        <div class="text-warning mb-3">
                            <i class="fas fa-truck fa-3x"></i>
                        </div>
                        <h2 class="display-4 fw-bold text-dark mb-2" data-count="25000">0</h2>
                        <p class="text-muted fw-semibold">Orders Delivered</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="counter-card p-4">
                        <div class="text-info mb-3">
                            <i class="fas fa-map-marker-alt fa-3x"></i>
                        </div>
                        <h2 class="display-4 fw-bold text-dark mb-2" data-count="15">0</h2>
                        <p class="text-muted fw-semibold">Cities Served</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="our-story" class="container py-8">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <div class="floating-shape-3"></div>
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                         alt="Our Store"
                         class="img-fluid rounded-3 shadow floating-image">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="ps-lg-5">
                    <h6 class="text-primary mb-3 text-uppercase fw-semibold">Our Journey</h6>
                    <h2 class="display-5 fw-bold text-dark mb-4">From Local Store to Your Favorite Online Market</h2>
                    <p class="text-muted mb-4 lead">Founded with a simple mission: to make quality products accessible to everyone at affordable prices. We started as a small local store and have grown into your trusted online shopping partner.</p>

                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h5 class="text-dark mb-2">2018 - Humble Beginnings</h5>
                                <p class="text-muted mb-0">Started as a single neighborhood store with fresh local produce.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h5 class="text-dark mb-2">2020 - Digital Transformation</h5>
                                <p class="text-muted mb-0">Launched our e-commerce platform to serve customers online.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h5 class="text-dark mb-2">2022 - Nationwide Expansion</h5>
                                <p class="text-muted mb-0">Expanded delivery services to 15 cities across the country.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h5 class="text-dark mb-2">2024 - Customer First</h5>
                                <p class="text-muted mb-0">Reached 50,000 happy customers with 99% satisfaction rate.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="container-fluid bg-gradient-primary text-white py-8">
        <div class="container">
            <div class="row justify-content-center text-center mb-6">
                <div class="col-lg-8">
                    <h6 class="text-white-50 mb-3 text-uppercase fw-semibold">Why Shop With Us</h6>
                    <h2 class="display-4 fw-bold mb-4">The Best Shopping Experience</h2>
                    <p class="lead opacity-75">We're committed to providing you with exceptional service, quality products, and unbeatable value.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="value-card text-center p-5 rounded-4 h-100">
                        <div class="value-icon bg-white text-primary rounded-3 p-4 mb-4 mx-auto">
                            <i class="fas fa-tags fa-3x"></i>
                        </div>
                        <h4 class="text-white mb-3">Best Prices</h4>
                        <p class="opacity-75 mb-0">We offer competitive prices on all our products with daily deals and special discounts for our loyal customers.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-card text-center p-5 rounded-4 h-100">
                        <div class="value-icon bg-white text-success rounded-3 p-4 mb-4 mx-auto">
                            <i class="fas fa-shield-alt fa-3x"></i>
                        </div>
                        <h4 class="text-white mb-3">Quality Guaranteed</h4>
                        <p class="opacity-75 mb-0">All our products are carefully selected and quality-checked to ensure you receive only the best.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-card text-center p-5 rounded-4 h-100">
                        <div class="value-icon bg-white text-warning rounded-3 p-4 mb-4 mx-auto">
                            <i class="fas fa-rocket fa-3x"></i>
                        </div>
                        <h4 class="text-white mb-3">Fast Delivery</h4>
                        <p class="opacity-75 mb-0">Same-day delivery available in most areas. We ensure your orders reach you fresh and on time.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="container py-8">
        <div class="row justify-content-center text-center mb-6">
            <div class="col-lg-8">
                <h6 class="text-primary mb-3 text-uppercase fw-semibold">What We Offer</h6>
                <h2 class="display-4 fw-bold text-dark mb-4">Shop By Categories</h2>
                <p class="text-muted lead">Discover our wide range of products across multiple categories to meet all your daily needs.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="category-card text-center p-5 rounded-4 h-100">
                    <div class="category-icon bg-primary text-white rounded-3 p-4 mb-4 mx-auto">
                        <i class="fas fa-apple-alt fa-3x"></i>
                    </div>
                    <h4 class="text-dark mb-3">Fresh Produce</h4>
                    <p class="text-muted mb-4">Fresh fruits, vegetables, and organic products delivered daily from local farms.</p>
                    <a href="#" class="btn btn-outline-primary">Shop Now</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="category-card text-center p-5 rounded-4 h-100">
                    <div class="category-icon bg-success text-white rounded-3 p-4 mb-4 mx-auto">
                        <i class="fas fa-home fa-3x"></i>
                    </div>
                    <h4 class="text-dark mb-3">Household Essentials</h4>
                    <p class="text-muted mb-4">Everything you need for your home - from cleaning supplies to kitchen essentials.</p>
                    <a href="#" class="btn btn-outline-success">Shop Now</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="category-card text-center p-5 rounded-4 h-100">
                    <div class="category-icon bg-warning text-white rounded-3 p-4 mb-4 mx-auto">
                        <i class="fas fa-utensils fa-3x"></i>
                    </div>
                    <h4 class="text-dark mb-3">Grocery & Staples</h4>
                    <p class="text-muted mb-4">Pantry staples, snacks, beverages, and all your daily grocery needs.</p>
                    <a href="#" class="btn btn-outline-warning">Shop Now</a>
                </div>
            </div>
        </div>
    </section>
    <section class="container-fluid bg-light py-8">
        <div class="container">
            <div class="row justify-content-center text-center mb-6">
                <div class="col-lg-8">
                    <h6 class="text-primary mb-3 text-uppercase fw-semibold">Special Offers</h6>
                    <h2 class="display-4 fw-bold text-dark mb-4">Deals of the Week!</h2>
                    <p class="text-muted lead">Don't miss out on these amazing deals. Limited time offers with incredible savings.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="deal-card card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="deal-badge bg-danger text-white px-3 py-2 rounded-pill mb-3">20% OFF</div>
                            <h4 class="text-dark mb-2">All Natural Italian-Style Chicken Meatballs</h4>
                            <p class="text-muted mb-3">Household Needs</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted text-decoration-line-through me-2">$0.02</span>
                                    <span class="h4 text-success mb-0">$0.02 / each</span>
                                </div>
                                <a href="#" class="btn btn-primary">View Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="deal-card card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="deal-badge bg-success text-white px-3 py-2 rounded-pill mb-3">15% OFF</div>
                            <h4 class="text-dark mb-2">Foster Farms Takeout Crispy Classic Buffalo Wings</h4>
                            <p class="text-muted mb-3">Household Needs</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted text-decoration-line-through me-2">$0.01</span>
                                    <span class="h4 text-success mb-0">$0.01 / each</span>
                                </div>
                                <a href="#" class="btn btn-primary">View Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="deal-card card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="deal-badge bg-warning text-white px-3 py-2 rounded-pill mb-3">25% OFF</div>
                            <h4 class="text-dark mb-2">Angles Bosmohistapage Sweet & Salty Kettle Corn</h4>
                            <p class="text-muted mb-3">Biscuits & Snacks</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted text-decoration-line-through me-2">$0.03</span>
                                    <span class="h4 text-success mb-0">$0.03 / each</span>
                                </div>
                                <a href="#" class="btn btn-primary">View Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="deal-card card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="deal-badge bg-info text-white px-3 py-2 rounded-pill mb-3">30% OFF</div>
                            <h4 class="text-dark mb-2">Blue Diamond Almonds Lightly Salted</h4>
                            <p class="text-muted mb-3">Grocery & Staples</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-muted text-decoration-line-through me-2">$0.02</span>
                                    <span class="h4 text-success mb-0">$0.02 / each</span>
                                </div>
                                <a href="#" class="btn btn-primary">View Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="container-fluid bg-dark text-white py-8">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold mb-4">Ready to Start Shopping?</h2>
                    <p class="lead text-white-50 mb-5">Join thousands of satisfied customers who trust us for their daily shopping needs.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-semibold">
                            <i class="fas fa-shopping-cart me-2"></i>Shop Now
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-semibold">
                            <i class="fas fa-question-circle me-2"></i>Need Help?
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('frontend.layouts.footer')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .min-vh-60 {
            min-height: 60vh;
        }
        .py-8 {
            padding-top: 6rem !important;
            padding-bottom: 6rem !important;
        }
        .py-6 {
            padding-top: 5rem !important;
            padding-bottom: 5rem !important;
        }
        .floating-shape-1 {
            position: absolute;
            top: -50px;
            right: -30px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        .floating-shape-2 {
            position: absolute;
            bottom: -30px;
            left: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation: float 8s ease-in-out infinite reverse;
        }
        .floating-shape-3 {
            position: absolute;
            top: -30px;
            right: -30px;
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 20% 80% 80% 20% / 20% 20% 80% 80%;
            animation: float 7s ease-in-out infinite;
        }
        .floating-image {
            animation: float 5s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        .wave-divider {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }
        .wave-divider svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 100px;
        }
        .wave-divider .shape-fill {
            fill: #FFFFFF;
        }
        .counter-card {
            transition: transform 0.3s ease;
        }
        .counter-card:hover {
            transform: translateY(-10px);
        }
        .timeline {
            position: relative;
            padding-left: 2rem;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, #667eea, #764ba2);
        }
        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
        }
        .timeline-marker {
            position: absolute;
            left: -2.4rem;
            top: 0.5rem;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 0 3px currentColor;
        }
        .timeline-content {
            padding-left: 1rem;
        }
        .value-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease;
        }
        .value-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
        }
        .value-icon {
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .category-card {
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .category-card:hover {
            transform: translateY(-10px);
            border-color: #667eea;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .category-icon {
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .deal-card {
            transition: all 0.3s ease;
        }
        .deal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
        }
        .deal-badge {
            display: inline-block;
            font-weight: 600;
        }
        .btn {
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.counter-card h2');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-count'));
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;
                const updateCounter = () => {
                    current += step;
                    if (current < target) {
                        counter.textContent = Math.floor(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target;
                    }
                };
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            updateCounter();
                            observer.unobserve(entry.target);
                        }
                    });
                });
                observer.observe(counter);
            });
        });
    </script>

@endsection
