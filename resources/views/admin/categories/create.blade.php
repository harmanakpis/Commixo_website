@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Add Category</h3>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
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

        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       required>
            </div>

            

            <div class="mb-3">
                <label class="form-label fw-semibold">Icon (optional)</label>
                <input type="text"
                       name="icon"
                       class="form-control"
                       placeholder="e.g. fa-solid fa-home">
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input"
                       type="checkbox"
                       name="status"
                       value="1"
                       checked>
                <label class="form-check-label">
                    Active
                </label>
            </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Custom Class (optional)</label>
                    <input type="text"
                           name="class"
                           class="form-control"
                           placeholder="e.g. text-danger">
                    <small class="text-muted">
                        Add custom CSS class for category icon
                    </small>
                </div>

            <button type="submit" class="btn btn-dark">
                Save Category
            </button>

        </form>

    </div>
</div>

@endsection