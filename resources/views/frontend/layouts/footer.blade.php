
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-light mb-3">Why People Like us!</h4>
                        <p class="mb-4">typesetting, remaining essentially unchanged. It was
                            popularised in the 1960s with the like Aldus PageMaker including of Lorem Ipsum.</p>
                        <a href="" class="btn border-secondary py-2 px-4 rounded-pill text-primary">Read More</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="text-light mb-3">Shop Info</h4>
                        {{-- <a class="btn-link" href="{{ route('about') }}">About Us</a> --}}
                        {{-- <a class="btn-link" href="{{ route('contact') }}">Contact Us</a> --}}
                        <a class="btn-link" href="">Privacy Policy</a>
                        <a class="btn-link" href="">Terms & Condition</a>
                        <a class="btn-link" href="">Return Policy</a>
                        <a class="btn-link" href="">FAQs & Help</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex flex-column text-start footer-item">
                        <h4 class="text-light mb-3">Account</h4>
                        <a class="btn-link" href="">My Account</a>
                        <a class="btn-link" href="">Shop details</a>
                        <a class="btn-link" href="">Shopping Cart</a>
                        <a class="btn-link" href="">Wishlist</a>
                        <a class="btn-link" href="">Order History</a>
                        <a class="btn-link" href="">International Orders</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-item">
                        <h4 class="text-light mb-3">Contact</h4>
                        <p>Address: 1429 Netus Rd, NY 48247</p>
                        <p>Email: Example@gmail.com</p>
                        <p>Phone: +0123 4567 8910</p>
                        <p>Payment Accepted</p>
                        <img src="{{ asset('fruitables/img/payment.png') }}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid copyright bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-light"><a href="#"><i class="fas fa-copyright text-light me-2"></i>Your Site Name</a>, All right reserved.</span>
                </div>
            </div>
        </div>
    </div>
<style>
    .container-fluid.bg-dark.footer {
        /* Define colors as custom properties (variables) specific to the footer */
        --footer-primary-color: #1a237e;
        --footer-light-text-color: #ffffff;
        --footer-accent-color: #42a5f5;
        --footer-dark-background: #0d1137;

        /* Apply background and default text color */
        background-color: var(--footer-dark-background) !important;
        color: var(--footer-light-text-color);
        border-top: 5px solid var(--footer-accent-color);
        padding-top: 5rem;
        padding-bottom: 5rem;
    }
    .container-fluid.footer .footer-item h4.text-light {
        color: var(--footer-light-text-color) !important;
        font-size: 1.5rem;
        font-weight: 700;
        border-bottom: 2px solid var(--footer-accent-color);
        display: inline-block;
        padding-bottom: 0.5rem;
        margin-bottom: 1.5rem !important;
    }
    .container-fluid.footer .footer-item p {
        color: #cccccc;
    }
    .container-fluid.footer .footer-item .btn-link {
        color: #cccccc;
        text-decoration: none;
        font-size: 1rem;
        padding: 5px 0;
        margin-bottom: 5px;
        transition: color 0.3s ease, padding-left 0.3s ease;
        border-left: 2px solid transparent;
    }
    .container-fluid.footer .footer-item .btn-link:hover {
        color: var(--footer-accent-color);
        padding-left: 10px;
        border-left: 2px solid var(--footer-accent-color);
    }
    .container-fluid.footer .footer-item .btn.border-secondary {
        background-color: transparent;
        color: var(--footer-accent-color) !important;
        border: 2px solid var(--footer-accent-color) !important;
        border-radius: 50px !important;
        font-weight: 600;
        transition: background-color 0.3s ease, color 0.3s ease;
    }
    .container-fluid.footer .footer-item .btn.border-secondary:hover {
        background-color: var(--footer-accent-color);
        color: var(--footer-light-text-color) !important;
    }
    .container-fluid.copyright {
        background-color: #05092a !important;
    }
    .container-fluid.copyright a {
        color: var(--footer-accent-color) !important;
        text-decoration: none;
    }
    .container-fluid.copyright span {
        color: #cccccc !important;
    }
</style>
