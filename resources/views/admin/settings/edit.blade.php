@extends('layouts.admin')

@section('content')
<div class="card">
    <h1>Site Settings</h1>
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @foreach($settings as $key => $value)
        <div class="form-group">
            <label for="{{ $key }}">{{ ucfirst($key) }}</label>
            <input type="text" name="{{ $key }}" id="{{ $key }}" value="{{ $value }}">
        </div>
        @endforeach
        <button type="submit" class="btn btn-success">Update Settings</button>
    </form>
</div>
@endsection