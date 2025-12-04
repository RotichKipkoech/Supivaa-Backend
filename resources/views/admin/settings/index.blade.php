@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Site Settings')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            
            <h5 class="mb-3">General Settings</h5>
            
            @if(isset($settings['general']))
                @foreach($settings['general'] as $setting)
                <div class="mb-3">
                    <label class="form-label">{{ ucwords(str_replace('_', ' ', $setting->key)) }}</label>
                    <input type="text" name="{{ $setting->key }}" class="form-control" value="{{ old($setting->key, $setting->value) }}">
                </div>
                @endforeach
            @else
                <div class="mb-3">
                    <label class="form-label">Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="{{ old('site_name', '') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Contact Email</label>
                    <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', '') }}">
                </div>
            @endif

            <hr class="my-4">

            <h5 class="mb-3">Analytics</h5>
            
            @if(isset($settings['analytics']))
                @foreach($settings['analytics'] as $setting)
                <div class="mb-3">
                    <label class="form-label">{{ ucwords(str_replace('_', ' ', $setting->key)) }}</label>
                    <input type="text" name="{{ $setting->key }}" class="form-control" value="{{ old($setting->key, $setting->value) }}">
                </div>
                @endforeach
            @else
                <div class="mb-3">
                    <label class="form-label">Google Analytics ID</label>
                    <input type="text" name="google_analytics_id" class="form-control" value="{{ old('google_analytics_id', '') }}" placeholder="G-XXXXXXXXXX">
                </div>
            @endif

            <hr class="my-4">

            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
    </div>
</div>
@endsection