<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subjects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('add');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required',
            'role'     => 'required',
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $validated['password'] = Hash::make($request->password);
        $user = new User;
        $user->create($validated);

        return redirect('/home');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

/**
 * Show the form for editing the specified resource.
 */
public function edit(string $id)
{
    $data = User::find($id);
    return view('update', ['user' => $data]);
}

/**
 * Update the specified resource in storage.
 */
public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'name'  => 'required',
        'role'  => 'required',
        'email' => 'required|email',
    ]);

    $user = User::find($id);
    $user->update($validated);
    return redirect('/home');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect('/home');
    }

// Show subjects already assigned to a user
public function user_subjects($id) {
    $subjects = Subjects::whereHas('user_subjects', function($q) use ($id) {
        $q->where('user_id', $id);
    })->get();
    return view('user_subject', ['id' => $id, 'subjects' => $subjects]);
}

// Show subjects NOT yet assigned to a user
public function add_user_subject($id) {
    $subjects = Subjects::whereDoesntHave('user_subjects', function($q) use ($id) {
        $q->where('user_id', $id);
    })->get();
    return view('add_subject', ['subjects' => $subjects, 'id' => $id]);
}
public function delete(string $id) {
    $user = User::find($id);
    return view('delete', ['user' => $user]);
}
public function create_subject() {
    return view('create_subject');
}

public function store_subject(Request $request) {
    $validated = $request->validate([
        'name' => 'required',
        'day' => 'required',
        'time' => 'required',
        'room' => 'required',
    ]);
    Subjects::create($validated);
    return redirect('/subjects');
}
public function edit_subject($id) {
    $subject = Subjects::find($id);
    return view('edit_subject', ['subject' => $subject]);
}

public function update_subject(Request $request, $id) {
    $validated = $request->validate([
        'name' => 'required',
        'day' => 'required',
        'time' => 'required',
        'room' => 'required',
    ]);
    Subjects::find($id)->update($validated);
    return redirect('/subjects');
}

public function destroy_subject($id) {
    Subjects::find($id)->delete();
    return redirect('/subjects');
}
public function assign_subject(Request $request) {
    $user = User::find($request->user_id);
    $user->user_subjects()->attach($request->subject_id);
    return back();
}
}