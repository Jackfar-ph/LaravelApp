@extends('layouts.main')

@section('content')
<h2>Add Subjects to User</h2>
<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>Subject</th>
            <th>Day</th>
            <th>Time</th>
            <th>Room</th>
            <th>Action</th>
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
                <form action="{{ route('assign_subject') }}" method="POST">
                    @csrf
                    <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                    <input type="hidden" name="user_id" value="{{ $id }}">
                    <button type="submit" class="btn btn-primary btn-sm">Add</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<a href="{{ route('home') }}" class="btn btn-secondary">Back</a>
@endsection