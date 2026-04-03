@extends('layouts.main')

@section('content')
<h1 class="mb-4">Subjects</h1>
<a href="{{ route('create_subject') }}" class="btn btn-primary mb-3">Add Subject</a>
<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Day</th>
            <th>Time</th>
            <th>Room</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($subjects as $subject)
        <tr>
            <td>{{ $subject->name }}</td>
            <td>{{ $subject->day }}</td>
            <td>{{ $subject->time }}</td>
            <td>{{ $subject->room }}</td>
            <td>
                <a href="{{ route('edit_subject', ['id' => $subject->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('destroy_subject', ['id' => $subject->id]) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection