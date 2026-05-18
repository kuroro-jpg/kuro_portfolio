@extends('layouts.admin')

@section('content')
<div class="content-header">
    <h1>Hero Section</h1>
</div>

<div class="card">
    <form action="{{ route('admin.hero.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="title">Title (HTML supported)</label>
            <textarea name="title" id="title" rows="4" required>{{ $hero->title }}</textarea>
            <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Use &lt;br&gt; for line breaks to match the template style.</small>
        </div>
        
        <div class="form-group">
            <label for="subtitle">Subtitle</label>
            <input type="text" name="subtitle" id="subtitle" value="{{ $hero->subtitle }}">
        </div>

        <div class="form-group">
            <label>Current Background</label>
            @if($hero->background_image)
                <img src="{{ asset($hero->background_image) }}" alt="Hero Background" class="image-preview" style="width: 100%; height: 200px;">
            @endif
            <label for="background_image" style="margin-top: 1rem;">Upload New Background</label>
            <input type="file" name="background_image" id="background_image">
        </div>

        <div style="margin-top: 3rem; border-top: 1px solid var(--border); padding-top: 2rem;">
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection