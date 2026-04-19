@extends('layouts.app')

@section('content')

<section class="py-5 bg-light">
    <div class="container">

        <h2 class="fw-bold mb-4">Latest Blogs</h2>

        <div class="row g-4">
            @if(isset($blogs) && $blogs->count())
            @foreach($blogs as $blog)

            <div class="col-md-4">
                <div class="card blog-card h-100 shadow-sm border-0">

                    <img src="{{ asset($blog->image) }}" class="card-img-top">

                    <div class="card-body">
                        <h5>{{ $blog->title }}</h5>
                        <p class="text-muted small">
                            {{ Str::limit($blog->excerpt, 80) }}
                        </p>

                        <a href="{{ route('blog.show', $blog->slug) }}" class="btn btn-primary btn-sm">
                            Read More
                        </a>
                    </div>

                </div>
            </div>

            @endforeach

        </div>
        @else
            <p>No blogs found</p>
        @endif

        <div class="mt-4">
            {{ $blogs->links() }}
        </div>

    </div>
</section>

@endsection