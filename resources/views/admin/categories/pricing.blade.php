@extends('layouts.admin')

@section('content')

<div class="container py-4">

    <h3 class="mb-4">💰 Category Pricing</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.category.pricing.update') }}">
        @csrf

        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th width="200">Default Price ($)</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($categories as $cat)
                        <tr>
                            <td>{{ $cat->name }}</td>
                            <td>
                                <input 
                                    type="number" 
                                    step="0.01"
                                    name="prices[{{ $cat->id }}]" 
                                    value="{{ $cat->default_price }}" 
                                    class="form-control"
                                    placeholder="Enter price"
                                >
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

                <div class="text-end">
                    <button class="btn btn-success">
                        💾 Save Prices
                    </button>
                </div>

            </div>
        </div>

    </form>

</div>

@endsection