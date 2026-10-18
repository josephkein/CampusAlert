<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;
use App\Http\Requests\IncidentRequest;
use App\Models\IncidentType;
use App\Models\Location;
use App\Models\Reporter;
use App\Models\IncidentStatusLog;
use Illuminate\Support\Facades\Auth;

class IncidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(IncidentRequest $request)
    {
        $ip = 'user:' . $request->ip();


        if (!$request->validated()){
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $request->errors(),
            ]);
        }

        $incidentType = IncidentType::create([
            'name' => $request->input('incident_type'),
        ]);

        $reporter = Reporter::create([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'reporter_type' => $request->input('reporter_type'),
            'contact_number' => $request->input('contact_number'),
            'school_id' => $request->input('school_id'),
        ]);

        $imagePath = null;

        if ($request->hasFile('photo')) {
            $imagePath = $request->file('photo')->store('incident_images', 'public');
        } 

        if (!$imagePath){
            return response()->json([
                'success' => false,
                'message' => 'Image upload failed.',
            ]);
        }
        
        $incident = Incident::create([
            'incident_type_id' => $incidentType->id,
            'location_id' => $request->input('locations'),
            'reporter_id' => $reporter->id,
            'description' => $request->input('description'),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'image_path' => $imagePath,
        ]);

        $incident->update([
            'reference_code' => 'CA-' . now()->format('Y') . '-' . str_pad($incident->id, 4, '0', STR_PAD_LEFT),
        ]);

        IncidentStatusLog::create([
            'incident_id' => $incident->id,
            'status' => 'reported',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Incident reported successfully.',
            'redirect' => '/',          
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(Incident $incident)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Incident $incident)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Incident $incident)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Incident $incident)
    {
        //
    }

    // track incident
    public function track(Request $request){
        $referenceCode = $request->validate([
            'reference_code' => ['required', 'string', 'max:255'],
        ]);

        $incident = Incident::where('reference_code', $referenceCode['reference_code'])->first();

        if (!$incident){
            return response()->json([
                'success' => false,
                'message' => 'Incident not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'redirect'=> route('tracking', ['reference_code' => $incident->reference_code]),
        ]);
    }

    public function tracking($reference_code){
        $incident = Incident::with(['incidentType', 'location', 'reporter', 'statusLogs.user'])
            ->
        where('reference_code', $reference_code)->firstOrFail();

        if (!$incident){
            return response()->json([
                'success' => false,
                'message' => 'Incident not found'
            ], 404);
        }

        return view('tracking-result', ['reference_code' => $reference_code, 'incident' => $incident]);
    }

    public function getIncidentCount(){
        $reported = IncidentStatusLog::where('status', 'reported')->count();
        $accepted = IncidentStatusLog::where('status', 'accepted')->count();
        $responding = IncidentStatusLog::where('status', 'responding')->count();
        $resolved = IncidentStatusLog::where('status', 'resolved')->count();

        return compact('reported', 'accepted', 'responding', 'resolved');
    }
}
