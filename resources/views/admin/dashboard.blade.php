@extends('admin.layouts.app')

@section('header', 'Dashboard Overview')

@section('content')
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
    <div style="background: white; padding: 2rem; border-radius: 12px; border-left: 4px solid var(--accent); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <h3 style="color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase;">Total Projects</h3>
        <p style="font-size: 2.5rem; font-weight: bold; margin-top: 0.5rem; font-family: 'Space Grotesk';">{{ $projectsCount }}</p>
    </div>
    <div style="background: white; padding: 2rem; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <h3 style="color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase;">Total Skills</h3>
        <p style="font-size: 2.5rem; font-weight: bold; margin-top: 0.5rem; font-family: 'Space Grotesk';">{{ $skillsCount }}</p>
    </div>
</div>
@endsection
