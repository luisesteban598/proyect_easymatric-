<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\SystemUser;
use App\Models\Institution;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::with(['systemUser', 'institution'])->paginate(15);
        return view('teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $systemUsers = SystemUser::where('rol_id', 2)->get();
        $institutions = Institution::all();
        return view('teachers.create', compact('systemUsers', 'institutions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'system_user_id' => 'required|exists:system_users,id',
            'institution_id' => 'required|exists:institutions,id',
        ]);

        Teacher::create($validated);

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        $teacher->load(['systemUser', 'institution', 'modules', 'courses']);
        return view('teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        $systemUsers = SystemUser::where('rol_id', 2)->get();
        $institutions = Institution::all();
        return view('teachers.edit', compact('teacher', 'systemUsers', 'institutions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'system_user_id' => 'required|exists:system_users,id',
            'institution_id' => 'required|exists:institutions,id',
        ]);

        $teacher->update($validated);

        return redirect()->route('teachers.show', $teacher)
            ->with('success', 'Teacher updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }
}
