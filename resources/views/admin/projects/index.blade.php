@extends('layouts.admin')

@section('content')
<div class="content-header">
    <h1>Portfolio Projects</h1>
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">Add New Project</a>
</div>

<div class="card">
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
        @foreach($projects as $project)
        <div style="border: 1px solid var(--border); border-radius: 16px; overflow: hidden; background: #fff; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <img src="{{ asset($project->thumbnail) }}" alt="" style="width: 100%; height: 200px; object-fit: cover; border-bottom: 1px solid var(--border);">
            <div style="padding: 1.5rem;">
                <div style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem; letter-spacing: 1px;">{{ $project->category }}</div>
                <h3 style="margin: 0 0 1rem 0; font-size: 1.1rem; font-weight: 600;">{{ $project->title }}</h3>
                
                <div style="display: flex; gap: 0.5rem; margin-top: 1.5rem;">
                    <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-outline" style="flex: 1; justify-content: center; font-size: 0.8rem; padding: 0.6rem;">Edit</a>
                    <form action="{{ route('admin.projects.delete', $project->id) }}" method="POST" style="flex: 1; display: flex;">
                        @csrf
                        <button type="submit" class="btn btn-danger" style="flex: 1; justify-content: center; font-size: 0.8rem; padding: 0.6rem;" onclick="return confirm('Delete project?')">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection