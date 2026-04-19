
@extends('layouts.app')

@section('content')

 <section style="background: linear-gradient(135deg, #4e73df, #1cc88a); padding: 80px 0; color: #FFFFFF;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">About Commixo</h1>
                    <p class="fs-5 mb-4">Connecting skilled professionals with customers who need them. We're building trust in the service industry, one booking at a time.</p>
                    <a href="{{ route('provider.register') }}" class="btn" style="background-color: #FFFFFF; color: #4e73df; font-weight: 600; padding: 12px 32px;">Get Started Today</a>
                </div>
                <div class="col-lg-4 text-center">
                    <i class="fas fa-handshake" style="font-size: 120px; color: rgba(255,255,255,0.3);"></i>
                </div>
            </div>
        </div>
    </section>
 
    <!-- Our Mission Section -->
    <section style="padding: 80px 0; background-color: #F8F9FC;">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="fw-bold mb-3" style="color: #1A1A2E;">Our Mission</h2>
                    <p class="fs-5" style="color: #6B7280;">We believe everyone deserves access to reliable, vetted service professionals. Commixo eliminates the hassle of finding trustworthy experts by creating a transparent marketplace where quality service providers and customers connect seamlessly.</p>
                </div>
            </div>
 
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div style="background-color: #FFFFFF; padding: 40px 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <i class="fas fa-star" style="font-size: 48px; color: #4e73df; margin-bottom: 16px; display: block;"></i>
                        <h5 class="fw-bold mb-3" style="color: #1A1A2E;">Quality Assurance</h5>
                        <p style="color: #6B7280;">Every professional is background-checked and verified to ensure the highest standards of service.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div style="background-color: #FFFFFF; padding: 40px 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <i class="fas fa-shield-alt" style="font-size: 48px; color: #1cc88a; margin-bottom: 16px; display: block;"></i>
                        <h5 class="fw-bold mb-3" style="color: #1A1A2E;">Trust & Safety</h5>
                        <p style="color: #6B7280;">Transparent reviews from verified customers help you make confident decisions about who to hire.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div style="background-color: #FFFFFF; padding: 40px 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                        <i class="fas fa-bolt" style="font-size: 48px; color: #3c5fd1; margin-bottom: 16px; display: block;"></i>
                        <h5 class="fw-bold mb-3" style="color: #1A1A2E;">Instant Connections</h5>
                        <p style="color: #6B7280;">Book services in minutes, not days. Fast, seamless booking with same-day or next-day availability.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
 
    <!-- Our Story Section -->
    <section style="padding: 80px 0; background-color: #FFFFFF;">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4" style="color: #1A1A2E;">Our Story</h2>
                    <p class="mb-3" style="color: #6B7280; line-height: 1.8;">Commixo was founded with a simple vision: make it easy for people to find reliable service professionals in their neighborhood. We started by listening to thousands of customers frustrated with unreliable service providers and professionals struggling to grow their business.</p>
                    <p class="mb-3" style="color: #6B7280; line-height: 1.8;">Today, we've built a platform that brings together plumbers, electricians, gardeners, cleaners, and over 200 other service types across India. Our community of verified professionals has completed thousands of successful bookings, and we're just getting started.</p>
                    <p style="color: #6B7280; line-height: 1.8;">We're committed to building the most trusted service marketplace in the country, where quality professionals are recognized, fairly compensated, and customers always get the best service.</p>
                </div>
                <div class="col-lg-6">
                    <div style="background: linear-gradient(135deg, #6f8ef0, #36d399); border-radius: 16px; height: 400px; display: flex; align-items: center; justify-content: center; color: #FFFFFF;">
                        <i class="fas fa-history" style="font-size: 120px; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
 
    <!-- Stats Section -->
    <!-- <section style="background: linear-gradient(135deg, #4e73df, #1cc88a); padding: 60px 0; color: #FFFFFF;">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3">
                    <h3 class="display-5 fw-bold mb-2">50K+</h3>
                    <p class="fs-5">Service Professionals</p>
                </div>
                <div class="col-md-3">
                    <h3 class="display-5 fw-bold mb-2">500K+</h3>
                    <p class="fs-5">Happy Customers</p>
                </div>
                <div class="col-md-3">
                    <h3 class="display-5 fw-bold mb-2">1M+</h3>
                    <p class="fs-5">Bookings Completed</p>
                </div>
                <div class="col-md-3">
                    <h3 class="display-5 fw-bold mb-2">4.8★</h3>
                    <p class="fs-5">Average Rating</p>
                </div>
            </div>
        </div>
    </section> -->
 
    <!-- Core Values Section -->
    <!-- <section style="padding: 80px 0; background-color: #F8F9FC;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3" style="color: #1A1A2E;">Our Core Values</h2>
                <p class="fs-5" style="color: #6B7280; max-width: 600px; margin: 0 auto;">We guide every decision by these principles</p>
            </div>
 
            <div class="row g-4">
                <div class="col-md-6">
                    <div style="padding: 30px; border-left: 4px solid #4e73df; background-color: #FFFFFF; border-radius: 8px;">
                        <h5 class="fw-bold mb-2" style="color: #1A1A2E;">Transparency</h5>
                        <p style="color: #6B7280;">No hidden fees, no surprises. Clear pricing and honest communication at every step.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div style="padding: 30px; border-left: 4px solid #1cc88a; background-color: #FFFFFF; border-radius: 8px;">
                        <h5 class="fw-bold mb-2" style="color: #1A1A2E;">Reliability</h5>
                        <p style="color: #6B7280;">Verified professionals and 24/7 support ensure you can count on us, always.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div style="padding: 30px; border-left: 4px solid #3c5fd1; background-color: #FFFFFF; border-radius: 8px;">
                        <h5 class="fw-bold mb-2" style="color: #1A1A2E;">Community First</h5>
                        <p style="color: #6B7280;">We succeed when our professionals and customers succeed. Their growth is our growth.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div style="padding: 30px; border-left: 4px solid #17a673; background-color: #FFFFFF; border-radius: 8px;">
                        <h5 class="fw-bold mb-2" style="color: #1A1A2E;">Innovation</h5>
                        <p style="color: #6B7280;">Constantly improving our platform to make service booking easier and safer for everyone.</p>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
 
    <!-- Team Section -->
    <!-- <section style="padding: 80px 0; background-color: #FFFFFF;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3" style="color: #1A1A2E;">Leadership Team</h2>
                <p class="fs-5" style="color: #6B7280;">Meet the people behind Commixo</p>
            </div>
 
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div style="background: linear-gradient(135deg, #6f8ef0, #36d399); height: 200px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-circle" style="font-size: 80px; color: rgba(255,255,255,0.5);"></i>
                    </div>
                    <h5 class="fw-bold" style="color: #1A1A2E;">Rajesh Kumar</h5>
                    <p style="color: #4e73df; font-weight: 600; margin-bottom: 10px;">Founder & CEO</p>
                    <p style="color: #6B7280;">10+ years in marketplace tech and service industry innovation.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div style="background: linear-gradient(135deg, #6f8ef0, #36d399); height: 200px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-circle" style="font-size: 80px; color: rgba(255,255,255,0.5);"></i>
                    </div>
                    <h5 class="fw-bold" style="color: #1A1A2E;">Priya Sharma</h5>
                    <p style="color: #1cc88a; font-weight: 600; margin-bottom: 10px;">COO</p>
                    <p style="color: #6B7280;">Expert in operations and scaling service platforms across India.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div style="background: linear-gradient(135deg, #6f8ef0, #36d399); height: 200px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-circle" style="font-size: 80px; color: rgba(255,255,255,0.5);"></i>
                    </div>
                    <h5 class="fw-bold" style="color: #1A1A2E;">Amit Patel</h5>
                    <p style="color: #3c5fd1; font-weight: 600; margin-bottom: 10px;">CTO</p>
                    <p style="color: #6B7280;">Tech visionary with expertise in mobile and marketplace platforms.</p>
                </div>
            </div>
        </div>
    </section> -->
 
    <!-- CTA Section -->
    <section style="background: linear-gradient(135deg, #4e73df, #1cc88a); padding: 80px 0; color: #FFFFFF; text-align: center;">
        <div class="container">
            <h2 class="display-5 fw-bold mb-4">Ready to Join Commixo?</h2>
            <p class="fs-5 mb-4">Whether you're looking for a service or want to grow your business, we're here to help.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a class="btn" style="background-color: #FFFFFF; color: #4e73df; font-weight: 600; padding: 12px 32px;" href="{{ url('/') }}">Find Services</a>
                <a class="btn" style="background-color: transparent; color: #FFFFFF; border: 2px solid #FFFFFF; font-weight: 600; padding: 12px 32px;" href="{{ route('provider.register') }}">Join as Professional</a>
            </div>
        </div>
    </section>
@endsection