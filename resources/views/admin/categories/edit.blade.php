@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Edit Category</h3>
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

        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $category->name) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Parent Category</label>
                <select name="parent_id" class="form-select">
                    <option value="">Main Category</option>
                    @foreach($parents ?? [] as $parent)
                        <option value="{{ $parent->id }}"
                            {{ $category->parent_id == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    Leave empty to keep as main category
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Icon (optional)</label>
                <input type="text"
                       name="icon"
                       class="form-control"
                       value="{{ old('icon', $category->icon) }}">
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input"
                       type="checkbox"
                       name="status"
                       value="1"
                       {{ $category->status ? 'checked' : '' }}>
                <label class="form-check-label">
                    Active
                </label>
            </div>

            <button type="submit" class="btn btn-dark">
                Update Category
            </button>

        </form>

    </div>
</div>

@endsection