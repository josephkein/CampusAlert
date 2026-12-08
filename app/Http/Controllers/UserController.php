<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', User::class);

        $request->validate([
            'role' => ['nullable', Rule::in(['admin', 'responder'])],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::query();

        if ($request->filled('role')) {
            $role = $request->input('role');
            $user->where('role', $role);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            // Group the search so it does not bypass the selected role.
            $user->where(function ($query) use ($search) {
                $query->where('first_name', 'like', "%$search%")
                    ->orWhere('last_name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        } 

        $users = $user->latest()->paginate(8)->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($users);
        }

        return view('admin.users-management');

        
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
        Gate::authorize('create', User::class);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'responder'])],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        DB::beginTransaction();

        try{
            // The User model hashes the password automatically.
            $user = User::create($validated);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'User Created',
                'description' => 'Created user #' . $user->id . ' (' . $user->role . ').',
            ]);

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create user. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'User created successfully.',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);

        Gate::authorize('view', $user);
        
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
        Gate::authorize('manage', $user);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'responder'])],
            'password' => ['nullable', 'required_with:password_confirmation', 'string', 'min:8', 'max:255', 'confirmed'],
            'password_confirmation' => ['nullable', 'string', 'required_with:password'],
        ]);

        if (Auth::id() === $user->id && $validated['role'] !== 'admin'){
            return response()->json([
                'success' => false,
                'message' => 'You cannot remove your own administrator role.',
            ], 409);
        }

        if ($validated['role'] !== $user->role && Incident::whereHas('latestStatusLogs', function ($query) use ($user) {
            $query->where('user_id', $user->id)->whereIn('status', ['accepted', 'responding']);
        })->exists()){
            return response()->json([
                'success' => false,
                'message' => 'This user is handling active incidents. Finish those incidents before changing their role.',
            ], 409);
        }

        DB::beginTransaction();

        try{
            $user->first_name = $validated['first_name'];
            $user->last_name = $validated['last_name'];
            $user->email = $validated['email'];
            $user->role = $validated['role'];

            // Blank password fields keep the existing password.
            if ($request->filled('password')){
                $user->password = $validated['password'];
                $user->remember_token = Str::random(60);
            }

            $user->save();

            if ($user->wasChanged(['first_name', 'last_name', 'email', 'role'])){
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'User Updated',
                    'description' => 'Updated account information for user #' . $user->id . '.',
                ]);
            }

            if ($user->wasChanged('password')){
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'Password Changed',
                    'description' => 'Changed the password for user #' . $user->id . '.',
                ]);
            }

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update user. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);

        if (Incident::whereHas('latestStatusLogs', function ($query) use ($user) {
            $query->where('user_id', $user->id)->whereIn('status', ['accepted', 'responding']);
        })->exists()){
            return response()->json([
                'success' => false,
                'message' => 'This user is handling active incidents. Finish those incidents before deleting the account.',
            ], 409);
        }

        DB::beginTransaction();

        try{
            $userId = $user->id;
            $user->delete();

            DB::table('sessions')->where('user_id', $userId)->delete();

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'User Deleted',
                'description' => 'Deleted user #' . $userId . '.',
            ]);

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully.',
        ]);
    }

    public function adminProfile($id)
    {
        $user = User::findOrFail($id);

        Gate::authorize('view', $user);

        return view('admin.profile', compact('user'));
    }

    public function editProfile($id, UserRequest $request)
    {
        $user = User::findOrFail($id);

        Gate::authorize('update', $user);

        DB::beginTransaction();

        try{
            $user->update([
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'email' => $request->input('email')
            ]);

            if ($user->wasChanged(['first_name', 'last_name', 'email'])){
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'Profile Updated',
                    'description' => 'Updated their profile information.',
                ]);
            }

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile.',
            ], 500);
        }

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

        DB::beginTransaction();

        try{
            // The User model's hashed cast hashes the new password before saving.
            $user->password = $validated['password'];
            $user->remember_token = Str::random(60);
            $user->save();

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'Password Changed',
                'description' => 'Changed their password.',
            ]);

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to change password.',
            ], 500);
        }

        $request->session()->regenerate();

        return response()->json(['success' => true, 'message' => 'Password changed successfully.']);
    }
}
