<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'role' => ['nullable', 'in:admin,responder'],
            'from_date' => ['nullable', 'date_format:Y-m-d'],
            'to_date' => ['nullable', 'date_format:Y-m-d'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($request->filled('from_date') && $request->filled('to_date')){
            $request->validate(['to_date' => ['after_or_equal:from_date']]);
        }

        $log = ActivityLog::with('user');

        if ($request->has('role') && !empty($request->input('role'))) {
            $log->whereHas('user', function ($query) use ($request) {
                $query->where('role', $request->input('role'));
            });
        }

        if ($request->has('from_date') && !empty($request->input('from_date'))) {
            $log->whereDate('created_at', '>=', $request->input('from_date'));
        }

        if ($request->has('to_date') && !empty($request->input('to_date'))) {
            $log->whereDate('created_at', '<=', $request->input('to_date'));
        }   
        
        
        $logs = $log->latest()->paginate(6)->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($logs);
        }

        return view('admin.activity-logs');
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
    public function show(ActivityLog $activityLog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ActivityLog $activityLog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ActivityLog $activityLog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ActivityLog $activityLog)
    {
        //
    }
}
