<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminReaderController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $readers = User::where('role', 'reader')
            ->when($q, fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.readers.index', compact('readers', 'q'));
    }

    public function create()
    {
        return view('admin.readers.create');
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
            'role' => 'reader',
        ]);

        return redirect()->route('readers.index')->with('status', 'Reader created');
    }

    public function edit(User $reader)
    {
        if ($reader->role !== 'reader') {
            return redirect()->route('readers.index')->withErrors(['reader' => 'Only reader accounts can be edited here']);
        }

        return view('admin.readers.edit', compact('reader'));
    }

    public function update(Request $request, User $reader)
    {
        if ($reader->role !== 'reader') {
            return redirect()->route('readers.index')->withErrors(['reader' => 'Only reader accounts can be updated here']);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$reader->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $update = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];
        if (! empty($validated['password'])) {
            $update['password'] = Hash::make($validated['password']);
        }

        $reader->update($update);

        return redirect()->route('readers.index')->with('status', 'Reader updated');
    }

    public function destroy(User $reader)
    {
        if ($reader->role !== 'reader') {
            return redirect()->route('readers.index')->withErrors(['reader' => 'Only reader accounts can be deleted here']);
        }

        $reader->delete();

        return redirect()->route('readers.index')->with('status', 'Reader deleted');
    }
}
