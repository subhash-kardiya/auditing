<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
        ]);

        Student::create($data);

        return back()->with('status', 'Student created.');
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email,' . $student->id],
        ]);

        $student->update($data);

        return back()->with('status', 'Student updated.');
    }

    public function history(Student $student): View
    {
        $audits = $student->audits()->with('user')->latest()->get();

        return view('students.history', compact('student', 'audits'));
    }
}
