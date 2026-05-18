@extends('layouts.admin')

@section('content')
<div class="card">
    <h1>Edit Service</h1>
    <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ $service->title }}" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="5" required>{{ $service->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Update Service</button>
    </form>
</div>
@endsection