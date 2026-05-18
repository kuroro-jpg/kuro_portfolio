@extends('layouts.admin')

@section('content')
<div class="content-header">
    <h1>About Section</h1>
</div>

<div class="card">
    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label for="subhead">Subheading</label>
                <input type="text" name="subhead" id="subhead" value="{{ $about->subhead }}" required>
            </div>
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" value="{{ $about->title }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Biography / Description</label>
            <textarea name="description" id="description" rows="8" required>{{ $about->description }}</textarea>
        </div>

        <div class="form-group">
            <label>Profile Image</label>
            @if($about->profile_pic)
                <img src="{{ asset($about->profile_pic) }}" alt="Profile Pic" class="image-preview" style="display: block;">
            @endif
            <label for="profile_pic" style="margin-top: 1rem;">Change Image</label>
            <input type="file" name="profile_pic" id="profile_pic">
        </div>

        <div style="margin-top: 3rem; border-top: 1px solid var(--border); padding-top: 2rem;">
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection