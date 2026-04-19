@extends('layouts.app')

@section('content')
<div class="py-5" style="background: var(--gradient-main); color: white;">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Commixo Blog</h1>
                <p class="lead mb-0">{{ $blog->title }}</p>
            </div>
        </div>
    </div>
</div>
<div class="container py-5">

    <h1 class="fw-bold mb-3">{{ $blog->title }}</h1>

    <img src="{{ asset($blog->image) }}" class="img-fluid mb-4">

    <div>
        {!! $blog->content !!}
    </div>

</div>

@endsection