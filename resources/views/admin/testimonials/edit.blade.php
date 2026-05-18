@extends('layouts.admin')

@section('content')
<div class="card">
    <h1>Edit Testimonial</h1>
    <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="author">Author Name</label>
            <input type="text" name="author" id="author" value="{{ $testimonial->author }}" required>
        </div>
        <div class="form-group">
            <label for="position">Position / Company</label>
            <input type="text" name="position" id="position" value="{{ $testimonial->position }}" required>
        </div>
        <div class="form-group">
            <label for="quote">Quote</label>
            <textarea name="quote" id="quote" rows="5" required>{{ $testimonial->quote }}</textarea>
        </div>
        <div class="form-group">
            <label for="avatar">Avatar Image</label>
            @if($testimonial->avatar)
                <img src="{{ asset($testimonial->avatar) }}" alt="" style="width: 50px; display: block; margin-bottom: 0.5rem;">
            @endif
            <input type="file" name="avatar" id="avatar">
        </div>
        <button type="submit" class="btn btn-success">Update Testimonial</button>
    </form>
</div>
@endsection