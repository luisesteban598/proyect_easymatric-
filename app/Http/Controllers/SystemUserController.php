<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SystemUser;
use App\Models\Rol;

class SystemUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $systemUsers = SystemUser::with('role')->paginate(15);
        return view('system-users.index', compact('systemUsers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Rol::all();
        return view('system-users.create', compact('roles'));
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
            'document' => 'required|string|max:20|unique:system_users',
            'email' => 'required|email|max:100|unique:system_users',
            'password' => 'required|string|min:8',
            'rol_id' => 'required|exists:rols,id',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        SystemUser::create($validated);

        return redirect()->route('system-users.index')
            ->with('success', 'System User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SystemUser $systemUser)
    {
        $systemUser->load('role');
        return view('system-users.show', compact('systemUser'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SystemUser $systemUser)
    {
        $roles = Rol::all();
        return view('system-users.edit', compact('systemUser', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SystemUser $systemUser)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'second_name' => 'nullable|string|max:50',
            'first_surname' => 'required|string|max:50',
            'second_surname' => 'nullable|string|max:50',
            'document' => 'required|string|max:20|unique:system_users,document,' . $systemUser->id,
            'email' => 'required|email|max:100|unique:system_users,email,' . $systemUser->id,
            'password' => 'nullable|string|min:8',
            'rol_id' => 'required|exists:rols,id',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $systemUser->update($validated);

        return redirect()->route('system-users.show', $systemUser)
            ->with('success', 'System User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SystemUser $systemUser)
    {
        $systemUser->delete();

        return redirect()->route('system-users.index')
            ->with('success', 'System User deleted successfully.');
    }
}
