<?php

namespace App\Http\Controllers;

use App\Models\IncidentType;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class IncidentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(IncidentType::all());
    }

    public function adminIndex(Request $request)
    {
        if ($request->expectsJson()){
            $incidentTypes = IncidentType::latest('id')->paginate(8);

            return response()->json($incidentTypes);
        }

        return view('admin.incident-types');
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
        abort_unless(Auth::user()?->role === 'admin', 403);

        $newType = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:incident_types,name'],
        ]);

        DB::beginTransaction();

        try{
            $incidentType = IncidentType::create($newType);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Type Created',
                'description' => 'New incident type created: ' . Str::limit($incidentType->name, 200),
            ]);

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create incident type. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Incident type added successfully.',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(IncidentType $incidentType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IncidentType $incidentType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, IncidentType $incidentType)
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $updatedType = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('incident_types', 'name')->ignore($incidentType->id)],
        ]);

        DB::beginTransaction();

        try{
            $incidentType->update($updatedType);

            if ($incidentType->wasChanged('name')){
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'Type Updated',
                    'description' => 'Updated incident type #' . $incidentType->id . ': ' . Str::limit($incidentType->name, 200),
                ]);
            }

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update incident type. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Incident type updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IncidentType $incidentType)
    {
        //
    }
}
