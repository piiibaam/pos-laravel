<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\Laravel\Facades\Image;

class UserController extends Controller
{
    // Display all users
    public function index()
    {
        $users = User::all();

        return view('users', compact('users'));
    }

    // Show the form for creating a user
    public function create()
    {
        return view('users.create');
    }

    // Save a new user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'full_name' => 'required|string|max:100',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User added successfully!');
    }

    // Display a specific user
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    // Show the form for editing a user
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Update an existing user
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'full_name' => 'required|string|max:100',
            'password' => 'nullable|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $oldAvatar = $user->avatar;

        if ($request->hasFile('avatar')) {
            $image = Image::read($request->file('avatar'))
                ->cover(200, 200)
                ->toWebp(80);

            $avatarPath = 'avatars/' . Str::uuid() . '.webp';

            Storage::disk('public')->put(
                $avatarPath,
                (string) $image
            );

            $validated['avatar'] = $avatarPath;
        }

        $user->update($validated);

        if (
            $request->hasFile('avatar') &&
            $oldAvatar &&
            $oldAvatar !== $user->avatar
        ) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully!');
    }

    // Delete a user
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully!');
    }
}