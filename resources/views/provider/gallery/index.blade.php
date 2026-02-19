@extends('layouts.provider')

@section('content')

<h3 class="mb-4">My Photo Gallery</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form method="POST"
      action="{{ route('provider.gallery.store') }}"
      enctype="multipart/form-data"
      class="mb-4">
    @csrf

    <input type="file"
           name="gallery[]"
           class="form-control mb-3"
           multiple required>

    <button class="btn btn-primary">
        Upload Images
    </button>
</form>

<div class="row">
    @foreach($provider->galleries as $gallery)
        <div class="col-md-3 mb-3 text-center">

            <img src="{{ asset('storage/'.$gallery->image) }}"
                 class="img-fluid rounded mb-2"
                 style="height:180px; object-fit:cover;">

            <form method="POST"
                  action="{{ route('provider.gallery.destroy', $gallery->id) }}">
                @csrf
                @method('DELETE')

                <button class="btn btn-sm btn-danger">
                    Delete
                </button>
            </form>

        </div>
    @endforeach
</div>

@endsection