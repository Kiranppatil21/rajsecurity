@extends('layouts.admin')
@section('content')
<div class="container py-4">
    <h2>Edit Footer Settings</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.footer_settings.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="about_text" class="form-label">About/Description</label>
            <textarea name="about_text" id="about_text" class="form-control">{{ old('about_text', $footerSetting->about_text) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="logo" class="form-label">Logo Image</label><br>
            @if($footerSetting->logo_path)
                <img src="{{ asset($footerSetting->logo_path) }}" alt="Logo" style="max-width:100px;">
            @endif
            <input type="file" class="form-control" name="logo" id="logo">
        </div>

        <div class="mb-3">
            <label>Mobile/Phone Numbers</label>
            <input type="text" class="form-control" name="phone1" value="{{ old('phone1', $footerSetting->phone1) }}" placeholder="Phone 1">
            <input type="text" class="form-control mt-1" name="phone2" value="{{ old('phone2', $footerSetting->phone2) }}" placeholder="Phone 2">
            <input type="text" class="form-control mt-1" name="phone3" value="{{ old('phone3', $footerSetting->phone3) }}" placeholder="Phone 3">
        </div>

        <div class="mb-3">
            <label>Emails</label>
            <input type="email" class="form-control" name="email1" value="{{ old('email1', $footerSetting->email1) }}" placeholder="Email 1">
            <input type="email" class="form-control mt-1" name="email2" value="{{ old('email2', $footerSetting->email2) }}" placeholder="Email 2">
        </div>

        <div class="mb-3">
            <label>Social Links</label>
            <input type="url" class="form-control" name="facebook_url" value="{{ old('facebook_url', $footerSetting->facebook_url) }}" placeholder="Facebook URL">
            <input type="url" class="form-control mt-1" name="instagram_url" value="{{ old('instagram_url', $footerSetting->instagram_url) }}" placeholder="Instagram URL">
            <input type="url" class="form-control mt-1" name="twitter_url" value="{{ old('twitter_url', $footerSetting->twitter_url) }}" placeholder="Twitter URL">
        </div>

        <button class="btn btn-primary">Save Footer Settings</button>
    </form>
</div>
@endsection
