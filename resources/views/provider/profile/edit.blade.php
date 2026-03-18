@extends('layouts.provider')

@section('content')

<h3 class="mb-4">My Profile</h3>

<div class="card shadow-sm">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <form method="POST" action="{{ route('provider.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="row">

                <!-- Name -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ auth()->user()->name }}" required>
                </div>
                   <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ auth()->user()->email }}" required>
                </div>   
                <!-- Business Name -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Business Name</label>
                    <input type="text"
                           name="business_name"
                           class="form-control"
                           value="{{ auth()->user()->business_name }}" required>
                </div>

                <!-- Phone -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ auth()->user()->phone }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Show Phone Publicly?</label>
                    <select name="show_phone" class="form-control">
                        <option value="1" {{ auth()->user()->show_phone ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ !auth()->user()->show_phone ? 'selected' : '' }}>No</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">WhatsApp Number</label>
                    <input type="text"
                        name="whatsapp"
                        class="form-control"
                        value="{{ auth()->user()->whatsapp }}" required>
                </div>
               <div class="col-md-6 mb-3">
                <label class="form-label">Available Days</label>
                <input type="text"
                    name="available_days"
                    class="form-control"
                    placeholder="Mon-Sat"
                    value="{{ auth()->user()->available_days }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Working Hours</label>
                <input type="text"
                    name="working_hours"
                    class="form-control"
                    placeholder="9AM - 6PM"
                    value="{{ auth()->user()->working_hours }}" required>
            </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">City</label>
                    <input type="text"
                           name="city"
                           class="form-control"
                           value="{{ auth()->user()->city }}" required>
                </div>

                <!-- Postal Code -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Postal Code</label>
                    <input type="text"
                           name="postal_code"
                           class="form-control"
                           value="{{ auth()->user()->postal_code }}" required>
                </div>

                <!-- Experience -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Experience (Years)</label>
                    <input type="number"
                           name="experience"
                           class="form-control"
                           value="{{ auth()->user()->experience }}" required>
                </div>

                <!-- Pricing Type -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pricing Type</label>
                    <select name="pricing_type" class="form-control" required>
                        <option value="">Select</option>
                        <option value="hourly" {{ auth()->user()->pricing_type == 'hourly' ? 'selected' : '' }}>Hourly</option>
                        <option value="fixed" {{ auth()->user()->pricing_type == 'fixed' ? 'selected' : '' }}>Fixed</option>
                        <option value="contact" {{ auth()->user()->pricing_type == 'contact' ? 'selected' : '' }}>Contact</option>
                    </select>
                </div>
                <div class="col-12 mb-3">
                <label class="form-label">Service Categories</label>

                <select name="categories[]"
                        class="form-control"
                        multiple required>

                    @foreach($categories ?? [] as $category)

                        <optgroup label="{{ $category->name }}">

                            @foreach($category->children ?? [] as $child)
                                <option value="{{ $child->id }}"
                                    {{ $provider->categories->contains($child->id) ? 'selected' : '' }}>
                                    {{ $child->name }}
                                </option>
                            @endforeach

                        </optgroup>

                    @endforeach

                </select>

                <small class="text-muted">
                    Hold CTRL to select multiple
                </small>
            </div>
                <!-- Short Description -->
                <div class="col-12 mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description"
                              rows="3"
                              class="form-control">{{ auth()->user()->short_description }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Profile Photo</label>

                            @if(auth()->user()->profile_photo)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                        width="100"
                                        class="rounded-circle">
                                </div>
                            @endif
                    <input type="file"
                        name="profile_photo"
                        class="form-control">
                </div>
            </div>

            <button class="btn btn-primary">
                Update Profile
            </button>

        </form>

    </div>
</div>

@endsection