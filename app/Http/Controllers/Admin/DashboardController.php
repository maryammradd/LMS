<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $totalUsers = User::where('role', 'user')->count(); // only normal users
        $totalInstructors = User::where('role', 'instructor')->count();

        return view('admin.dashboard', compact('totalCourses', 'totalUsers', 'totalInstructors'));
    }
}
