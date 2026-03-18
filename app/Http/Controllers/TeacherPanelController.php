<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\View\View;

class TeacherPanelController extends Controller
{
    public function index(): View
    {
        $students = Student::query()->latest()->get();

        return view('panels.teacher', compact('students'));
    }
}
