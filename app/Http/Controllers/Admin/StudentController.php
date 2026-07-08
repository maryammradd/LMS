<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class StudentController extends Controller
{
    public function index()
    {
        // Fetch all users with role 'user' (students)
        $students = User::where('role', 'user')->get();

        return view('admin.students.index', compact('students'));
    }
}
