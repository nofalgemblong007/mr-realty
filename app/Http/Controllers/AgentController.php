<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    // List all marketing agents
    public function index()
    {
        $agents = User::where('role', 'marketing')->orderBy('name')->get();
        return view('admin.agents.index', compact('agents'));
    }

    // Show create form
    public function create()
    {
        return view('admin.agents.create');
    }

    // Store new marketing agent
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'marketing',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('agents.index')->with('success', 'Marketing agent created successfully.');
    }

    // Show edit form
    public function edit(User $agent)
    {
        return view('admin.agents.edit', compact('agent'));
    }

    // Update marketing agent
    public function update(Request $request, User $agent)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $agent->id,
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->boolean('is_active', true),
        ];

        // Update password only if provided
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:6|confirmed']);
            $data['password'] = $request->password;
        }

        $agent->update($data);

        return redirect()->route('agents.index')->with('success', 'Marketing agent updated successfully.');
    }

    // Delete marketing agent
    public function destroy(User $agent)
    {
        if ($agent->role !== 'marketing') {
            return redirect()->route('agents.index')->with('error', 'Cannot delete admin accounts.');
        }

        $agent->delete();

        return redirect()->route('agents.index')->with('success', 'Marketing agent deleted successfully.');
    }
}