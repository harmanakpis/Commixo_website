@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Edit Service</h3>
    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
        ← Back
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('admin.services.update', $service) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Service Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $service->name) }}"
                       required>
                    
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Service Price</label>
                <input type="number"
                       name="price"
                       class="form-control"
                       value="{{ old('price', $service->price) }}"
                       >
                    
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Service Category</label>
                <select name="category_id" class="form-control mb-2">
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $service->category_id == $cat->id ? 'selected' : '' }} >{{ $cat->name }}</option>
                    @endforeach
                </select>    
            </div>         
            <button type="submit" class="btn btn-dark">
                Update Service
            </button>

        </form>

    </div>
</div>

@endsection