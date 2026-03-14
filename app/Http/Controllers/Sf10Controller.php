<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sf10Upload;
use App\Models\Student;
use Illuminate\Support\Facades\Storage;


class Sf10Controller extends Controller
{
    // Show upload form for a student
    public function create(Student $student)
    {
        return view('sf10.upload', compact('student'));
    }

    // Save uploaded file for a specific student
    public function store(Request $request, Student $student)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $filePath = time() . '_' . $originalName;

        $file->storeAs('sf10_files', $filePath, 'public');

        Sf10Upload::create([
            'student_id' => $student->id,
            'file_path' => $filePath
        ]);

        return redirect()->route('home')
            ->with('success', 'SF10 uploaded successfully!');
    }

    // Generic upload method
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'student_id' => 'required|exists:students,id'
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $fileName = time() . '_' . $originalName;

        $file->storeAs('sf10_files', $fileName, 'public');

        Sf10Upload::create([
            'student_id' => $request->student_id,
            'file_path' => $fileName,
            'file_name' => $originalName,
        ]);

        return back()->with('success', 'File uploaded successfully!');
    }

    // View SF10 file in browser
    public function view($id)
    {
        $upload = Sf10Upload::findOrFail($id);
        $filePath = $upload->file_path;

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File not found.');
        }

        $fileContents = Storage::disk('public')->get($filePath);
        

        return response($fileContents)
          
            ->header('Content-Disposition', 'inline; filename="'.$upload->file_name.'"');
    }

    // Download SF10 file
   public function download($id)
{ 
    $upload = Sf10Upload::findOrFail($id);
    $filePath = storage_path('app/public/sf10_files/' . $upload->file_path);

    if (!file_exists($filePath)) {
        abort(404, 'File not found.');
    }

    return response()->download($filePath, $upload->file_name);
}

    // List all uploaded SF10s
    public function index()
    {
        $uploads = Sf10Upload::with('student')->get();
        return view('sf10.index', compact('uploads'));
    }
}
