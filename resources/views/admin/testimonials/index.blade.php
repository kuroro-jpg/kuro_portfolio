@extends('layouts.admin')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h1>Testimonials</h1>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-success">Add New Testimonial</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Avatar</th>
                <th>Author</th>
                <th>Position</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($testimonials as $testimonial)
            <tr>
                <td><img src="{{ asset($testimonial->avatar) }}" alt="" style="width: 50px;"></td>
                <td>{{ $testimonial->author }}</td>
                <td>{{ $testimonial->position }}</td>
                <td>
                    <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" class="btn">Edit</a>
                    <form action="{{ route('admin.testimonials.delete', $testimonial->id) }}" method="POST" style="display: inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection