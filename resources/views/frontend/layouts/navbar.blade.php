@php
    use App\Models\Cart;

    $cartCount = 0;
    if (Auth::check()) {
        // Fetch the actual cart count for the authenticated user
        $cartCount = Cart::where('user_id', Auth::id())->count();
    }
@endphp

<style>
/* --- GENERAL NAVBAR STYLES --- */
.container-fluid.fixed-top {
    background: #ffffff;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    z-index: 1030;
    border-bottom: 1px solid #f0f0f0;
}

.topbar {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    padding: 6px 0;
    font-size: 0.85rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.navbar-brand {
    position: relative;
    padding: 5px 0;
    /* Removed margin-right: auto; from previous code for better alignment */
}

.navbar-brand .navbar-logo {
    height: 50px;
    width: 50px;
    border-radius: 8px;
    object-fit: cover;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 2px solid transparent;
    background: linear-gradient(135deg, #e74c3c, #e67e22);
    padding: 2px;
}

.navbar-brand .navbar-logo:hover {
    transform: rotate(5deg) scale(1.1);
    border-color: #e74c3c;
}

.navbar-nav {
    gap: 5px;
}

.navbar-nav .nav-link {
    padding: 12px 24px;
    margin: 0 2px;
    border-radius: 10px;
    font-weight: 600;
    color: #2c3e50;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    background: transparent;
}

.navbar-nav .nav-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(231, 76, 60, 0.1), transparent);
    transition: left 0.5s ease;
}

.navbar-nav .nav-link:hover::before {
    left: 100%;
}

.navbar-nav .nav-link:not(.active):hover {
    background: rgba(231, 76, 60, 0.05);
    color: #e74c3c;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(231, 76, 60, 0.15);
}

.navbar-nav .nav-link.active {
    background: linear-gradient(135deg, #e74c3c 0%, #e67e22 100%);
    color: #ffffff !important;
    font-weight: 600;
    box-shadow: 0 6px 20px rgba(231, 76, 60, 0.3);
    transform: translateY(-1px);
}

.navbar-nav .nav-link.active::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 30px;
    height: 3px;
    background: #ffffff;
    border-radius: 2px;
}

/* --- CART & AUTH STYLES --- */
.cart-icon {
    position: relative;
    transition: all 0.3s ease;
    background: rgba(52, 73, 94, 0.05);
    padding: 10px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: auto;
}

.cart-icon:hover {
    background: rgba(231, 76, 60, 0.1);
    transform: translateY(-2px);
}

.cart-icon i {
    color: #34495e;
    transition: color 0.3s ease;
    font-size: 1.2rem;
}

.cart-icon:hover i {
    color: #e74c3c;
}

.cart-badge {
    background: linear-gradient(135deg, #e74c3c 0%, #e67e22 100%) !important;
    color: #ffffff !important;
    font-weight: 700;
    font-size: 0.7rem;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(231, 76, 60, 0.4);
    animation: bounce 2s infinite;
    position: absolute;
    top: -5px;
    right: -5px;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-3px);
    }
    60% {
        transform: translateY(-2px);
    }
}

.auth-section {
    display: flex;
    align-items: center;
    gap: 12px;
}

.auth-btn {
    background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 10px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(44, 62, 80, 0.2);
}

