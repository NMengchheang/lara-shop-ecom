@extends('frontend.layouts.master')

@section('title', 'Our Portfolio')

@section('content')

    <!-- Spinner Start -->
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar -->
    @include('frontend.layouts.navbar')

    <!-- Hero Section -->
    <section class="container-fluid bg-gradient-primary position-relative overflow-hidden py-8">
        <div class="container">
            <div class="row align-items-center min-vh-60">
                <div class="col-lg-8 mx-auto text-center">
                    <h6 class="text-white-50 mb-3 text-uppercase fw-semibold">Our Work</h6>
                    <h1 class="display-3 fw-bold text-white mb-4">Crafting Digital Excellence</h1>
                    <p class="lead text-white-50 mb-5">Explore our portfolio of innovative projects that showcase our expertise in web development, design, and digital solutions.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="#portfolio" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-semibold">
                            <i class="fas fa-rocket me-2"></i>View Projects
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-semibold">
                            <i class="fas fa-paper-plane me-2"></i>Start Project
                        </a>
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

    <!-- Stats Section -->
    <section class="container-fluid bg-light py-6">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6 text-center">
                    <div class="counter-card p-4">
                        <div class="text-primary mb-3">
                            <i class="fas fa-laptop-code fa-3x"></i>
                        </div>
                        <h2 class="display-4 fw-bold text-dark mb-2" data-count="85">0</h2>
                        <p class="text-muted fw-semibold">Web Projects</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="counter-card p-4">
                        <div class="text-success mb-3">
                            <i class="fas fa-mobile-alt fa-3x"></i>
                        </div>
                        <h2 class="display-4 fw-bold text-dark mb-2" data-count="42">0</h2>
                        <p class="text-muted fw-semibold">Mobile Apps</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="counter-card p-4">
                        <div class="text-warning mb-3">
                            <i class="fas fa-shopping-cart fa-3x"></i>
                        </div>
                        <h2 class="display-4 fw-bold text-dark mb-2" data-count="63">0</h2>
                        <p class="text-muted fw-semibold">E-commerce Sites</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="counter-card p-4">
                        <div class="text-info mb-3">
                            <i class="fas fa-chart-line fa-3x"></i>
                        </div>
                        <h2 class="display-4 fw-bold text-dark mb-2" data-count="28">0</h2>
                        <p class="text-muted fw-semibold">SaaS Platforms</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Filter -->
    <section id="portfolio" class="container py-6">
        <div class="row justify-content-center text-center mb-6">
            <div class="col-lg-8">
                <h6 class="text-primary mb-3 text-uppercase fw-semibold">Our Portfolio</h6>
                <h2 class="display-4 fw-bold text-dark mb-4">Featured Projects</h2>
                <p class="text-muted lead">Discover our diverse range of successful projects across various industries and technologies.</p>
            </div>
        </div>

        <!-- Filter Buttons -->
        <div class="row mb-6">
            <div class="col-12">
                <div class="text-center">
                    <div class="btn-group filter-buttons" role="group">
                        <button type="button" class="btn btn-outline-primary active" data-filter="all">All Projects</button>
                        <button type="button" class="btn btn-outline-primary" data-filter="web">Web Development</button>
                        <button type="button" class="btn btn-outline-primary" data-filter="mobile">Mobile Apps</button>
                        <button type="button" class="btn btn-outline-primary" data-filter="ecommerce">E-commerce</button>
                        <button type="button" class="btn btn-outline-primary" data-filter="saas">SaaS</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Portfolio Grid -->
        <div class="row g-4 portfolio-grid">
            <!-- Project 1 - Web Development -->
            <div class="col-lg-4 col-md-6 portfolio-item" data-category="web">
                <div class="project-card card border-0 shadow-lg h-100">
                    <div class="project-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1556656793-08538906a9f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                             alt="E-Commerce Platform"
                             class="img-fluid">
                        <div class="project-overlay">
                            <div class="project-links">
                                <a href="#" class="project-link" data-bs-toggle="modal" data-bs-target="#projectModal1">
                                    <i class="fas fa-expand"></i>
                                </a>
                                <a href="#" class="project-link">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="project-category text-primary fw-semibold small mb-2">Web Development</div>
                        <h4 class="project-title text-dark mb-3">Modern E-Commerce Platform</h4>
                        <p class="project-description text-muted mb-4">A fully responsive e-commerce solution with advanced inventory management and payment integration.</p>
                        <div class="project-tech">
                            <span class="badge bg-light text-dark me-2">Laravel</span>
                            <span class="badge bg-light text-dark me-2">Vue.js</span>
                            <span class="badge bg-light text-dark">MySQL</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 2 - Mobile App -->
            <div class="col-lg-4 col-md-6 portfolio-item" data-category="mobile">
                <div class="project-card card border-0 shadow-lg h-100">
                    <div class="project-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                             alt="Fitness Mobile App"
                             class="img-fluid">
                        <div class="project-overlay">
                            <div class="project-links">
                                <a href="#" class="project-link" data-bs-toggle="modal" data-bs-target="#projectModal2">
                                    <i class="fas fa-expand"></i>
                                </a>
                                <a href="#" class="project-link">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="project-category text-success fw-semibold small mb-2">Mobile App</div>
                        <h4 class="project-title text-dark mb-3">Fitness Tracking Application</h4>
                        <p class="project-description text-muted mb-4">Cross-platform mobile app for fitness tracking with real-time analytics and social features.</p>
                        <div class="project-tech">
                            <span class="badge bg-light text-dark me-2">React Native</span>
                            <span class="badge bg-light text-dark me-2">Firebase</span>
                            <span class="badge bg-light text-dark">Node.js</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 3 - E-commerce -->
            <div class="col-lg-4 col-md-6 portfolio-item" data-category="ecommerce">
                <div class="project-card card border-0 shadow-lg h-100">
                    <div class="project-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                             alt="Fashion E-commerce"
                             class="img-fluid">
                        <div class="project-overlay">
                            <div class="project-links">
                                <a href="#" class="project-link" data-bs-toggle="modal" data-bs-target="#projectModal3">
                                    <i class="fas fa-expand"></i>
                                </a>
                                <a href="#" class="project-link">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="project-category text-warning fw-semibold small mb-2">E-commerce</div>
                        <h4 class="project-title text-dark mb-3">Fashion Retail Store</h4>
                        <p class="project-description text-muted mb-4">Complete fashion e-commerce platform with AR try-on features and personalized recommendations.</p>
                        <div class="project-tech">
                            <span class="badge bg-light text-dark me-2">Shopify</span>
                            <span class="badge bg-light text-dark me-2">React</span>
                            <span class="badge bg-light text-dark">MongoDB</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 4 - SaaS -->
            <div class="col-lg-4 col-md-6 portfolio-item" data-category="saas">
                <div class="project-card card border-0 shadow-lg h-100">
                    <div class="project-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                             alt="CRM System"
                             class="img-fluid">
                        <div class="project-overlay">
                            <div class="project-links">
                                <a href="#" class="project-link" data-bs-toggle="modal" data-bs-target="#projectModal4">
                                    <i class="fas fa-expand"></i>
                                </a>
                                <a href="#" class="project-link">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="project-category text-info fw-semibold small mb-2">SaaS</div>
                        <h4 class="project-title text-dark mb-3">Enterprise CRM System</h4>
                        <p class="project-description text-muted mb-4">Cloud-based CRM solution with AI-powered analytics and automated workflow management.</p>
                        <div class="project-tech">
                            <span class="badge bg-light text-dark me-2">Laravel</span>
                            <span class="badge bg-light text-dark me-2">Vue.js</span>
                            <span class="badge bg-light text-dark">AWS</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 5 - Web Development -->
            <div class="col-lg-4 col-md-6 portfolio-item" data-category="web">
                <div class="project-card card border-0 shadow-lg h-100">
                    <div class="project-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                             alt="Education Platform"
                             class="img-fluid">
                        <div class="project-overlay">
                            <div class="project-links">
                                <a href="#" class="project-link" data-bs-toggle="modal" data-bs-target="#projectModal5">
                                    <i class="fas fa-expand"></i>
                                </a>
                                <a href="#" class="project-link">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="project-category text-primary fw-semibold small mb-2">Web Development</div>
                        <h4 class="project-title text-dark mb-3">Online Learning Platform</h4>
                        <p class="project-description text-muted mb-4">Interactive education platform with video streaming, quizzes, and progress tracking features.</p>
                        <div class="project-tech">
                            <span class="badge bg-light text-dark me-2">Django</span>
                            <span class="badge bg-light text-dark me-2">React</span>
                            <span class="badge bg-light text-dark">PostgreSQL</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 6 - Mobile App -->
            <div class="col-lg-4 col-md-6 portfolio-item" data-category="mobile">
                <div class="project-card card border-0 shadow-lg h-100">
                    <div class="project-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
                             alt="Food Delivery App"
                             class="img-fluid">
                        <div class="project-overlay">
                            <div class="project-links">
                                <a href="#" class="project-link" data-bs-toggle="modal" data-bs-target="#projectModal6">
                                    <i class="fas fa-expand"></i>
                                </a>
                                <a href="#" class="project-link">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="project-category text-success fw-semibold small mb-2">Mobile App</div>
                        <h4 class="project-title text-dark mb-3">Food Delivery Service</h4>
                        <p class="project-description text-muted mb-4">Real-time food delivery application with GPS tracking and multiple payment options.</p>
                        <div class="project-tech">
                            <span class="badge bg-light text-dark me-2">Flutter</span>
                            <span class="badge bg-light text-dark me-2">Firebase</span>
                            <span class="badge bg-light text-dark">Stripe</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="container-fluid bg-gradient-primary text-white py-8">
        <div class="container">
            <div class="row justify-content-center text-center mb-6">
                <div class="col-lg-8">
                    <h6 class="text-white-50 mb-3 text-uppercase fw-semibold">Client Testimonials</h6>
                    <h2 class="display-4 fw-bold mb-4">What Our Clients Say</h2>
                    <p class="lead opacity-75">Don't just take our word for it - hear from some of our satisfied clients.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card text-center p-5 rounded-4 h-100">
                        <div class="testimonial-image mb-4">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                                 alt="Client"
                                 class="rounded-circle"
                                 style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <div class="testimonial-content">
                            <p class="opacity-75 mb-4">"The team delivered beyond our expectations. Their attention to detail and technical expertise is remarkable."</p>
                            <h5 class="text-white mb-2">John Smith</h5>
                            <p class="opacity-75 mb-0">CEO, Tech Innovations</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card text-center p-5 rounded-4 h-100">
                        <div class="testimonial-image mb-4">
                            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                                 alt="Client"
                                 class="rounded-circle"
                                 style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <div class="testimonial-content">
                            <p class="opacity-75 mb-4">"Outstanding work! They transformed our vision into a beautiful, functional website that drives results."</p>
                            <h5 class="text-white mb-2">Sarah Johnson</h5>
                            <p class="opacity-75 mb-0">Marketing Director, Global Brands</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card text-center p-5 rounded-4 h-100">
                        <div class="testimonial-image mb-4">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80"
                                 alt="Client"
                                 class="rounded-circle"
                                 style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <div class="testimonial-content">
                            <p class="opacity-75 mb-4">"Professional, reliable, and highly skilled. They delivered our mobile app on time and within budget."</p>
                            <h5 class="text-white mb-2">Michael Brown</h5>
                            <p class="opacity-75 mb-0">Founder, Startup Ventures</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="container-fluid bg-dark text-white py-8">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold mb-4">Ready to Start Your Project?</h2>
                    <p class="lead text-white-50 mb-5">Let's discuss how we can bring your ideas to life with our expertise and innovative solutions.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-semibold">
                            <i class="fas fa-paper-plane me-2"></i>Get Started
                        </a>
                        {{-- <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill fw-semibold">
                            <i class="fas fa-users me-2"></i>Learn About Us
                        </a> --}}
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

        /* Wave Divider */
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

        /* Project Cards */
        .project-card {
            transition: all 0.3s ease;
        }

        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
        }

        .project-image {
            height: 250px;
            overflow: hidden;
        }

        .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .project-card:hover .project-image img {
            transform: scale(1.1);
        }

        .project-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(102, 126, 234, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .project-card:hover .project-overlay {
            opacity: 1;
        }

        .project-links {
            display: flex;
            gap: 1rem;
        }

        .project-link {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .project-link:hover {
            transform: scale(1.1);
        }

        /* Filter Buttons */
        .filter-buttons .btn {
            border-radius: 25px;
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        .filter-buttons .btn.active {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }

        /* Testimonial Cards */
        .testimonial-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
        }

        /* Counter Cards */
        .counter-card {
            transition: transform 0.3s ease;
        }

        .counter-card:hover {
            transform: translateY(-10px);
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Portfolio Filter Animation */
        .portfolio-item {
            transition: all 0.3s ease;
        }

        .portfolio-item.hidden {
            display: none;
        }
    </style>

    <script>
        // Animated Counter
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

            // Portfolio Filter
            const filterButtons = document.querySelectorAll('.filter-buttons .btn');
            const portfolioItems = document.querySelectorAll('.portfolio-item');

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    // Add active class to clicked button
                    this.classList.add('active');

                    const filterValue = this.getAttribute('data-filter');

                    portfolioItems.forEach(item => {
                        if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                            item.classList.remove('hidden');
                        } else {
                            item.classList.add('hidden');
                        }
                    });
                });
            });
        });
    </script>

@endsection
