

@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Add Service</h3>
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

     <form action="{{ route('admin.services.store') }}" method="POST">
@csrf

<input type="text" name="name" placeholder="Service Name" class="form-control mb-2">

<select name="category_id" class="form-control mb-2">
@foreach($categories as $cat)
<option value="{{ $cat->id }}">{{ $cat->name }}</option>
@endforeach
</select>

<input type="number" name="price" placeholder="Price ($)" class="form-control mb-2">

<button class="btn btn-dark">Save</button>
</form>


    </div>
</div>

@endsection