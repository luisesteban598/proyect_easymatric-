<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\SystemUser;
use App\Models\Guardian;
use App\Models\Institution;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with(['systemUser', 'guardian', 'institution'])->paginate(15);
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $guardians = Guardian::all();
        $institutions = Institution::all();
        $systemUsers = SystemUser::where('rol_id', 3)->get(); // 3 = student role

        return view('students.create', compact('guardians', 'institutions', 'systemUsers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'system_user_id' => 'required|exists:system_users,id',
            'guardian_id' => 'required|exists:guardians,id',
            'institution_id' => 'required|exists:institutions,id',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load(['systemUser', 'guardian', 'institution', 'grades', 'enrollments']);
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $guardians = Guardian::all();
        $institutions = Institution::all();
        $systemUsers = SystemUser::where('rol_id', 3)->get();

        return view('students.edit', compact('student', 'guardians', 'institutions', 'systemUsers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'system_user_id' => 'required|exists:system_users,id',
            'guardian_id' => 'required|exists:guardians,id',
            'institution_id' => 'required|exists:institutions,id',
        ]);

        $student->update($validated);

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
