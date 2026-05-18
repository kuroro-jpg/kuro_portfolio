@extends('layouts.admin')

@section('content')
<div class="content-header">
    <h1>Dashboard</h1>
</div>

<div class="card">
    <h2 style="margin-top: 0; font-weight: 600;">Welcome, Admin</h2>
    <p style="color: var(--text-muted); line-height: 1.6;">You are now in the administrative control center of your portfolio. From here, you can manage every aspect of your site's content, from the hero section to your latest projects and client testimonials.</p>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
        <div style="padding: 1.5rem; background: var(--sidebar-bg); border-radius: 16px; border: 1px solid var(--border);">
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Total Projects</div>
            <div style="font-size: 1.5rem; font-weight: 700;">{{ \App\Models\Project::count() }}</div>
        </div>
        <div style="padding: 1.5rem; background: var(--sidebar-bg); border-radius: 16px; border: 1px solid var(--border);">
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Services Offered</div>
            <div style="font-size: 1.5rem; font-weight: 700;">{{ \App\Models\Service::count() }}</div>
        </div>
        <div style="padding: 1.5rem; background: var(--sidebar-bg); border-radius: 16px; border: 1px solid var(--border);">
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Testimonials</div>
            <div style="font-size: 1.5rem; font-weight: 700;">{{ \App\Models\Testimonial::count() }}</div>
        </div>
    </div>
</div>
@endsection