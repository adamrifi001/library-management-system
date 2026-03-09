<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DirectorAdminController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->orderBy('name')->paginate(10);

        return view('director.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('director.admins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
        ]);

        return redirect()->route('director.admins.index')->with('status', 'Admin created');
    }

    public function destroy(User $user)
    {
        if ($user->role !== 'admin') {
            return back()->withErrors(['user' => 'Only admin accounts can be deleted here']);
        }
        $user->delete();

        return redirect()->route('director.admins.index')->with('status', 'Admin deleted');
    }
}
