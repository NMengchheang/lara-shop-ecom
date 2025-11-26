@extends('frontend.layouts.master')

@section('title', 'Contact Us')

@section('content')

    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>

    @include('frontend.layouts.navbar')

    <div class="container-fluid bg-gradient-primary py-6" style="margin-top: 145px">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold text-white mb-3">Let's Start a Conversation</h1>
                    <p class="lead text-white-50 mb-4">We're here to help and answer any questions you might have. We look forward to hearing from you.</p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <span class="badge bg-white text-primary px-3 py-2">
                            <i class="fas fa-clock me-2"></i>24/7 Support
                        </span>
                        <span class="badge bg-white text-primary px-3 py-2">
                            <i class="fas fa-reply me-2"></i>Quick Response
                        </span>
                        <span class="badge bg-white text-primary px-3 py-2">
                            <i class="fas fa-shield-alt me-2"></i>Secure Communication
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-6">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-header bg-transparent border-0 py-4">
                        <h3 class="text-primary mb-0">
                            <i class="fas fa-headset me-2"></i>
                            Get In Touch
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start mb-4 p-3 rounded-3 bg-light-hover">
                            <div class="bg-primary text-white rounded-2 p-3 me-3">
                                <i class="fas fa-map-marker-alt fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="text-dark mb-2">Our Location</h5>
                                <p class="text-muted mb-1">123 E-Commerce Boulevard</p>
                                <p class="text-muted mb-0">Phnom Penh, Cambodia 12000</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4 p-3 rounded-3 bg-light-hover">
                            <div class="bg-success text-white rounded-2 p-3 me-3">
                                <i class="fas fa-envelope fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="text-dark mb-2">Email Us</h5>
                                <p class="text-muted mb-1">support@yourcompany.com</p>
                                <p class="text-muted mb-0">sales@yourcompany.com</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-4 p-3 rounded-3 bg-light-hover">
                            <div class="bg-info text-white rounded-2 p-3 me-3">
                                <i class="fas fa-phone fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="text-dark mb-2">Call Us</h5>
                                <p class="text-muted mb-1">+855 (81) 282-259</p>
                                <p class="text-muted mb-0">+855 (23) 123-456</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start p-3 rounded-3 bg-light-hover">
                            <div class="bg-warning text-white rounded-2 p-3 me-3">
                                <i class="fas fa-clock fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="text-dark mb-2">Business Hours</h5>
                                <p class="text-muted mb-1">Monday - Friday: 8:00 AM - 6:00 PM</p>
                                <p class="text-muted mb-0">Saturday: 9:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-transparent border-0 py-4">
                        <h3 class="text-primary mb-0">
                            <i class="fas fa-paper-plane me-2"></i>
                            Send Us a Message
                        </h3>
                        <p class="text-muted mb-0">Fill out the form below and we'll get back to you within 24 hours.</p>
                    </div>
                    <div class="card-body p-4">
                        <form class="row g-4">
                            <div class="col-md-6">
                                <label for="firstName" class="form-label text-dark fw-semibold">First Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-user text-primary"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-0" id="firstName" placeholder="Enter your first name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label text-dark fw-semibold">Last Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-user text-primary"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-0" id="lastName" placeholder="Enter your last name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label text-dark fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-envelope text-primary"></i>
                                    </span>
                                    <input type="email" class="form-control border-start-0 ps-0" id="email" placeholder="your.email@example.com" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label text-dark fw-semibold">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-phone text-primary"></i>
                                    </span>
                                    <input type="tel" class="form-control border-start-0 ps-0" id="phone" placeholder="+855 (XX) XXX-XXX">
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="subject" class="form-label text-dark fw-semibold">Subject <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-tag text-primary"></i>
                                    </span>
                                    <select class="form-select border-start-0 ps-0" id="subject" required>
                                        <option value="" selected disabled>Select a subject</option>
                                        <option value="general">General Inquiry</option>
                                        <option value="support">Technical Support</option>
                                        <option value="sales">Sales Question</option>
                                        <option value="billing">Billing Issue</option>
                                        <option value="partnership">Partnership</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label text-dark fw-semibold">Your Message <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 align-items-start pt-3">
                                        <i class="fas fa-comment text-primary"></i>
                                    </span>
                                    <textarea class="form-control border-start-0 ps-0" id="message" rows="6" placeholder="Please describe your inquiry in detail..." required></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="attachment" class="form-label text-dark fw-semibold">Attachment (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-paperclip text-primary"></i>
                                    </span>
                                    <input type="file" class="form-control border-start-0 ps-0" id="attachment">
                                </div>
                                <div class="form-text">Maximum file size: 5MB. Supported formats: PDF, JPG, PNG, DOC</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg w-100 py-3">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container py-6">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold text-dark mb-3">Frequently Asked Questions</h2>
                    <p class="text-muted lead">Quick answers to common questions</p>
                </div>
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-white text-dark fw-semibold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                <i class="fas fa-question-circle text-primary me-3"></i>
                                What is your average response time?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                We typically respond to all inquiries within 2-4 hours during business hours. For urgent matters, please call our support line for immediate assistance.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-white text-dark fw-semibold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                <i class="fas fa-question-circle text-primary me-3"></i>
                                Do you offer 24/7 customer support?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Yes, we provide 24/7 support for critical issues. Our standard support hours are 8:00 AM to 6:00 PM, but emergency support is available around the clock for priority customers.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 shadow-sm mb-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-white text-dark fw-semibold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                <i class="fas fa-question-circle text-primary me-3"></i>
                                How can I track my support ticket?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Once you submit a support request, you'll receive a confirmation email with your ticket number. You can use this number to track the status of your request through our customer portal or by contacting our support team directly.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('frontend.layouts.footer')

    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .bg-light-hover {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .bg-light-hover:hover {
            background-color: #f8f9fa !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .card {
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
        .accordion-button:not(.collapsed) {
            background-color: #f8f9fa;
            color: #667eea;
        }
        .accordion-button:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .py-6 {
            padding-top: 5rem !important;
            padding-bottom: 5rem !important;
        }
    </style>
@endsection
