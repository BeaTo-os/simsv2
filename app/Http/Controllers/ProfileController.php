<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function getAllUsers(): View
    {
        //fetch users
        $users = User::where(column: 'status', operator: true)
        ->orderby(column: 'created_at', direction: 'desc')
        ->get();

        
        //dd($users);
        return view(view: 'users.index', data: compact(var_name: 'users'));
    }

        //create user
    public function create(): View
    {
        return view(view: 'users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'birthdate' => 'nullable|date',
            'photo' => 'nullable|image|max:2048', // max 2MB
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('user-photos', 'public');
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'birthdate' => $request->birthdate,
            'photo' => $photoPath,
        ]);

        return Redirect::route('users.index')->with('success', 'User created successfully.');
    }

    public function editUser($id): View
    {
        $user = User::findOrFail(id: $id);
        return view(view: 'users.edit', data: compact(var_name: 'user'));
    }

    public function updateUser(Request $request, $id): RedirectResponse
    {
        $user = User::findOrFail(id: $id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'birthdate' => 'nullable|date',
            'photo' => 'nullable|image|max:2048', // max 2MB
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('user-photos', 'public');
            $user->photo = $photoPath;
        }

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }
        $user->birthdate = $request->birthdate;
        $user->save();

        return Redirect::route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroyUser($id): RedirectResponse
    {
        $user = User::findOrFail(id: $id);
        $user->delete();

        return Redirect::route('users.index')->with('success', 'User deleted successfully.');
    }
}