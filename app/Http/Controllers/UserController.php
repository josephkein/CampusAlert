<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        abort_unless(Auth::id() == $id, 403);
        $user = User::findOrFail($id);
        return view('responder.profile', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id, UserRequest $request)
    {
        $user = User::findOrFail($id);

        // $user->update([
        //     'first_name' => $request->input('first_name'),
        //     'last_name' => $request->input('last_name'),
        //     'email' => $request->input('email')
        // ]);

        // return response()->json(['message' => 'Profile updated successfully.']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }

    public function editProfile($id, UserRequest $request)
    {
        $user = User::findOrFail($id);

        $user->update([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'email' => $request->input('email')
        ]);

        return response()->json(['message' => 'Profile updated successfully.']);
    }

    public function changePassword(Request $request, $id)
    {
        $user = $request->user();
        abort_unless($user->id == $id, 403);

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed', 'different:current_password'],
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json(['message' => 'Current password is incorrect.'], 422);
        }

        // The User model's hashed cast hashes the new password before saving.
        $user->password = $validated['password'];
        $user->remember_token = Str::random(60);
        $user->save();
        $request->session()->regenerate();

        return response()->json(['success' => true, 'message' => 'Password changed successfully.']);
    }
}
