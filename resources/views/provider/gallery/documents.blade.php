@extends('layouts.provider')

@section('content')

<h3 class="mb-4">My Documents</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- <form action="{{ route('provider.documentsstore') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <select name="document_type" required class="form-control">
        <option value="cnic">CNIC</option>
        <option value="license">License</option>
        <option value="certificate">Certificate</option>
    </select>

    <input type="file" class="form-control" name="document_file" required>

    <button type="submit" class="btn btn-primary">Upload</button>
</form> -->

<form action="{{ route('provider.documentsstore') }}" 
      method="POST" 
      enctype="multipart/form-data"
      class="card shadow-sm p-4 mt-4">

    @csrf

    <div class="mb-3">
        <label for="document_type" class="form-label fw-semibold">
            Document Type
        </label>
        <select name="document_type" id="document_type" 
                class="form-select" required>
            <option value="">-- Select Document Type --</option>
            <option value="cnic">CNIC</option>
            <option value="license">License</option>
            <option value="certificate">Certificate</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="document_file" class="form-label fw-semibold">
            Upload File
        </label>
        <input type="file" 
               name="document_file" 
               id="document_file"
               class="form-control" 
               required>
        <div class="form-text">
            Allowed formats: JPG, PNG, PDF (Max: 2MB)
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-primary px-4">
            Upload Document
        </button>
    </div>

</form>




<br/><br/>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Type</th>
            <th>Preview</th>
            <th>Uploaded At</th>
        </tr>
    </thead>
    <tbody>
        @forelse($documents as $key => $doc)
            <tr>
                <td>{{ $key + 1 }}#</td>
                <td>{{ ucfirst($doc->document_type) }}</td>
                <td>
                    <a href="{{ asset('storage/' . $doc->document_file) }}" target="_blank">
                        View
                    </a>
                </td>
                <td>{{ $doc->created_at->format('d M Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No documents uploaded yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection