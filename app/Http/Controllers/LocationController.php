<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\Location;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function index()
    {
        return response()->json(Location::orderBy('name')->get());
    }

    public function adminIndex(Request $request)
    {
        if ($request->expectsJson()){
            $locations = Location::latest('id')->paginate(6);

            return response()->json($locations);
        }

        return view('admin.locations');
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $newLocation = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:locations,name'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        DB::beginTransaction();

        try{
            $location = Location::create($newLocation);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Location Created',
                // Keep the description within the current column's length.
                'description' => 'New location created: ' . Str::limit($location->name, 200),
            ]);

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create location. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Location added successfully.',
        ], 201);
    }

    public function update(Request $request, Location $location)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $updatedLocation = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('locations', 'name')->ignore($location->id)],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        DB::beginTransaction();

        try{
            $location->update($updatedLocation);

            if ($location->wasChanged(['name', 'latitude', 'longitude'])){
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'Location Updated',
                    'description' => 'Updated location #' . $location->id . ': ' . Str::limit($location->name, 200),
                ]);
            }

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update location. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully.',
        ]);
    }
}
