@extends('layouts.admin')

@section('content')
<div class="card">
    <h1>Add New Service</h1>
    <form action="{{ route('admin.services.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Save Service</button>
    </form>
</div>
@endsection