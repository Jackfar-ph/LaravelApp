@extends('layouts.main')

@section('content')
<h2>Add Subject</h2>
<form action="{{ route('store_subject') }}" method="POST" class="col-md-6">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Day</label>
        <input type="text" name="day" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Time</label>
        <input type="text" name="time" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Room</label>
        <input type="text" name="room" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Add Subject</button>
</form>
@endsection