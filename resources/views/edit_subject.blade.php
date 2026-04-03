@extends('layouts.main')

@section('content')
<h2>Edit Subject</h2>
<form action="{{ route('update_subject', ['id' => $subject->id]) }}" method="POST" class="col-md-6">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $subject->name }}" required>
    </div>
    <div class="mb-3">
        <label>Day</label>
        <input type="text" name="day" class="form-control" value="{{ $subject->day }}" required>
    </div>
    <div class="mb-3">
        <label>Time</label>
        <input type="text" name="time" class="form-control" value="{{ $subject->time }}" required>
    </div>
    <div class="mb-3">
        <label>Room</label>
        <input type="text" name="room" class="form-control" value="{{ $subject->room }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update Subject</button>
    <a href="{{ route('subjects') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection