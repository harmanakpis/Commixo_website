
@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="py-5" style="background: var(--gradient-main); color: white;">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Commixo Blog</h1>
                <p class="lead mb-0">Tips, guides, and insights for better home services and smart living</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
        @if(isset($blogs) && $blogs->count())
    <div class="row g-4">
       
          @foreach($blogs as $blog)
        <!-- Blog Card -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm card-hover overflow-hidden">
                <img src="{{ asset($blog->image) }}" 
                     class="card-img-top" alt="Blog Image" style="height: 220px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <!-- <span class="badge bg-primary">Home Cleaning</span> -->
                        <small class="text-muted">March 28, 2026</small>
                    </div>
                    <h5 class="card-title">{{ $blog->title }}</h5>
                    <p class="card-text text-muted flex-grow-1">
                       {{ Str::limit($blog->excerpt, 80) }}
                    </p>
                    <!-- <a href="#" class="btn btn-outline-primary mt-auto">Read More →</a> -->
                     <a href="{{ route('blog.show', $blog->slug) }}" class="btn btn-outline-primary mt-auto">
                            Read More
                        </a>
                </div>
            </div>
        </div>
        @endforeach
        
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
         {{ $blogs->links() }}
    </div>
      @else
            <p>No blogs found</p>
        @endif
</div>
@endsection