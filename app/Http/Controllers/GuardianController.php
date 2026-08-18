<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guardian;

class GuardianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guardians = Guardian::with('students')->paginate(15);
        return view('guardians.index', compact('guardians'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guardians.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'second_name' => 'nullable|string|max:50',
            'first_surname' => 'required|string|max:50',
            'second_surname' => 'nullable|string|max:50',
            'document' => 'required|string|max:20|unique:guardians',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        Guardian::create($validated);

        return redirect()->route('guardians.index')
            ->with('success', 'Guardian created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Guardian $guardian)
    {
        $guardian->load('students');
        return view('guardians.show', compact('guardian'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guardian $guardian)
    {
        return view('guardians.edit', compact('guardian'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guardian $guardian)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'second_name' => 'nullable|string|max:50',
            'first_surname' => 'required|string|max:50',
            'second_surname' => 'nullable|string|max:50',
            'document' => 'required|string|max:20|unique:guardians,document,' . $guardian->id,
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        $guardian->update($validated);

        return redirect()->route('guardians.show', $guardian)
            ->with('success', 'Guardian updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guardian $guardian)
    {
        $guardian->delete();

        return redirect()->route('guardians.index')
            ->with('success', 'Guardian deleted successfully.');
    }
}
