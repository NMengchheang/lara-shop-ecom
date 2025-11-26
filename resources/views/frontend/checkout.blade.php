@extends('frontend.layouts.master')
@section('title', 'Secure Checkout')
@section('content')
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    @include('frontend.layouts.navbar')
    <section class="container-fluid bg-gradient-primary py-4" style="margin-top: 120px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-5 fw-bold text-white mb-2">Secure Checkout</h1>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="security-badge bg-white rounded-3 p-3 shadow-sm">
                        <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                        <p class="small mb-0 fw-semibold">100% Secure Payment</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="container py-5">
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-transparent py-4">
                        <h3 class="text-dark mb-0">
                            <i class="fas fa-user-circle me-2 text-primary"></i>
                            Billing Information
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                            @csrf
                            <div class="row g-4 mb-4">
                                <div class="col-md-12 col-lg-6">
                                    <div class="form-item w-100">
                                        <label class="form-label fw-semibold text-dark">First Name <span class="text-danger">*</span></label>
                                        <input type="text" name="first_name" id="first_name" class="form-control"
                                               value="{{ old('first_name', Auth::user()->first_name ?? '') }}"
                                               required maxlength="100" placeholder="Enter your first name">
                                        <div class="invalid-feedback" id="first_name_error"></div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6">
                                    <div class="form-item w-100">
                                        <label class="form-label fw-semibold text-dark">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" name="last_name" id="last_name" class="form-control"
                                               value="{{ old('last_name', Auth::user()->last_name ?? '') }}"
                                               required maxlength="100" placeholder="Enter your last name">
                                        <div class="invalid-feedback" id="last_name_error"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-item mb-4">
                                <label class="form-label fw-semibold text-dark">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" name="mobile" id="mobile" class="form-control"
                                       value="{{ old('mobile', Auth::user()->mobile ?? '') }}"
                                       required pattern="[0-9+\-\s()]{8,20}" maxlength="20" placeholder="0XX XXX XXX">
                                <div class="invalid-feedback" id="mobile_error"></div>
                            </div>
                            <div class="form-item mb-4">
                                <label class="form-label fw-semibold text-dark">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control"
                                       value="{{ old('email', Auth::user()->email ?? '') }}"
                                       required maxlength="255" placeholder="your.email@example.com">
                                <div class="invalid-feedback" id="email_error"></div>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-12 col-lg-6">
                                    <div class="form-item w-100">
                                        <label class="form-label fw-semibold text-dark">Country <span class="text-danger">*</span></label>
                                        <input type="text" name="country" id="country" class="form-control"
                                               value="{{ old('country', 'Cambodia') }}"
                                               required maxlength="100" placeholder="Your country">
                                        <div class="invalid-feedback" id="country_error"></div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6">
                                    <div class="form-item w-100">
                                        <label class="form-label fw-semibold text-dark">City <span class="text-danger">*</span></label>
                                        <input type="text" name="city" id="city" class="form-control"
                                               value="{{ old('city') }}"
                                               required maxlength="100" placeholder="Your city">
                                        <div class="invalid-feedback" id="city_error"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-item mb-4">
                                <label class="form-label fw-semibold text-dark">Complete Address <span class="text-danger">*</span></label>
                                <input type="text" name="address" id="address" class="form-control"
                                       placeholder="House number, street name, district"
                                       value="{{ old('address') }}"
                                       required maxlength="255">
                                <div class="invalid-feedback" id="address_error"></div>
                            </div>
                            <div class="form-item mb-4">
                                <label class="form-label fw-semibold text-dark">Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" id="payment_method" class="form-control" required>
                                    <option value="" disabled selected>Select Payment Method</option>
                                    <option value="khqr" {{ old('payment_method') == 'khqr' ? 'selected' : '' }}>KHQR</option>
                                    <option value="cod" {{ old('payment_method') == 'cod' ? 'selected' : '' }}>Cash on Delivery (COD)</option>
                                </select>
                                <div class="invalid-feedback" id="payment_method_error"></div>
                            </div>
                            <div class="form-item mb-4">
                                <label class="form-label fw-semibold text-dark">Order Notes (Optional)</label>
                                <textarea name="notes" class="form-control" spellcheck="false" cols="30" rows="5"
                                          placeholder="Special instructions, delivery preferences, or any other notes..."
                                          maxlength="500">{{ old('notes') }}</textarea>
                            </div>
                            @if(isset($orderReference))
                                <input type="hidden" name="order_reference" id="order_reference" value="{{ $orderReference }}">
                            @endif
                            <input type="hidden" name="submit_token" id="submit_token" value="">
                            <button type="button" class="btn btn-primary btn-lg w-100 py-3" id="placeOrderBtn" data-loading-text="Processing...">
                                <i class="fas fa-lock me-2"></i>Place Order
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body text-center p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="security-feature">
                                    <i class="fas fa-lock fa-2x text-primary mb-2"></i>
                                    <h6 class="fw-semibold mb-1">SSL Secure</h6>
                                    <p class="text-muted small mb-0">256-bit Encryption</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="security-feature">
                                    <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                                    <h6 class="fw-semibold mb-1">PCI Compliant</h6>
                                    <p class="text-muted small mb-0">Payment Security</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="security-feature">
                                    <i class="fas fa-user-shield fa-2x text-primary mb-2"></i>
                                    <h6 class="fw-semibold mb-1">Privacy Protected</h6>
                                    <p class="text-muted small mb-0">Your Data is Safe</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg sticky-top" style="top: 100px;">
                    <div class="card-header bg-transparent py-4">
                        <h3 class="text-dark mb-0">
                            <i class="fas fa-receipt me-2 text-primary"></i>
                            Order Summary
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="order-items mb-4">
                            <h6 class="text-dark fw-semibold mb-3">Items ({{ $cartItems->count() ?? 0 }})</h6>
                            @if(isset($cartItems) && $cartItems->count() > 0)
                                @foreach($cartItems as $item)
                                <div class="order-item d-flex align-items-center mb-3 pb-3 border-bottom">
                                    <img src="{{ asset($item->product->image) }}"
                                        alt="{{ $item->product->name }}"
                                        class="rounded-2 me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 text-dark small">{{ Str::limit($item->product->name, 30) }}</h6>
                                        @if($item->is_deal)
                                            <p class="text-muted small mb-0">
                                                Qty: {{ $item->quantity }} ×
                                                <span class="text-danger fw-bold">${{ number_format($item->price, 2) }}</span>
                                                <small class="text-decoration-line-through text-muted ms-1">
                                                    ${{ number_format($item->product->price, 2) }}
                                                </small>
                                            </p>
                                            <small class="text-success">
                                                <i class="fas fa-tag me-1"></i>Deal Applied
                                            </small>
                                        @else
                                            <p class="text-muted small mb-0">Qty: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                                        @endif
                                    </div>
                                    <span class="text-success fw-semibold">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="pricing-breakdown">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-semibold">${{ number_format($subtotal ?? 0, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Shipping</span>
                                <div>
                                    <span class="fw-semibold">${{ number_format($shipping ?? 0, 2) }}</span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Tax</span>
                                <span class="fw-semibold">${{ number_format($tax ?? 0, 2) }}</span>
                            </div>
                            @if(($discount ?? 0) > 0)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-success">Discount</span>
                                <span class="fw-semibold text-success">-${{ number_format($discount ?? 0, 2) }}</span>
                            </div>
                            @endif
                            <hr class="my-3">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="h5 text-dark fw-bold">Total</span>
                                <span class="h4 text-success fw-bold">${{ number_format($total ?? 0, 2) }}</span>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="trust-badges mb-3">
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-lock me-1"></i>
                                Your payment information is secure and encrypted
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade" id="khqrModal" tabindex="-1" aria-labelledby="khqrModalLabel" aria-hidden="true"
         data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-gradient-primary text-white">
                    <h5 class="modal-title" id="khqrModalLabel">
                        <i class="fas fa-qrcode me-2"></i>
                        <span style="color: white">KHQR Payment</span>
                    </h5>
                </div>
                <div class="modal-body text-center p-5">
                    <div class="amount-display mb-4">
                        <h4 class="text-dark fw-bold mb-1">Total Amount</h4>
                        <h2 class="text-success fw-bold">${{ number_format($total, 2) }}</h2>
                    </div>
                    @if(isset($khqrQrString) && $khqrQrString)
                        <div id="khqrQrCode" class="my-4 mx-auto" style="width: 250px; height: 250px;"></div>
                        <div id="paymentStatusMessage" class="mt-4">
                            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                            <span class="text-primary fw-semibold">Initializing secure payment session...</span>
                        </div>
                        <div id="countdownTimer" class="mt-3">
                            <div class="countdown-display">
                                <i class="fas fa-clock me-2 text-muted"></i>
                                <span id="timeRemaining" class="fw-semibold">05:00</span>
                                <small class="text-muted ms-1">remaining</small>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning my-4">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            QR Code temporarily unavailable
                        </div>
                        <p class="text-muted">Please try again or use another payment method</p>
                    @endif
                </div>
                <div class="modal-footer justify-content-center border-top-0">
                    <button type="button" class="btn btn-outline-danger px-4" id="cancelPaymentBtn">
                        <i class="fas fa-times me-2"></i>Cancel Order
                    </button>
                </div>
            </div>
        </div>
    </div>
    @include('frontend.layouts.footer')
    <style>
        .bg-gradient-primary {
            background: red;
        }
        .breadcrumb-light .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }
        .breadcrumb-light .breadcrumb-item.active {
            color: white;
        }
        .security-badge {
            transition: transform 0.3s ease;
        }
        .security-badge:hover {
            transform: translateY(-2px);
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .security-feature {
            transition: transform 0.3s ease;
        }
        .security-feature:hover {
            transform: translateY(-3px);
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
        .sticky-top {
            position: sticky;
            z-index: 100;
        }
        .order-item {
            transition: background-color 0.3s ease;
        }
        .order-item:hover {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 0.5rem;
            margin: -0.5rem -0.5rem 0.5rem -0.5rem;
        }
        .trust-badges img {
            transition: transform 0.3s ease;
        }
        .trust-badges img:hover {
            transform: scale(1.1);
        }
        #khqrModal .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }
        .progress {
            border-radius: 10px;
            overflow: hidden;
        }
        .qr-expired-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { opacity: 0.7; }
            50% { opacity: 1; }
            100% { opacity: 0.7; }
        }
        .expiring-soon {
            border: 2px solid #ffc107 !important;
            animation: warning-pulse 1s infinite;
        }
        @keyframes warning-pulse {
            0% { border-color: #ffc107; }
            50% { border-color: #ff6b6b; }
            100% { border-color: #ffc107; }
        }
        @keyframes blink {
            0% { opacity: 1; }
            50% { opacity: 0.3; }
            100% { opacity: 1; }
        }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }
        .critical-warning {
            animation: pulse-red 2s infinite;
            border: 2px solid #dc3545 !important;
        }
        .countdown-display {
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            display: inline-block;
        }
        .amount-display {
            background: linear-gradient(135deg, #f8f9ff, #ffffff);
            padding: 0.5rem;
            border-radius: 15px;
            border: 2px solid #e9ecef;
        }
        .form-item {
            margin-bottom: 1rem;
        }
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .form-control {
            width: 100%;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkoutForm = document.getElementById('checkoutForm');
            const paymentMethodSelect = document.getElementById('payment_method');
            const khqrModal = new bootstrap.Modal(document.getElementById('khqrModal'));
            const placeOrderBtn = document.getElementById('placeOrderBtn');
            const cancelPaymentBtn = document.getElementById('cancelPaymentBtn');
            const statusMessageDiv = document.getElementById('paymentStatusMessage');
            const paymentProgress = document.getElementById('paymentProgress');
            const submitTokenInput = document.getElementById('submit_token');
            const timeRemainingElement = document.getElementById('timeRemaining');
            const khqrQrString = @json($khqrQrString ?? null);
            const orderReference = @json($orderReference ?? null);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            const khqrMd5 = "{{ $khqrData->data['md5'] ?? '' }}";
            console.log("KHQR MD5 (Reference):", khqrMd5);
            const SECURITY = {
                POLLING_INTERVAL: 2000,
                MAX_PAYMENT_ATTEMPTS: 150,
                QR_VALIDITY_TIMEOUT: 300000,
                QR_VALIDITY_SECONDS: 300
            };
            class SecurePaymentController {
                constructor() {
                    this.pollingInterval = null;
                    this.qrValidityInterval = null;
                    this.countdownInterval = null;
                    this.attempts = 0;
                    this.sessionId = this.generateSessionId();
                    this.isActive = false;
                    this.submitToken = null;
                    this.qrValid = true;
                    this.timeRemaining = SECURITY.QR_VALIDITY_SECONDS;

                    console.log('🛡️ Payment Controller Initialized');
                }
                generateSessionId() {
                    return 'sess_' + Math.random().toString(36).substr(2, 16) + '_' + Date.now();
                }
                async initializePayment(orderReference) {
                    console.log('🚀 Starting payment with session:', this.sessionId);
                    if (this.isActive) {
                        console.warn('Payment session already active');
                        return false;
                    }
                    try {
                        const qrValid = await this.checkQRValidity(orderReference);
                        if (!qrValid) {
                            this.handleQRExpired();
                            return false;
                        }
                        await this.registerSecureSession(orderReference);
                        this.isActive = true;
                        this.attempts = 0;
                        this.qrValid = true;
                        this.timeRemaining = SECURITY.QR_VALIDITY_SECONDS;
                        this.startCountdownTimer();
                        this.startQRValidityMonitoring(orderReference);
                        this.startSecurePolling(orderReference);
                        return true;
                    } catch (error) {
                        console.error('Failed to initialize payment:', error);
                        this.handleSecurityError('Failed to initialize secure payment session');
                        return false;
                    }
                }

                async checkQRValidity(orderReference) {
                    try {
                        const response = await fetch('{{ route('payment.qr.validity') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                order_reference: orderReference
                            })
                        });

                        if (!response.ok) {
                            throw new Error(`QR validity check failed: ${response.status}`);
                        }

                        const data = await response.json();
                        console.log('🔍 QR Validity Check:', data);
                        return data.valid;
                    } catch (error) {
                        console.error('QR validity check error:', error);
                        return false;
                    }
                }
                startCountdownTimer() {
                    this.updateCountdownDisplay();
                    this.countdownInterval = setInterval(() => {
                        this.timeRemaining--;
                        this.updateCountdownDisplay();
                        if (this.timeRemaining === 120) {
                            this.showTimeWarning('QR code expiring in 2 minutes! Please scan quickly.');
                        }
                        if (this.timeRemaining === 60) {
                            this.showTimeWarning('QR code expiring in 1 minute! Please scan quickly.');
                        }
                        if (this.timeRemaining === 30) {
                            this.showTimeWarning();
                        }
                        if (this.timeRemaining <= 0) {
                            this.handleQRExpired();
                        }
                    }, 1000);
                }
                updateCountdownDisplay() {
                    if (timeRemainingElement) {
                        const minutes = Math.floor(this.timeRemaining / 60);
                        const seconds = this.timeRemaining % 60;
                        timeRemainingElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                        if (this.timeRemaining <= 30) {
                            timeRemainingElement.className = 'text-danger fw-bold';
                            timeRemainingElement.style.animation = 'blink 1s infinite';
                        } else if (this.timeRemaining <= 60) {
                            timeRemainingElement.className = 'text-warning fw-bold';
                        } else {
                            timeRemainingElement.className = 'text-muted';
                            timeRemainingElement.style.animation = 'none';
                        }
                    }
                }
                showTimeWarning(message) {
                    const qrContainer = document.getElementById('khqrQrCode');
                    if (qrContainer) {
                        qrContainer.classList.add('expiring-soon');
                    }
                    this.updateUI('warning', message);
                }
                async handleQRExpired() {
                    console.log('⌛ QR Code expired - invalidating...');
                    this.qrValid = false;
                    this.stopAllIntervals();
                    await this.invalidateQRCode();
                    this.updateUI('error', 'QR code expired. Closing popup...');
                    this.updateProgress(0);
                    this.disableQRCode();
                    setTimeout(() => {
                        if (document.getElementById('khqrModal').classList.contains('show')) {
                            khqrModal.hide();
                            console.log('✅ Popup closed due to QR expiration');
                        }
                    }, 4000);
                    this.enableCancelButton('Close');
                }
                async invalidateQRCode() {
                    try {
                        const response = await fetch('{{ route('payment.qr.invalidate') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                order_reference: orderReference
                            })
                        });
                        if (!response.ok) {
                            throw new Error(`QR invalidation failed: ${response.status}`);
                        }
                        const data = await response.json();
                        console.log('🗑️ QR Code Invalidated:', data);
                    } catch (error) {
                        console.error('Failed to invalidate QR:', error);
                    }
                }
                disableQRCode() {
                    const qrContainer = document.getElementById('khqrQrCode');
                    if (qrContainer) {
                        qrContainer.style.opacity = '0.5';
                        qrContainer.style.filter = 'grayscale(100%)';
                        const overlay = document.createElement('div');
                        overlay.className = 'qr-expired-overlay';
                        overlay.innerHTML = `
                            <div class="text-center">
                                <i class="fas fa-ban text-danger mb-2" style="font-size: 2rem;"></i>
                                <p class="text-danger mb-0 fw-bold">Time Expired</p>
                                <small class="text-muted">QR code no longer valid</small>
                            </div>
                        `;
                        qrContainer.style.position = 'relative';
                        qrContainer.appendChild(overlay);
                    }
                }
                async registerSecureSession(orderReference) {
                    const response = await fetch('{{ route('payment.session.start') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            order_reference: orderReference,
                            session_id: this.sessionId,
                            timestamp: Date.now()
                        })
                    });
                    if (!response.ok) {
                        throw new Error(`Session registration failed: ${response.status}`);
                    }
                    const data = await response.json();
                    if (data.status !== 'session_created') {
                        throw new Error('Invalid session response');
                    }
                    console.log('🔐 Secure Session Created');
                }

                startSecurePolling(orderReference) {
                    this.updateUI('info', `Secure payment started. QR expires in ${SECURITY.QR_VALIDITY_SECONDS/60} minutes.`);
                    this.updateProgress(10);
                    this.pollingInterval = setInterval(async () => {
                        if (this.attempts >= SECURITY.MAX_PAYMENT_ATTEMPTS) {
                            this.handleTimeout();
                            return;
                        }
                        if (!this.qrValid) {
                            return;
                        }
                        this.attempts++;
                        await this.checkPaymentStatusSecure(orderReference);
                    }, SECURITY.POLLING_INTERVAL);
                }

                async checkPaymentStatusSecure(orderReference) {
                    try {
                        const progress = Math.min(10 + (this.attempts / SECURITY.MAX_PAYMENT_ATTEMPTS) * 90, 95);
                        this.updateProgress(progress);
                        // this.updateUI('warning', `${this.getStatusMessage()} (QR expires in ${this.formatTime(this.timeRemaining)})`);
                        const response = await fetch('{{ route('payment.status.secure') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                order_hash: orderReference,
                                session_id: this.sessionId,
                                attempt: this.attempts
                            })
                        });
                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}`);
                        }
                        const data = await response.json();
                        console.log('📊 Payment Status Check:', data);
                        switch (data.status) {
                            case 'paid':
                                await this.handlePaymentSuccess(orderReference);
                                break;
                            case 'qr_expired':
                                this.handleQRExpired();
                                break;
                            case 'invalid_session':
                            case 'expired':
                                this.handleSessionInvalid(data.status);
                                break;
                            case 'error':
                                this.handlePaymentError(data.message);
                                break;
                            default:
                                break;
                        }
                    } catch (error) {
                        console.error('Secure status check failed:', error);
                        this.updateUI('warning', `Verifying payment... (QR expires in ${this.formatTime(this.timeRemaining)})`);
                    }
                }

                formatTime(seconds) {
                    const minutes = Math.floor(seconds / 60);
                    const remainingSeconds = seconds % 60;
                    return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
                }

                async handlePaymentSuccess(orderReference) {
                    this.stopAllIntervals();
                    this.updateProgress(100);
                    this.updateUI('success', 'Payment verified! Securing your order...');
                    try {
                        this.submitToken = await this.getSubmitToken(orderReference);
                        await new Promise(resolve => setTimeout(resolve, 1500));
                        this.submitOrderSecurely();
                    } catch (error) {
                        this.handleSecurityError('Failed to secure order submission');
                    }
                }

                async getSubmitToken(orderReference) {
                    const response = await fetch('{{ route('payment.submit.token') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            order_reference: orderReference
                        })
                    });
                    if (!response.ok) {
                        throw new Error('Failed to get security token');
                    }
                    const data = await response.json();
                    console.log('🔑 Submit Token Received');
                    return data.submit_token;
                }

                submitOrderSecurely() {
                    if (!this.submitToken) {
                        throw new Error('No security token available');
                    }
                    submitTokenInput.value = this.submitToken;
                    khqrModal.hide();
                    placeOrderBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Order Secured - Processing...';
                    placeOrderBtn.disabled = true;
                    setTimeout(() => {
                        checkoutForm.submit();
                    }, 500);
                }

                handleSessionInvalid(reason) {
                    this.stopAllIntervals();
                    this.updateUI('error', `Security session ${reason}. Please refresh and try again.`);
                    this.enableCancelButton('Close');
                }

                handlePaymentError(message) {
                    this.stopAllIntervals();
                    this.updateUI('error', message || 'Payment processing error');
                    this.enableCancelButton('Close');
                }

                handleTimeout() {
                    console.log('⏰ Payment timeout reached');
                    this.stopAllIntervals();
                    this.updateUI('error', 'Payment timeout. Please try the payment again.');
                    this.enableCancelButton('Close');
                    setTimeout(() => {
                        if (document.getElementById('khqrModal').classList.contains('show')) {
                            khqrModal.hide();
                        }
                    }, 5000);
                }

                handleSecurityError(message) {
                    this.stopAllIntervals();
                    this.updateUI('error', message);
                    this.enableCancelButton('Close');
                }

                stopAllIntervals() {
                    if (this.pollingInterval) {
                        clearInterval(this.pollingInterval);
                        this.pollingInterval = null;
                    }
                    if (this.qrValidityInterval) {
                        clearInterval(this.qrValidityInterval);
                        this.qrValidityInterval = null;
                    }
                    if (this.countdownInterval) {
                        clearInterval(this.countdownInterval);
                        this.countdownInterval = null;
                    }
                    if (this.autoCloseTimeout) {
                        clearTimeout(this.autoCloseTimeout);
                        this.autoCloseTimeout = null;
                    }
                    this.isActive = false;
                }

                updateUI(status, message) {
                    if (!statusMessageDiv) return;
                    const icons = {
                        warning: 'spinner-border spinner-border-sm text-warning',
                        success: 'fas fa-check-circle text-success',
                        error: 'fas fa-exclamation-triangle text-danger',
                        info: 'fas fa-shield-alt text-primary'
                    };
                    const iconClass = icons[status] || icons.info;
                    const spinner = status === 'warning' ?
                        `<div class="${iconClass} me-2" role="status"></div>` :
                        `<i class="${iconClass} me-2"></i>`;
                    statusMessageDiv.innerHTML = `${spinner}<span>${message}</span>`;
                }

                updateProgress(percentage) {
                    if (paymentProgress) {
                        paymentProgress.style.width = percentage + '%';
                        paymentProgress.setAttribute('aria-valuenow', percentage);
                        if (percentage >= 90) {
                            paymentProgress.classList.remove('bg-success', 'bg-warning');
                            paymentProgress.classList.add('bg-danger');
                        } else if (percentage >= 60) {
                            paymentProgress.classList.remove('bg-success');
                            paymentProgress.classList.add('bg-warning');
                        }
                    }
                }

                enableCancelButton(text = 'Cancel Order') {
                    if (cancelPaymentBtn) {
                        cancelPaymentBtn.innerHTML = `<i class="fas fa-times me-2"></i>${text}`;
                    }
                }

                reset() {
                    this.stopAllIntervals();
                    this.attempts = 0;
                    this.submitToken = null;
                    this.qrValid = true;
                    this.timeRemaining = SECURITY.QR_VALIDITY_SECONDS;
                    this.updateProgress(0);
                    this.updateUI('info', 'Ready for secure payment');
                    this.enableCancelButton('Cancel Order');
                    this.updateCountdownDisplay();
                    const qrContainer = document.getElementById('khqrQrCode');
                    if (qrContainer) {
                        qrContainer.style.opacity = '1';
                        qrContainer.style.filter = 'none';
                        qrContainer.classList.remove('expiring-soon', 'critical-warning');
                        const overlay = qrContainer.querySelector('.qr-expired-overlay');
                        if (overlay) {
                            overlay.remove();
                        }
                    }
                    if (timeRemainingElement) {
                        timeRemainingElement.className = 'text-muted';
                        timeRemainingElement.style.animation = 'none';
                    }
                }

                startQRValidityMonitoring(orderReference) {
                    this.qrValidityInterval = setInterval(async () => {
                        if (!this.qrValid) return;
                        const isValid = await this.checkQRValidity(orderReference);
                        if (!isValid) {
                            this.handleQRExpired();
                        }
                    }, 30000);
                }
            }
            const paymentController = new SecurePaymentController();
            function validateBillingFields() {
                let isValid = true;
                const requiredFields = [
                    'first_name', 'last_name', 'mobile', 'email',
                    'country', 'city', 'address'
                ];
                requiredFields.forEach(fieldId => {
                    const field = document.getElementById(fieldId);
                    const errorDiv = document.getElementById(`${fieldId}_error`);
                    field?.classList.remove('is-invalid');
                    if (errorDiv) errorDiv.textContent = '';
                    if (!field || field.value.trim() === '') {
                        field?.classList.add('is-invalid');
                        if (errorDiv) errorDiv.textContent = 'This field is required.';
                        isValid = false;
                    }
                });
                const emailField = document.getElementById('email');
                if (emailField && emailField.value.trim() !== '') {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(emailField.value)) {
                        emailField.classList.add('is-invalid');
                        document.getElementById('email_error').textContent = 'Please enter a valid email address.';
                        isValid = false;
                    }
                }
                const mobileField = document.getElementById('mobile');
                if (mobileField && mobileField.value.trim() !== '') {
                    const mobileRegex = /^[0-9+\-\s()]{8,20}$/;
                    if (!mobileRegex.test(mobileField.value)) {
                        mobileField.classList.add('is-invalid');
                        document.getElementById('mobile_error').textContent = 'Please enter a valid mobile number.';
                        isValid = false;
                    }
                }
                const paymentMethodError = document.getElementById('payment_method_error');
                paymentMethodSelect.classList.remove('is-invalid');
                if (paymentMethodError) paymentMethodError.textContent = '';
                if (!paymentMethodSelect.value) {
                    paymentMethodSelect.classList.add('is-invalid');
                    if (paymentMethodError) paymentMethodError.textContent = 'Please select a payment method.';
                    isValid = false;
                }
                return isValid;
            }

            function generateQRCode() {
                const container = document.getElementById('khqrQrCode');
                if (!container) {
                    console.error('QR Code container not found');
                    return false;
                }
                container.innerHTML = '';
                if (!khqrQrString) {
                    container.innerHTML = '<div class="alert alert-danger">Invalid QR code data</div>';
                    return false;
                }
                try {
                    const qr = qrcode(0, 'H');
                    qr.addData(khqrQrString);
                    qr.make();
                    const canvas = document.createElement('canvas');
                    const scale = 5;
                    const size = qr.getModuleCount() * scale;
                    canvas.width = size;
                    canvas.height = size;
                    canvas.style.width = '250px';
                    canvas.style.height = '250px';
                    canvas.className = 'qr-code';
                    const ctx = canvas.getContext('2d');
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, size, size);
                    ctx.fillStyle = '#000000';
                    for (let row = 0; row < qr.getModuleCount(); row++) {
                        for (let col = 0; col < qr.getModuleCount(); col++) {
                            if (qr.isDark(row, col)) {
                                ctx.fillRect(col * scale, row * scale, scale, scale);
                            }
                        }
                    }
                    container.appendChild(canvas);
                    return true;
                } catch (error) {
                    console.error('QR generation error:', error);
                    container.innerHTML = '<div class="alert alert-danger">Failed to generate QR code</div>';
                    return false;
                }
            }

            placeOrderBtn.addEventListener('click', async function() {
                if (!validateBillingFields()) {
                    return;
                }
                const selectedMethod = paymentMethodSelect.value;
                if (selectedMethod === 'khqr') {
                    if (!khqrQrString) {
                        alert('Payment system temporarily unavailable. Please try another method.');
                        return;
                    }
                    if (!orderReference) {
                        alert('Order reference missing. Please refresh the page.');
                        return;
                    }
                    placeOrderBtn.disabled = true;
                    placeOrderBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Initializing Secure Payment...';
                    try {
                        if (!generateQRCode()) {
                            throw new Error('QR code generation failed');
                        }
                        khqrModal.show();
                        const initialized = await paymentController.initializePayment(orderReference);
                        if (!initialized) {
                            placeOrderBtn.disabled = false;
                            placeOrderBtn.textContent = 'Place Order';
                            khqrModal.hide();
                        }
                    } catch (error) {
                        console.error('Payment initialization failed:', error);
                        alert('Failed to initialize payment. Please try again.');
                        resetPlaceOrderButton();
                    }
                } else if (selectedMethod === 'cod') {
                    checkoutForm.submit();
                }
            });

            cancelPaymentBtn.addEventListener('click', function() {
                paymentController.stopAllIntervals();
                khqrModal.hide();
                resetPlaceOrderButton();
            });

            document.getElementById('khqrModal').addEventListener('hidden.bs.modal', function() {
                paymentController.reset();
                resetPlaceOrderButton();
            });
            function resetPlaceOrderButton() {
                placeOrderBtn.disabled = false;
                placeOrderBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Place Order';
            }
            if (!document.getElementById('country').value) {
                document.getElementById('country').value = 'Cambodia';
            }
            window.addEventListener('beforeunload', function(e) {
                if (paymentController.isActive) {
                    e.preventDefault();
                    e.returnValue = 'You have an ongoing payment. Are you sure you want to leave?';
                    return e.returnValue;
                }
            });
            console.log('Secure Payment System Initialized');
        });
    </script>
@endsection
