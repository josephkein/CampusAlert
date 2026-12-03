<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;
use App\Http\Requests\IncidentRequest;
use App\Models\IncidentType;
use App\Models\Location;
use App\Models\Reporter;
use App\Models\IncidentStatusLog;
use App\Models\Notification;
use App\Models\User;
use App\Models\FcmDevice;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Google\Auth\HttpHandler\HttpHandlerFactory;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\NotificationController;

class IncidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:reported,accepted,responding'],
            'incident_type' => ['nullable', 'integer', 'exists:incident_types,id'],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = $validated['status'] ?? '';
        $incidentType = $validated['incident_type'] ?? '';

        $incident = Incident::with(['incidentType', 'location', 'reporter', 'latestStatusLogs'])
        ->whereHas('latestStatusLogs', function($query) {
            $query->whereIn('status', ['reported', 'accepted', 'responding']);
        });

        if ($search !== ''){
            $incident->where('reference_code', 'like', '%' . $search . '%');
        }

        if ($status !== ''){
            $incident->whereHas('latestStatusLogs', function($query) use ($status) {
                $query->where('status', $status);
            });
        }

        if ($incidentType !== ''){
            $incident->where('incident_type_id', $incidentType);
        }

        $incidents = $incident->latest()->latest('id')->paginate(7)->withQueryString();

        return response()->json([
            'success' => true,
            'incidents' => $incidents,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IncidentRequest $request)
    {
        $ip = 'user:' . $request->ip();

        DB::beginTransaction();

        if (!$request->validated()){
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $request->errors(),
            ]);
        }

        $imagePath = null;

        try{

            $reporter = Reporter::create([
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'reporter_type' => $request->input('reporter_type'),
                'contact_number' => $request->input('contact_number'),
            ]);

            if ($request->hasFile('photo')) {
                $imagePath = $request->file('photo')->store('incident_images', 'public');
            } 
            
            $incident = Incident::create([
                'incident_type_id' => $request->input('incident_type'),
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
                'user_id' => null,
                'status' => 'reported',
            ]);

            // Every responder receives their own unread notification for this new report.
            $responders = User::where('role', 'responder')->get();

            foreach ($responders as $responder){
                Notification::create([
                    'user_id' => $responder->id,
                    'incident_id' => $incident->id,
                    'is_read' => false,
                ]);
            }

            DB::commit();

        }catch (\Exception $e){

            DB::rollBack();

            if ($imagePath){
                Storage::disk('public')->delete($imagePath);
            }

            return response()->json([
                'success' => false,
                'message' => 'Incident reporting failed.',
                'error' => $e->getMessage(),
            ]);
        }

        // The incident is already saved. A failed push must not roll it back.
        try{
            $this->sendIncidentPush($incident);
        }catch (\Throwable $e){
            Log::warning('Firebase push could not be sent.', ['incident_id' => $incident->id]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Incident reported successfully.',
            'redirect' => '/',          
        ]);

    }

    private function sendIncidentPush(Incident $incident)
    {
        $devices = FcmDevice::whereHas('user', function($query){
            $query->where('role', 'responder');
        })->get();

        if ($devices->isEmpty()){
            return;
        }

        $projectId = config('services.firebase.project_id');
        $credentialsPath = config('services.firebase.credentials');

        if (!$projectId || !$credentialsPath || !is_file($credentialsPath)){
            Log::warning('Firebase push is not configured. Add the service-account credentials on the server.');
            return;
        }

        // Google creates the access token; reuse it until shortly before expiry.
        $cacheKey = 'firebase_access_token_' . sha1($credentialsPath);
        $accessToken = Cache::remember($cacheKey, now()->addMinutes(50), function() use ($credentialsPath){
            $credentials = new ServiceAccountCredentials(
                'https://www.googleapis.com/auth/firebase.messaging',
                $credentialsPath
            );

            $client = new Client(['timeout' => 10, 'connect_timeout' => 5]);
            $token = $credentials->fetchAuthToken(HttpHandlerFactory::build($client));

            if (empty($token['access_token'])){
                throw new \RuntimeException('Firebase authentication failed.');
            }

            return $token['access_token'];
        });

        $incident->loadMissing(['incidentType', 'location']);
        $type = $incident->incidentType?->name ?? 'Incident';
        $location = $incident->location?->name ?? 'a pinned location';
        $url = route('responder.incident-details', $incident->id);

        foreach ($devices as $device){
            try{
                $message = [
                    // register()/onRegistered() provides a Firebase Installation ID.
                    'fid' => $device->registration_id,
                    'notification' => [
                        'title' => 'New incident reported',
                        'body' => $type . ' at ' . $location . ' (' . $incident->reference_code . ').',
                    ],
                    'data' => [
                        'incident_id' => (string) $incident->id,
                        'user_id' => (string) $device->user_id,
                        'url' => route('responder.incident-details', $incident->id, false),
                    ],
                    'webpush' => [
                        'headers' => ['TTL' => '300'],
                        'notification' => ['tag' => 'incident-' . $incident->id],
                    ],
                ];

                // FCM click links require HTTPS; the worker also handles local links.
                if (str_starts_with($url, 'https://')){
                    $message['webpush']['fcm_options'] = ['link' => $url];
                }

                $response = Http::withToken($accessToken)->acceptJson()
                    ->connectTimeout(3)->timeout(8)
                    ->post('https://fcm.googleapis.com/v1/projects/' . $projectId . '/messages:send', [
                        'message' => $message,
                    ]);

                if ($response->successful()){
                    continue;
                }

                // Remove only confirmed stale registrations, not configuration failures.
                $errorDetails = $response->json('error.details') ?? [];
                foreach ($errorDetails as $detail){
                    if (($detail['errorCode'] ?? '') === 'UNREGISTERED'){
                        $device->delete();
                    }
                }

                if ($response->status() === 401){
                    Cache::forget($cacheKey);
                }

                Log::warning('Firebase rejected an incident push.', [
                    'incident_id' => $incident->id,
                    'device_id' => $device->id,
                    'status' => $response->status(),
                ]);
            }catch (\Throwable $e){
                // Continue sending to the remaining responders if one request fails.
                Log::warning('Firebase device delivery failed.', [
                    'incident_id' => $incident->id,
                    'device_id' => $device->id,
                ]);
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $incident = Incident::with(['incidentType', 'location', 'reporter', 'latestStatusLogs', 'statusLogs' => function($query) {
            $query->with('user')->orderBy('created_at')->orderBy('id');
        }])->findOrFail($id);

        if (in_array($incident->latestStatusLogs?->status, ['resolved', 'cancelled', 'invalid'])){
            return redirect()->route('responder.incident-history-details', ['id' => $incident->id]);
        }

        return view('responder.incident-details', compact('incident'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:accepted,responding,resolved,cancelled,invalid'],
        ]);

        return DB::transaction(function() use ($validated, $id) {
            // Take a write lock before reading the status, including when using SQLite.
            // This also records when the incident was last handled.
            Incident::where('id', $id)->update(['updated_at' => now()]);
            $incident = Incident::findOrFail($id);
            $latestStatus = $incident->latestStatusLogs;
            $currentStatus = $latestStatus?->status;
            $newStatus = $validated['status'];

            $allowedChanges = [
                'reported' => ['accepted', 'cancelled', 'invalid'],
                'accepted' => ['responding'],
                'responding' => ['resolved'],
            ];

            if (!in_array($newStatus, $allowedChanges[$currentStatus] ?? [])){
                abort(409, 'This status change is no longer available. Refresh the incident and try again.');
            }

            if (in_array($currentStatus, ['accepted', 'responding']) && $latestStatus->user_id != Auth::id()){
                abort(403, 'Only the responder handling this incident can continue its response.');
            }

            IncidentStatusLog::create([
                'incident_id' => $incident->id,
                'user_id' => Auth::id(),
                'status' => $newStatus,
            ]);

            $redirect = route('responder.incident-details', ['id' => $incident->id]);

            if (in_array($newStatus, ['resolved', 'cancelled', 'invalid'])){
                $redirect = route('responder.incident-history-details', ['id' => $incident->id]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Incident marked as ' . $newStatus . '.',
                'redirect' => $redirect,
            ]);
        }, 3);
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
        $reported = Incident::whereHas('latestStatusLogs', function($query) {
            $query->where('status', 'reported');
        })->count();
        $accepted = Incident::whereHas('latestStatusLogs', function($query) {
            $query->where('status', 'accepted');
        })->count();
        $responding = Incident::whereHas('latestStatusLogs', function($query) {
            $query->where('status', 'responding');
        })->count();
        $resolved = Incident::whereHas('latestStatusLogs', function($query) {
            $query->where('status', 'resolved');
        })->count();
        $latestIncidents = Incident::with(['incidentType', 'location'])->latest()->limit(5)->get();
        $notificationController = new NotificationController();
        $notification = $notificationController->countUnread();

        return compact('reported', 'accepted', 'responding', 'resolved', 'latestIncidents', 'notification');
    }

    public function incidentHistory(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:resolved,cancelled,invalid'],
            'incident_type' => ['nullable', 'integer', 'exists:incident_types,id'],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = $validated['status'] ?? '';
        $incidentType = $validated['incident_type'] ?? '';

        $incident = Incident::with(['incidentType', 'location', 'reporter', 'latestStatusLogs'])
        ->whereHas('latestStatusLogs', function($query) {
            $query->whereIn('status', ['resolved', 'cancelled', 'invalid']);
        });

        if ($search !== ''){
            $incident->where('reference_code', 'like', '%' . $search . '%');
        }

        if ($status !== ''){
            $incident->whereHas('latestStatusLogs', function($query) use ($status) {
                $query->where('status', $status);
            });
        }

        if ($incidentType !== ''){
            $incident->where('incident_type_id', $incidentType);
        }

        $incidents = $incident->latest()->latest('id')
        ->paginate(7)->withQueryString();

        if ($request->expectsJson()){
            return response()->json([
                'success' => true,
                'incidents' => $incidents,
            ]);
        }

        return view('responder.incident-history', compact('incidents'));
    }

    public function historyDetails($id)
    {
        $incident = Incident::with(['incidentType', 'location', 'reporter', 'latestStatusLogs.user', 'statusLogs' => function($query) {
            $query->with('user')->orderBy('created_at')->orderBy('id');
        }])
        ->whereHas('latestStatusLogs', function($query) {
            $query->whereIn('status', ['resolved', 'cancelled', 'invalid']);
        })
        ->findOrFail($id);

        return view('responder.incident-history-details', compact('incident'));
    }
}
