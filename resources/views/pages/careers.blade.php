@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="py-5 text-white" style="background: var(--gradient-main);">
    <div class="container py-5">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Join the Commixo Family</h1>
                <p class="lead fs-4 mb-4">
                    Be part of India's fastest-growing local services platform. 
                    Help people find reliable professionals while building your career.
                </p>
                <a href="#open-positions" class="btn btn-light btn-lg px-5 py-3 fw-semibold">
                    Explore Open Positions
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Why Join Us -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Work With Commixo?</h2>
            <p class="lead text-muted">We don't just offer jobs — we offer growth, impact, and fun.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm card-hover text-center p-4">
                    <div class="mb-4">
                        <i class="bi bi-currency-dollar fs-1" style="color: var(--secondary);"></i>
                    </div>
                    <h5>Competitive Salary & Benefits</h5>
                    <p class="text-muted">Best-in-class compensation, health insurance, and performance bonuses.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm card-hover text-center p-4">
                    <div class="mb-4">
                        <i class="bi bi-graph-up-arrow fs-1" style="color: var(--primary);"></i>
                    </div>
                    <h5>Fast Growth Opportunities</h5>
                    <p class="text-muted">Rapidly growing startup — your ideas can shape the future of the company.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm card-hover text-center p-4">
                    <div class="mb-4">
                        <i class="bi bi-heart-pulse fs-1" style="color: var(--secondary);"></i>
                    </div>
                    <h5>Work-Life Balance</h5>
                    <p class="text-muted">Flexible work hours, work-from-home options, and generous paid leaves.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Open Positions -->
<section id="open-positions" class="py-5" style="background-color: var(--light-gray);">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Open Positions</h2>

        <div class="row g-4">

            <!-- Position 1 -->
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm card-hover overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-primary px-3 py-2">Full Time</span>
                                <span class="badge bg-success ms-2">Delhi NCR</span>
                            </div>
                            <span class="text-muted small">Posted 2 days ago</span>
                        </div>
                        <h4 class="fw-bold">Senior Frontend Developer (React)</h4>
                        <p class="text-muted">We're looking for a passionate developer to build beautiful user experiences for millions of users.</p>
                        
                        <ul class="list-unstyled text-muted small">
                            <li class="mb-1">• 3+ years experience in React & Bootstrap</li>
                            <li class="mb-1">• Strong UI/UX sense</li>
                            <li class="mb-1">• Knowledge of Laravel is a plus</li>
                        </ul>

                        <a href="#" class="btn btn-primary mt-3 px-4">Apply Now →</a>
                    </div>
                </div>
            </div>

            <!-- Position 2 -->
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm card-hover overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-primary px-3 py-2">Full Time</span>
                                <span class="badge" style="background: var(--secondary);">Remote</span>
                            </div>
                            <span class="text-muted small">Posted 1 week ago</span>
                        </div>
                        <h4 class="fw-bold">Business Development Executive</h4>
                        <p class="text-muted">Join our growth team to onboard service professionals across India.</p>
                        
                        <ul class="list-unstyled text-muted small">
                            <li class="mb-1">• 2+ years in sales / BD</li>
                            <li class="mb-1">• Excellent communication skills</li>
                            <li class="mb-1">• Experience in service industry preferred</li>
                        </ul>

                        <a href="#" class="btn btn-primary mt-3 px-4">Apply Now →</a>
                    </div>
                </div>
            </div>

            <!-- Position 3 -->
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm card-hover overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-primary px-3 py-2">Full Time</span>
                                <span class="badge bg-warning text-dark">Chandigarh</span>
                            </div>
                            <span class="text-muted small">Posted 3 days ago</span>
                        </div>
                        <h4 class="fw-bold">Customer Support Specialist</h4>
                        <p class="text-muted">Help our customers and service providers get the best experience on Commixo.</p>
                        
                        <ul class="list-unstyled text-muted small">
                            <li class="mb-1">• Excellent Hindi & English</li>
                            <li class="mb-1">• Problem-solving mindset</li>
                            <li class="mb-1">• Night shifts available</li>
                        </ul>

                        <a href="#" class="btn btn-primary mt-3 px-4">Apply Now →</a>
                    </div>
                </div>
            </div>

            <!-- Position 4 -->
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm card-hover overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-primary px-3 py-2">Internship</span>
                                <span class="badge" style="background: var(--secondary-light);">Hybrid</span>
                            </div>
                            <span class="text-muted small">Posted today</span>
                        </div>
                        <h4 class="fw-bold">Marketing Intern</h4>
                        <p class="text-muted">Help us create engaging content and run campaigns for service professionals.</p>
                        
                        <ul class="list-unstyled text-muted small">
                            <li class="mb-1">• Freshers welcome</li>
                            <li class="mb-1">• Knowledge of social media</li>
                            <li class="mb-1">• 6 months commitment</li>
                        </ul>

                        <a href="#" class="btn btn-primary mt-3 px-4">Apply Now →</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Perks Section -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Our Perks & Benefits</h2>
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="p-4">
                    <i class="bi bi-laptop fs-1 mb-3" style="color: var(--primary);"></i>
                    <h6>Work From Home</h6>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-4">
                    <i class="bi bi-airplane fs-1 mb-3" style="color: var(--secondary);"></i>
                    <h6>Annual Team Trips</h6>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-4">
                    <i class="bi bi-book fs-1 mb-3" style="color: var(--primary);"></i>
                    <h6>Learning Budget</h6>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-4">
                    <i class="bi bi-cake2 fs-1 mb-3" style="color: var(--secondary);"></i>
                    <h6>Birthday Off</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 text-center text-white" style="background: var(--dark);">
    <div class="container">
        <h3 class="mb-4">Don't see your role?</h3>
        <p class="lead mb-4">We're always looking for talented people. Send us your resume!</p>
        <a href="#" class="btn btn-light btn-lg px-5">Send Your CV</a>
    </div>
</section>

@endsection