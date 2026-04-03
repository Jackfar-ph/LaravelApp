<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\User;
use App\Models\Subjects;

class HomeController extends BaseController
{
    public function home() {
        $data = User::all();
        return view('home', ['users' => $data]);
    }
    public function subjects() {
    $subjects = Subjects::all();
    return view('subjects', ['subjects' => $subjects]);
}
}