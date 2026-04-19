@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Edit Provider</h3>
        <a href="{{ route('admin.providers.index') }}"
           class="btn btn-secondary btn-sm">Back</a>
    </div>

    <form method="POST"
          action="{{ route('admin.providers.update', $provider->id) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <!-- LEFT SIDE -->
            <div class="col-md-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">

                        <h5 class="mb-3">Basic Information</h5>

                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $provider->name) }}">
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $provider->email) }}">
                        </div>

                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   value="{{ old('phone', $provider->phone) }}">
                        </div>

                        <div class="mb-3">
                            <label>Bio</label>
                            <textarea name="short_description"
                                      class="form-control"
                                      rows="4">{{ old('bio', $provider->short_description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label>Services</label>
                            <select name="services[]"
                                    class="form-select"
                                    multiple>
                               @foreach($services->groupBy('category.name') as $category => $items)

                                <h5>{{ $category }}</h5>

                                @foreach($items as $service)
                                    <label>
                                        <input type="checkbox" 
                                            name="services[]" 
                                            value="{{ $service->id }}"
                                            {{ $provider->services->contains($service->id) ? 'checked' : '' }}>
                                        
                                        {{ $service->name }} (${{ $service->price }})
                                    </label>
                                @endforeach

                            @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Profile Photo</label>

                            @if($provider->profile_photo)
                                <div class="mb-2">
                                    <img src="{{ asset($provider->profile_photo) }}"
                                        width="100"
                                        class="rounded-circle">
                                </div>
                            @endif

                            <input type="file"
                                name="profile_photo"
                                class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">

                        <h5 class="mb-3">Account Settings</h5>

                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="active"
                                    {{ $provider->status == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="suspended"
                                    {{ $provider->status == 'suspended' ? 'selected' : '' }}>
                                    Suspended
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Reset Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Leave blank if unchanged">
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100 mt-3">
                            Update Provider
                        </button>

                    </div>
                </div>
            </div>

        </div>

    </form>

</div>

@endsection