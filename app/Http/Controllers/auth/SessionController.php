<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\FcmDevice;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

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

        $key = "user:" . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)){
            return response()->json([
                'success' => false,
                'message' => 'Too many request. Try again after ',
                'retry_after' => RateLimiter::availableIn($key)
            ], 429);
        }

        if (!Auth::attempt($request->validated())){
            // Rate limit add
            RateLimiter::hit($key, 300);

             return response()->json([
                'success' => false,
                'message' => 'Invalid username or password'
            ], 422);
            
        }

        $user = Auth::user();

        $request->session()->regenerate();

        $redirect = '';

        if ($user->role == 'admin'){
            $redirect = route('admin.dashboard');
        }
        else{
            $redirect = route('responder.dashboard');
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

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
