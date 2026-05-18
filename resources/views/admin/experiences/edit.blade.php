@extends('layouts.admin')

@section('content')
<div class="card">
    <h1>Edit Experience</h1>
    <form action="{{ route('experiences.update', $experience->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="company">Company</label>
            <input type="text" name="company" id="company" value="{{ $experience->company }}" required>
        </div>
        <div class="form-group">
            <label for="position">Position</label>
            <input type="text" name="position" id="position" value="{{ $experience->position }}" required>
        </div>
        <div class="form-group">
            <label for="timeframe">Timeframe</label>
            <input type="text" name="timeframe" id="timeframe" value="{{ $experience->timeframe }}" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="5" required>{{ $experience->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Update Experience</button>
    </form>
</div>
@endsection