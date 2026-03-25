<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function dashboard()
    {
        $student = [
            'name' => 'Clyde Domingo',
            'age' => 20,
            'section' => 'A',
            'subjects' => ['IT20', 'IT12', 'IT6', 'IT13', 'IT15'],
        ];

        return view('student.dashboard', compact('student'));
    }
}
