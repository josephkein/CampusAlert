<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\FcmDevice;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\ActivityLog;

class SessionController extends Controller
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

    public function show(){
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LoginRequest $request)
    {

        $email = strtolower(trim($request->input('email')));
        $key = 'login:' . $email . '|' . $request->ip();
        $ipKey = 'login-ip:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3) || RateLimiter::tooManyAttempts($ipKey, 30)){
            $retryAfter = RateLimiter::availableIn($key);

            if (RateLimiter::tooManyAttempts($ipKey, 30)){
                $retryAfter = max($retryAfter, RateLimiter::availableIn($ipKey));
            }

            return response()->json([
                'success' => false,
                'message' => 'Too many login attempts. Try again after ',
                'retry_after' => $retryAfter,
            ], 429);
        }

        if (!Auth::attempt($request->validated())){
            // Rate limit add
            RateLimiter::hit($key, 300);
            RateLimiter::hit($ipKey, 300);

             return response()->json([
                'success' => false,
                'message' => 'Invalid username or password'
            ], 422);
            
        }

        RateLimiter::clear($key);

        $user = Auth::user();

        $request->session()->regenerate();

        $redirect = '';

        if ($user->role == 'admin'){

            $redirect = route('admin.dashboard');
        }
        else{

            $redirect = route('responder.dashboard');
        }

        try {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'Logged In',
                'description' => 'Logged in to the ' . $user->role . ' dashboard.',
            ]);
        }
        catch (\Exception $e) {
            report($e);
        }

        return response()->json([
            'success' => true,
            'message' => 'Log in successfully',
            'redirect' => $redirect
        ]);

    }
  

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        // Keep registrations on the responder's other browsers.
        $registrationId = $request->session()->get('fcm_registration_id');

        if ($registrationId){
            FcmDevice::where('user_id', Auth::id())
                ->where('registration_id', $registrationId)
                ->delete();
        }

        $user = Auth::user();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        try {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'Logged Out',
                'description' => 'Logged out of the system.',
            ]);
        }
        catch (\Exception $e) {
            report($e);
        }

       

        return redirect('/login');
    }
}
