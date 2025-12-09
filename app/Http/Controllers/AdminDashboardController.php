<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $students = Student::all();
        $users = User::all();

        return view('admin.dashboard', compact('students', 'users'));
    }

    public function help()
    {
        return view('admin.help');
    }

    public function guide()
    {
        return view('admin.guide');
    }
}
