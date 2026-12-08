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
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Validation\Rule;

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
            'assignment' => ['nullable', 'in:mine,unassigned'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = $validated['status'] ?? '';
        $incidentType = $validated['incident_type'] ?? '';
        $assignment = $validated['assignment'] ?? '';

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

        if ($assignment === 'mine'){
            $incident->whereHas('latestStatusLogs', function ($query) {
                $query->whereIn('status', ['accepted', 'responding'])
                    ->where('user_id', Auth::id());
            });
        }

        if ($assignment === 'unassigned'){
            $incident->whereHas('latestStatusLogs', function ($query) {
                $query->where('status', 'reported');
            });
        }

        $incidents = $incident->latest()->latest('id')->paginate(7)->withQueryString();
        
        if ($request->expectsJson()){
            return response()->json([
                'success' => true,
                'incidents' => $incidents,
            ]);
        }
        return view('responder.active-incidents');
    }

    public function allIncidents(Request $request){
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:reported,accepted,responding,resolved,cancelled,invalid'],
            'incident_type' => ['nullable', 'integer', 'exists:incident_types,id'],
            'from_date' => ['nullable', 'date_format:Y-m-d'],
            'to_date' => ['nullable', 'date_format:Y-m-d'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($request->filled('from_date') && $request->filled('to_date')){
            $request->validate(['to_date' => ['after_or_equal:from_date']]);
        }

        $incident = Incident::with(['incidentType', 'latestStatusLogs', 'location', 'reporter']);
        
        if ($request->has('search') && !empty($request->input('search'))) {
            $search = $request->input('search');
            $incident->where('reference_code', 'like', '%' . $search . '%');
        }

        if ($request->has('status') && !empty($request->input('status'))) {
            $status = $request->input('status');
            $incident->whereHas('latestStatusLogs', function($query) use ($status) {
                $query->where('status', $status);
            });
        }

        if ($request->has('incident_type') && !empty($request->input('incident_type'))) {
            $incidentType = $request->input('incident_type');
            $incident->where('incident_type_id', $incidentType);
        }

        if ($request->has('from_date') && !empty($request->input('from_date'))) {
            $fromDate = $request->input('from_date');
            $incident->whereDate('created_at', '>=', $fromDate);

        }

        if ($request->has('to_date') && !empty($request->input('to_date'))) {
            $toDate = $request->input('to_date');
            $incident->whereDate('created_at', '<=', $toDate);
        }

        $incidents = $incident->latest()->paginate(7)->withQueryString();
        

        if ($request->expectsJson()){
            return response()->json([
                'success' => true,
                'incidents' => $incidents,
            ]);
        }

        return view('admin.all-incidents');
    }

    public function adminIncidentDetails($id)
    {
        $incident = Incident::with(['incidentType', 'location', 'reporter', 'latestStatusLogs.user', 'statusLogs' => function($query) {
            $query->with('user')->orderBy('created_at')->orderBy('id');
        }])->findOrFail($id);

        $responders = User::where('role', 'responder')
            ->where('id', '!=', $incident->latestStatusLogs?->user_id ?? 0)
            ->orderBy('first_name')->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name']);

        return view('admin.incident-details', compact('incident', 'responders'));
    }

    public function reassign(Request $request, $id)
    {
        $validated = $request->validate([
            'responder_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'responder')],
            'reason' => ['required', 'string', 'max:140'],
            'status_log_id' => ['required', 'integer'],
        ]);

        DB::beginTransaction();

        try{
            // Status updates use the same write lock, so only one change happens at a time.
            Incident::where('id', $id)->update(['updated_at' => now()]);
            $incident = Incident::findOrFail($id);
            $latestStatus = $incident->latestStatusLogs;

            if (!in_array($latestStatus?->status, ['accepted', 'responding'])){
                abort(409, 'Only accepted or responding incidents can be reassigned.');
            }

            if ($latestStatus->id != $validated['status_log_id']){
                abort(409, 'This incident has changed. Refresh the page before reassigning it.');
            }

            if ($latestStatus->user_id == $validated['responder_id']){
                abort(409, 'Choose a different responder.');
            }

            $responder = User::where('role', 'responder')->findOrFail($validated['responder_id']);

            // Keep the old logs and the current status; the newest log becomes the owner.
            IncidentStatusLog::create([
                'incident_id' => $incident->id,
                'user_id' => $responder->id,
                'status' => $latestStatus->status,
            ]);

            // IDs keep this description within the existing 255-character column.
            $previousResponder = $latestStatus->user_id ?? 'not recorded';
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Reassigned Incident',
                'description' => 'Reassigned ' . $incident->reference_code . ' from #' . $previousResponder .
                    ' to #' . $responder->id . '. Reason: ' . trim($validated['reason']),
            ]);

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();

            if ($e instanceof ModelNotFoundException || $e instanceof HttpException){
                throw $e;
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to reassign incident. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Incident reassigned successfully.',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IncidentRequest $request)
    {
        // IncidentRequest has already validated the report before this method runs.
        $imagePath = null;

        DB::beginTransaction();

        try{

            $reporter = Reporter::create([
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'reporter_type' => $request->input('reporter_type'),
                'contact_number' => $request->input('contact_number'),
            ]);

            if ($request->hasFile('photo')) {
                $imagePath = $request->file('photo')->store('incident_images', 'public');

                if ($imagePath === false) {
                    throw new \RuntimeException('Unable to save the incident photo.');
                }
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

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Submitted Incident',
                'description' => 'A public reporter submitted an incident.',
            ]);

            DB::commit();

        }catch (\Exception $e){

            DB::rollBack();

            if ($imagePath){
                Storage::disk('public')->delete($imagePath);
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Incident reporting failed. Please try again.',
            ], 500);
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
            'reference_code' => $incident->reference_code,
            'tracking_url' => route('tracking', $incident->reference_code),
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

        DB::beginTransaction();

        try{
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

            $actions = [
                'accepted' => 'Incident Accepted',
                'responding' => 'Response Started',
                'resolved' => 'Incident Resolved',
                'cancelled' => 'Incident Cancelled',
                'invalid' => 'Incident Invalidated',
            ];

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $actions[$newStatus],
                'description' => 'Marked incident ' . $incident->reference_code . ' as ' . $newStatus . '.',
            ]);

            $redirect = route('responder.incident-details', ['id' => $incident->id]);

            if (in_array($newStatus, ['resolved', 'cancelled', 'invalid'])){
                $redirect = route('responder.incident-history-details', ['id' => $incident->id]);
            }

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();

            // Keep missing incidents and rejected status changes as 404, 403, or 409 responses.
            if ($e instanceof ModelNotFoundException || $e instanceof HttpException){
                throw $e;
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update incident status.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Incident marked as ' . $newStatus . '.',
            'redirect' => $redirect,
        ]);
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
        $incident = Incident::with(['incidentType', 'location', 'latestStatusLogs', 'statusLogs' => function ($query) {
            $query->orderBy('id');
        }])->where('reference_code', $reference_code)->firstOrFail();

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
        
        $latestIncidents = Incident::with(['incidentType', 'location', 'latestStatusLogs'])->latest()->latest('id')->limit(5)->get();
        $notificationController = new NotificationController();
        $notification = $notificationController->countUnread();

        return compact('reported', 'accepted', 'responding', 'resolved', 'latestIncidents', 'notification');
    }

    public function adminDashboard(){
        $total = Incident::count();
        $responders = User::where('role', 'responder')->count();
        $typeCount = IncidentType::count();
        $locationCount = Location::count();
        $statusCounts = [];

        // Count the latest status only, so a resolved report is not counted as active.
        foreach (['reported', 'accepted', 'responding', 'resolved', 'cancelled', 'invalid'] as $status){
            $statusCounts[$status] = Incident::whereHas('latestStatusLogs', function ($query) use ($status) {
                $query->where('status', $status);
            })->count();
        }

        $active = $statusCounts['reported'] + $statusCounts['accepted'] + $statusCounts['responding'];
        $resolved = $statusCounts['resolved'];
        $resolvedPercentage = 0;

        if ($total > 0){
            $resolvedPercentage = round($resolved / $total * 100, 1);
        }

        $unrecorded = $total - array_sum($statusCounts);

        if ($unrecorded > 0){
            $statusCounts['unrecorded'] = $unrecorded;
        }

        $statusColors = [
            'reported' => '#ed8c69',
            'accepted' => '#e2b45b',
            'responding' => '#7888ba',
            'resolved' => '#78a37a',
            'cancelled' => '#b3b8c6',
            'invalid' => '#c77b84',
            'unrecorded' => '#8c93aa',
        ];

        $today = now('Asia/Manila');
        $startDate = $today->copy()->subDays(6)->startOfDay();
        $chartLabels = [];
        $chartCounts = [];

        for ($day = 0; $day < 7; $day++){
            $date = $startDate->copy()->addDays($day);

            // Manila midnight is converted to UTC to match stored timestamps.
            $from = $date->copy()->timezone('UTC');
            $to = $date->copy()->addDay()->timezone('UTC');
            $count = Incident::where('created_at', '>=', $from)
                ->where('created_at', '<', $to)->count();

            $chartLabels[] = $date->format('d M');
            $chartCounts[] = $count;
        }

        $chartData = [
            'labels' => $chartLabels,
            'counts' => $chartCounts,
        ];
        $weeklyTotal = array_sum($chartCounts);
        $dailyAverage = round($weeklyTotal / 7, 1);

        $recentIncidents = Incident::with(['incidentType', 'location', 'latestStatusLogs'])
            ->latest()->latest('id')->limit(5)->get();
        $recentActivities = ActivityLog::with('user')->latest()->latest('id')->limit(5)->get();

        return compact('total', 'active', 'resolved', 'responders', 'typeCount', 'locationCount',
            'statusCounts', 'statusColors', 'resolvedPercentage', 'today', 'startDate', 'chartData',
            'weeklyTotal', 'dailyAverage', 'recentIncidents', 'recentActivities');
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
