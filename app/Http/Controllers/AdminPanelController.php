<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\View\View;

class AdminPanelController extends Controller
{
    public function index(): View
    {
        $students = Student::query()->latest()->get();

        // dump($students);
        // dd($students);

        return view('panels.admin', compact('students'));
    }
}
