<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $students = Student::where('user_id', Auth::id())
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(5);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'age' => 'required|numeric',
            'course' => 'required'
        ]);

        // ✅ SAFETY CHECK (IMPORTANT)
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age,
            'course' => $request->course,
            'user_id' => Auth::id()
        ]);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student Added Successfully');
    }

    public function edit(Student $student)
    {
        // ownership check
        if ($student->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'age' => 'required|numeric',
            'course' => 'required'
        ]);

        if ($student->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age,
            'course' => $request->course
        ]);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student Updated Successfully');
    }

    public function destroy(Student $student)
    {
        if ($student->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student Deleted Successfully');
    }
}