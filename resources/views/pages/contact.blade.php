
@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="py-5 text-white" style="background: var(--gradient-main);">
    <div class="container py-4">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Get in Touch With Us</h1>
                <p class="lead mb-0">Have questions? Need help? Or want to partner with Commixo?</p>
                <p class="lead">We're here to assist you 24/7.</p>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="row g-5">

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-5">
                    <h3 class="mb-4 fw-bold">Send us a Message</h3>
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                    <form method="POST" action="{{ route('contact.send') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-lg"
                                placeholder="Enter your name" required>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-lg"
                                placeholder="your@email.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="tel" name="phone" class="form-control form-control-lg"
                            placeholder="+91 98765 43210" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Subject</label>
                        <select name="subject" class="form-select form-select-lg" required>
                            <option value="">Select Subject</option>
                            <option>General Inquiry</option>
                            <option>Customer Support</option>
                            <option>Become a Service Provider</option>
                            <option>Partnership / Business</option>
                            <option>Careers</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Message</label>
                        <textarea name="message" class="form-control form-control-lg"
                                rows="6" placeholder="How can we help you today?" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        Send Message
                    </button>
                </form>
                </div>
            </div>
        </div>

        <!-- Contact Info + Map -->
        <div class="col-lg-5">
            <div class="sticky-top" style="top: 100px;">

                <!-- Contact Details -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Contact Information</h4>
                        <div class="d-flex mb-4">
                            <i class="bi bi-envelope-fill fs-3 me-4" style="color: var(--primary);"></i>
                            <div>
                                <strong>Email</strong><br>
                                <a href="mailto:support@commixo.com" class="text-decoration-none text-dark">support@commixo.com</a>
                            </div>
                        </div>

                        <div class="d-flex">
                            <i class="bi bi-geo-alt-fill fs-3 me-4" style="color: var(--primary);"></i>
                            <div>
                                <strong>Office Address</strong><br>
                                <span class="text-muted">
                                    Commixo Technologies Pvt Ltd<br>
                                    Sector 17, Chandigarh - 160017<br>
                                    India
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Office Hours -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Office Hours</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span>Monday - Friday</span>
                                <span class="text-success">9:00 AM - 7:00 PM</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span>Saturday</span>
                                <span class="text-success">10:00 AM - 5:00 PM</span>
                            </li>
                            <li class="d-flex justify-content-between py-2">
                                <span>Sunday</span>
                                <span class="text-muted">Closed</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Quick Links -->
                <!-- <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Other Ways to Reach Us</h5>
                        <div class="d-grid gap-2">
                            <a href="#" class="btn btn-outline-primary">
                                <i class="bi bi-chat-dots me-2"></i> Live Chat (24/7)
                            </a>
                            <a href="#" class="btn btn-outline-success">
                                <i class="bi bi-whatsapp me-2"></i> WhatsApp Support
                            </a>
                        </div>
                    </div>
                </div> -->

            </div>
        </div>
    </div>
</div>

<!-- Google Map Placeholder -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="ratio ratio-21x9 rounded-3 overflow-hidden shadow-sm">
            <!-- Replace with real Google Map embed later -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3430.123456789!2d76.78!3d30.73!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzDCsDQzJzQ4LjAiTiA3NsKwNDYnNTIuMCJF!5e0!3m2!1sen!2sin!4v1234567890" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>

@endsection