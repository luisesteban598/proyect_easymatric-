<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rol;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rols = Rol::all();
        return view('rols.index', compact('rols'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rols.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
        ]);

        Rol::create($validated);

        return redirect()->route('rols.index')
            ->with('success', 'Rol created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rol $rol)
    {
        return view('rols.show', compact('rol'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rol $rol)
    {
        return view('rols.edit', compact('rol'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rol $rol)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $rol->update($validated);

        return redirect()->route('rols.show', $rol)
            ->with('success', 'Rol updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rol $rol)
    {
        $rol->delete();

        return redirect()->route('rols.index')
            ->with('success', 'Rol deleted successfully.');
    }
}
