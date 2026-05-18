@extends('layouts.admin')

@section('content')
<div class="card">
    <h1>Add New Experience</h1>
    <form action="{{ route('experiences.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="company">Company</label>
            <input type="text" name="company" id="company" required>
        </div>
        <div class="form-group">
            <label for="position">Position</label>
            <input type="text" name="position" id="position" required>
        </div>
        <div class="form-group">
            <label for="timeframe">Timeframe</label>
            <input type="text" name="timeframe" id="timeframe" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Save Experience</button>
    </form>
</div>
@endsection