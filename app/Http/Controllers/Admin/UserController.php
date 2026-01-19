<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function authors()
    {
        $authors = User::where('role','author')->latest()->get();
        return view('admin.authors.index',compact('authors'));
    }

    public function users()
    {
        $users = User::where('role','user')->latest()->get();
        return view('admin.users.index',compact('users'));
    }
}