.auth-btn:hover {
    background: linear-gradient(135deg, #e74c3c 0%, #e67e22 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(231, 76, 60, 0.3);
}

/* --- USER DROPDOWN STYLES --- */
.user-dropdown .dropdown-toggle {
    background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    padding: 8px 15px 8px 8px;
    box-shadow: 0 4px 15px rgba(44, 62, 80, 0.2);
    transition: all 0.3s ease;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
}

.user-dropdown .dropdown-toggle:hover,
.user-dropdown .dropdown-toggle:focus,
.user-dropdown .dropdown-toggle[aria-expanded="true"] {
    background: linear-gradient(135deg, #e74c3c 0%, #e67e22 100%);
    color: #ffffff;
    box-shadow: 0 6px 20px rgba(231, 76, 60, 0.3);
    transform: translateY(-2px);
}

.user-dropdown .dropdown-toggle img {
    border: 2px solid rgba(255, 255, 255, 0.8);
    transition: all 0.3s ease;
}

.dropdown-menu {
    border: none;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    background: #ffffff;
    padding: 8px 0;
    min-width: 220px;
    margin-top: 10px !important;
    border: 1px solid #f8f9fa;
}

.dropdown-item {
    padding: 12px 20px;
    color: #2c3e50;
    font-weight: 500;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 12px;
    border-left: 3px solid transparent;
}

.dropdown-item:hover,
.dropdown-item:focus {
    background: linear-gradient(135deg, #e74c3c 0%, #e67e22 100%);
    color: #ffffff;
    border-left-color: #ffffff;
    padding-left: 25px;
}

.order-history-item {
    background: rgba(52, 152, 219, 0.05) !important;
    border-left: 3px solid #3498db !important;
}

.order-history-item:hover {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%) !important;
    border-left-color: #ffffff !important;
}

.logout-item {
    border-left: 3px solid #e74c3c !important;
}

.logout-item:hover {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%) !important;
}

/* --- MOBILE SPECIFIC STYLES --- */
.navbar-toggler {
    border: none;
    padding: 8px 10px;
    border-radius: 8px;
    background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
    color: white;
    transition: all 0.3s ease;
}

@media (max-width: 1199.98px) {
    /* Mobile nav links */
    .navbar-nav .nav-link {
        margin: 4px 0;
        padding: 14px 20px;
        border-radius: 8px;
        text-align: center;
    }
    .navbar-nav .nav-link.active::after {
        display: none;
    }

    /* Mobile auth section */
    .navbar-collapse .auth-section {
        flex-direction: row;
        align-items: center;
        justify-content: center;
        padding: 15px 0;
        border-top: 1px solid #ecf0f1;
        margin-top: 15px;
        gap: 15px;
        flex-wrap: wrap;
    }

    .auth-btn {
        width: auto;
        text-align: center;
        margin: 0;
        padding: 10px 20px;
    }

    .cart-icon, .login-icon {
        width: auto;
        text-align: center;
        margin: 0;
        padding: 10px;
    }

    .cart-badge {
        top: -8px;
        right: -8px;
    }

    /* Adjust for better mobile alignment of the main block */
    .navbar-brand {
        margin-right: auto;
    }
}
</style>

<div class="container-fluid fixed-top">
    <div class="container px-0">
        <nav class="navbar navbar-light bg-white navbar-expand-xl">

            <div class="navbar-nav me-auto d-none d-xl-flex">
                <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    Shop
                </a>
            </div>
            <div class="d-flex w-100 w-xl-auto align-items-center">
                <a href="{{ route('cart') }}" class="cart-icon position-relative d-xl-none me-2">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill">
                        {{ $cartCount }}
                    </span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse bg-white" id="navbarCollapse">

                <div class="navbar-nav d-xl-none">
                    <a href="{{ route('home') }}" class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Shop
                    </a>
                </div>

                @if (Route::has('login'))
                    <div class="auth-section ms-xl-auto">
                        @auth
                            <a href="{{ route('cart') }}" class="cart-icon position-relative d-none d-xl-flex">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                                <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill">
                                    {{ $cartCount }}
                                </span>
                            </a>

                            <div class="user-dropdown dropdown">
                                <button class="dropdown-toggle" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ asset('logo/logo-onlineshop.png') }}" alt="{{ Auth::user()->name }}"
                                        class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;">
                                    <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                                    <li>
                                        <a class="dropdown-item order-history-item" href="{{ route('order.history') }}">
                                            <i class="fas fa-clipboard-list"></i>Order History
                                        </a>
                                    </li>
                                    @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                        <li>
                                            <a class="dropdown-item" href="{{ route('api-tokens.index') }}">
                                                <i class="fas fa-code"></i>API Tokens
                                            </a>
                                        </li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item logout-item">
                                                <i class="fas fa-sign-out-alt"></i>Log Out
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <a href="{{ route('cart') }}" class="cart-icon position-relative d-none d-xl-flex">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                                <span class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill">0</span>
                            </a>
                            <a href="{{ route('login') }}" class="auth-btn" style="width: 100px">Sign In</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="auth-btn">Register</a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
            </nav>
    </div>
</div>
