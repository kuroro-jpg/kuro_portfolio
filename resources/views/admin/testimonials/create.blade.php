@extends('layouts.admin')

@section('content')
<div class="card">
    <h1>Add New Testimonial</h1>
    <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="author">Author Name</label>
            <input type="text" name="author" id="author" required>
        </div>
        <div class="form-group">
            <label for="position">Position / Company</label>
            <input type="text" name="position" id="position" required>
        </div>
        <div class="form-group">
            <label for="quote">Quote</label>
            <textarea name="quote" id="quote" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label for="avatar">Avatar Image</label>
            <input type="file" name="avatar" id="avatar">
        </div>
        <button type="submit" class="btn btn-success">Save Testimonial</button>
    </form>
</div>
@endsection