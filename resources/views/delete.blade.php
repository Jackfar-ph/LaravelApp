<!-- resources/views/delete.blade.php -->
@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-danger text-white">
            Confirm Deletion
        </div>
        <div class="card-body">
            <p class="card-text">
                Are you sure you want to delete this item? This action cannot be undone.
            </p>
            <div class="d-flex justify-content-end">
                <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Cancel</a>
                <form action="{{ route('destroy_user') }}" method="POST">
                    <input type="hidden" name="id" value="{{ $user->id }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection