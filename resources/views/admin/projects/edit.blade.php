@extends('layouts.admin')

@section('content')
<div class="card">
    <h1>Edit Project</h1>
    <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ $project->title }}" required>
        </div>
        <div class="form-group">
            <label for="category">Category</label>
            <input type="text" name="category" id="category" value="{{ $project->category }}" required>
        </div>
        <div class="form-group">
            <label for="thumbnail">Thumbnail Image</label>
            @if($project->thumbnail)
                <img src="{{ asset($project->thumbnail) }}" alt="" style="width: 100px; display: block; margin-bottom: 0.5rem;">
            @endif
            <input type="file" name="thumbnail" id="thumbnail">
        </div>
        <div class="form-group">
            <label for="image">Full Gallery Image</label>
            @if($project->image)
                <img src="{{ asset($project->image) }}" alt="" style="width: 100px; display: block; margin-bottom: 0.5rem;">
            @endif
            <input type="file" name="image" id="image">
        </div>
        <div class="form-group">
            <label for="link">Project Link (URL)</label>
            <input type="url" name="link" id="link" value="{{ $project->link }}">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="3">{{ $project->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Update Project</button>
    </form>
</div>
@endsection