<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
          $students = Student::all();
    return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_number' => 'required|unique:students',
            'first_name' => 'required',
            'last_name' => 'required',
            'birthdate' => 'required|date',
            'address' => 'required',
            'parent_name' => 'required',
            'parent_email' => 'required|email',
            'parent_password' => 'required|min:6',
            'photo' => 'nullable|image|max:2048'
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('students', 'public');
        }

        Student::create([
            'student_number' => $request->student_number,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'birthdate' => $request->birthdate,
            'address' => $request->address,
            'parent_name' => $request->parent_name,
            'parent_email' => $request->parent_email,
            'parent_password' => Hash::make($request->parent_password),
            'photo' => $photoPath,
        ]);

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required'
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('students', 'public');
            $student->photo = $photoPath;
        }

        $student->update($request->except('photo'));

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully.');
    }
}
