@extends('layouts.admin')

@section('content')
<div class="content-header">
    <h1>Experiences</h1>
    <a href="{{ route('experiences.create') }}" class="btn btn-primary">Add New</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Company</th>
                <th>Position</th>
                <th>Timeframe</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($experiences as $experience)
            <tr>
                <td style="font-weight: 600;">{{ $experience->company }}</td>
                <td>{{ $experience->position }}</td>
                <td style="color: var(--text-muted); font-size: 0.85rem;">{{ $experience->timeframe }}</td>
                <td style="text-align: right;">
                    <a href="{{ route('experiences.edit', $experience->id) }}" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.8rem; margin-right: 0.5rem;">Edit</a>
                    <form action="{{ route('experiences.destroy', $experience->id) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.8rem;" onclick="return confirm('Delete this experience?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection