@extends('layouts.main')

@section('content')
    <h1 class="mb-4">Users</h1>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                 <th>Subjects</th>
                <th>Actions</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td><span class="badge bg-info">{{ $user->role }}</span></td>
                <td><a class="btn btn-primary" href="{{route('user_subjects',
                    ['id'=>$user->id])}}">Subjects</a></td>
                <td>
                    <a class="btn btn-sm btn-warning" href="{{ route('edit_user', ['id'=>$user->id]) }}">Update</a>
                     <form action="{{ route('destroy_user', ['id' => $user->id]) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</button>
                    </form>
                </td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection