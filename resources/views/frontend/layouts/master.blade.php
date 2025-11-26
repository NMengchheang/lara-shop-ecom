@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>@yield('title', 'Fruitables - Vegetable Website Template')</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
        <link href="{{ asset('fruitables/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
        <link href="{{ asset('fruitables/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
        <link href="{{ asset('fruitables/css/bootstrap-v01.min.css') }}" rel="stylesheet">
        <link href="{{ asset('fruitables/css/style.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </head>
    <body>
        @yield('content')
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('fruitables/lib/easing/easing.min.js') }}"></script>
        <script src="{{ asset('fruitables/lib/waypoints/waypoints.min.js') }}"></script>
        <script src="{{ asset('fruitables/lib/lightbox/js/lightbox.min.js') }}"></script>
        <script src="{{ asset('fruitables/lib/owlcarousel/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('fruitables/js/main.js') }}"></script>
        <script src="//unpkg.com/alpinejs" defer></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (!window.alertContainerInitialized) {
                    const existingContainer = document.getElementById('alert-container');
                    if (existingContainer) existingContainer.remove();
                    const alertContainer = document.createElement('div');
                    alertContainer.id = 'alert-container';
                    alertContainer.style.position = 'fixed';
                    alertContainer.style.top = '20px';
                    alertContainer.style.right = '20px';
                    alertContainer.style.zIndex = '9999';
                    document.body.appendChild(alertContainer);
                    window.alertContainerInitialized = true;
                }
                window.showAlert = function(message, type = 'success') {
                    const alerts = document.querySelectorAll('.alert');
                    alerts.forEach(alert => {
                        alert.classList.remove('show');
                        setTimeout(() => alert.remove(), 300);
                    });
                    const alertId = 'alert-' + Date.now();
                    const alert = document.createElement('div');
                    alert.id = alertId;
                    alert.className = `alert alert-${type}`;
                    alert.innerHTML = `
                        <span class="alert-message">${message}</span>
                        <button class="alert-close">&times;</button>
                    `;
                    document.getElementById('alert-container').appendChild(alert);
                    setTimeout(() => alert.classList.add('show'), 10);
                    alert.querySelector('.alert-close').addEventListener('click', () => {
                        alert.classList.remove('show');
                        setTimeout(() => alert.remove(), 300);
                    });
                    setTimeout(() => {
                        const alertElement = document.getElementById(alertId);
                        if (alertElement) {
                            alertElement.classList.remove('show');
                            setTimeout(() => alertElement.remove(), 300);
                        }
                    }, 5000);
                };
                @if(session('cart_success'))
                    showAlert("{{ session('cart_success') }}", 'success');
                    {{ session()->forget('cart_success') }}
                @endif
                @if(session('cart_error'))
                    showAlert("{{ session('cart_error') }}", 'error');
                    {{ session()->forget('cart_error') }}
                @endif
                const form = document.getElementById('checkoutForm');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        clearErrors();

                        let isValid = validateForm();

                        if (isValid) {
                            form.submit();
                        } else {
                            showAlert('Please correct the errors in the form', 'error');
                        }
                    });
                }
                function validateForm() {
                    let isValid = true;
                    const requiredFields = [
                        'first_name', 'last_name', 'address',
                        'city', 'country', 'mobile', 'email'
                    ];
                    requiredFields.forEach(fieldId => {
                        const field = document.getElementById(fieldId);
                        if (!field.value.trim()) {
                            showError(fieldId, 'This field is required');
                            isValid = false;
                        }
                    });
                    const email = document.getElementById('email');
                    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                        showError('email', 'Please enter a valid email address');
                        isValid = false;
                    }
                    const mobile = document.getElementById('mobile');
                    if (mobile && !/^[0-9+\-\s]+$/.test(mobile.value)) {
                        showError('mobile', 'Please enter a valid mobile number');
                        isValid = false;
                    }
                    return isValid;
                }
                function showError(fieldId, message) {
                    const field = document.getElementById(fieldId);
                    if (!field) return;
                    let errorElement = document.getElementById(`${fieldId}_error`);
                    if (!errorElement) {
                        errorElement = document.createElement('div');
                        errorElement.id = `${fieldId}_error`;
                        errorElement.className = 'invalid-feedback';
                        field.parentNode.appendChild(errorElement);
                    }
                    field.classList.add('is-invalid');
                    errorElement.textContent = message;
                    errorElement.style.display = 'block';
                }

                function clearErrors() {
                    document.querySelectorAll('.is-invalid').forEach(el => {
                        el.classList.remove('is-invalid');
                    });
                    document.querySelectorAll('.invalid-feedback').forEach(el => {
                        el.textContent = '';
                        el.style.display = 'none';
                    });
                }
            });
        </script>
    </body>
</html>
