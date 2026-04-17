@extends('admin.layouts.app')

@section('header', 'Global Settings')

@section('content')
<div style="background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Hero Text (Homepage Subtitle)</label>
            <textarea name="hero_text" class="form-control" rows="3">{{ $settings['hero_text'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
            <label>About Me Text</label>
            <textarea name="about_text" class="form-control" rows="5">{{ $settings['about_text'] ?? '' }}</textarea>
        </div>
        <div class="form-group">
            <label>Contact Email</label>
            <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] ?? '' }}">
        </div>
        <div class="form-group">
            <label>Contact WhatsApp (Include country code, e.g. 628123...)</label>
            <input type="text" name="contact_whatsapp" class="form-control" value="{{ $settings['contact_whatsapp'] ?? '' }}">
        </div>
        
        <div class="form-group" style="margin-top: 2rem;">
            <label>Profile Photo</label>
            @if(isset($settings['profile_photo']))
                <div style="margin-bottom: 1rem;">
                    <img src="{{ str_starts_with($settings['profile_photo'], 'http') ? $settings['profile_photo'] : asset($settings['profile_photo']) }}" width="150" style="border-radius: 12px;">
                </div>
            @endif
            <input type="file" name="profile_photo_file" class="form-control" accept="image/*">
            <small style="color:var(--text-muted);">Upload a new photo to replace the current one.</small>
        </div>

        <button type="submit" class="btn" style="margin-top: 1.5rem;"><i class="fas fa-save"></i> Save Settings</button>
    </form>
</div>
@endsection
