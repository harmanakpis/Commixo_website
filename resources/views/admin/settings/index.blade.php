@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Website Settings</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">

            <!-- General -->
            <div class="col-md-6 mb-3">
                <label>Website Name</label>
                <input type="text" name="site_name" class="form-control"
                    value="{{ \App\Models\Setting::get('site_name') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Tagline</label>
                <input type="text" name="tagline" class="form-control"
                    value="{{ \App\Models\Setting::get('tagline') }}">
            </div>

            <!-- Contact -->
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                    value="{{ \App\Models\Setting::get('email') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control"
                    value="{{ \App\Models\Setting::get('phone') }}">
            </div>

            <!-- Logo -->
            <div class="col-md-6 mb-3">
                <label>Logo</label>
                <input type="file" name="logo" class="form-control">
                @if(\App\Models\Setting::get('logo'))
                    <img src="{{ asset('uploads/settings/'.\App\Models\Setting::get('logo')) }}" height="50">
                @endif
            </div>

            <div class="col-md-6 mb-3">
                <label>Favicon</label>
                <input type="file" name="favicon" class="form-control">
                @if(\App\Models\Setting::get('favicon'))
                    <img src="{{ asset('uploads/settings/'.\App\Models\Setting::get('favicon')) }}" height="30">
                @endif
            </div>

            <!-- Homepage -->
            <div class="col-md-12 mb-3">
                <label>Hero Heading</label>
                <input type="text" name="hero_title" class="form-control"
                    value="{{ \App\Models\Setting::get('hero_title') }}">
            </div>

            <div class="col-md-12 mb-3">
                <label>Hero Subheading</label>
                <textarea name="hero_subtitle" class="form-control">{{ \App\Models\Setting::get('hero_subtitle') }}</textarea>
            </div>

            <!-- Social -->
            <div class="col-md-6 mb-3">
                <label>Facebook</label>
                <input type="text" name="facebook" class="form-control"
                    value="{{ \App\Models\Setting::get('facebook') }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Instagram</label>
                <input type="text" name="instagram" class="form-control"
                    value="{{ \App\Models\Setting::get('instagram') }}">
            </div>

            <!-- SEO -->
            <div class="col-md-12 mb-3">
                <label>Meta Title</label>
                <input type="text" name="meta_title" class="form-control"
                    value="{{ \App\Models\Setting::get('meta_title') }}">
            </div>

            <div class="col-md-12 mb-3">
                <label>Meta Description</label>
                <textarea name="meta_description" class="form-control">{{ \App\Models\Setting::get('meta_description') }}</textarea>
            </div>

        </div>

        <button class="btn btn-danger">Save Settings</button>
    </form>
</div>
@endsection