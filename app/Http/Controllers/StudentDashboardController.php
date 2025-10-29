<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = Auth::guard('student')->user();
        
        // load registrations with details and subject
        $registrations = $student->registrations()
            ->with(['details.subject'])
            ->get();

        return view('student.student_dashboard', compact('student', 'registration'));
    }
}
