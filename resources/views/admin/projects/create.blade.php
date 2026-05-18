@extends('layouts.admin')

@section('content')
<div class="card">
    <h1>Add New Project</h1>
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" required>
        </div>
        <div class="form-group">
            <label for="category">Category</label>
            <input type="text" name="category" id="category" required>
        </div>
        <div class="form-group">
            <label for="thumbnail">Thumbnail Image</label>
            <input type="file" name="thumbnail" id="thumbnail" required>
        </div>
        <div class="form-group">
            <label for="image">Full Gallery Image</label>
            <input type="file" name="image" id="image" required>
        </div>
        <div class="form-group">
            <label for="link">Project Link (URL)</label>
            <input type="url" name="link" id="link">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Save Project</button>
    </form>
</div>
@endsection