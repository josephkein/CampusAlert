<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\FcmDevice;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index(Request $request){
        $validated = $request->validate([
            'filter' => ['nullable', 'in:all,unread,read'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $filter = $validated['filter'] ?? 'all';
        $notification = Notification::with(['incident.incidentType', 'incident.location', 'incident.latestStatusLogs'])
            ->where('user_id', Auth::id());

        if ($filter === 'unread'){
            $notification->where('is_read', false);
        }

        if ($filter === 'read'){
            $notification->where('is_read', true);
        }

        $notifications = $notification->latest()->latest('id')->paginate(7)->withQueryString();

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $this->countUnread(),
        ]);
    }

    public function countUnread(){
        return Notification::where('user_id', Auth::id())->where('is_read', false)->count();
    }

    public function unreadCount(){
        return response()->json([
            'success' => true,
            'user_id' => Auth::id(),
            'unread_count' => $this->countUnread(),
        ]);
    }

    public function markAsRead($id){
        $notif = Notification::where('user_id', Auth::id())->findOrFail($id);

        if (!$notif->is_read){
            DB::beginTransaction();

            try{
                // Only log the request that actually changes the unread notification.
                $updated = Notification::where('id', $notif->id)
                    ->where('user_id', Auth::id())->where('is_read', false)
                    ->update(['is_read' => true]);

                if ($updated > 0){
                    ActivityLog::create([
                        'user_id' => Auth::id(),
                        'action' => 'Notification Read',
                        'description' => 'Marked notification #' . $notif->id . ' as read.',
                    ]);
                }

                DB::commit();
            }
            catch (\Exception $e){
                DB::rollBack();
                report($e);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to mark notification as read.',
                ], 500);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
            'unread_count' => $this->countUnread(),
        ]);
    }
    public function markAllRead(){
        DB::beginTransaction();

        try{
            $updated = Notification::where('user_id', Auth::id())->where('is_read', false)
                ->update(['is_read' => true]);

            if ($updated > 0){
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'Notifications Read',
                    'description' => 'Marked all unread notifications as read (' . $updated . ' total).',
                ]);
            }

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to mark all notifications as read.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.',
            'updated' => $updated,
        ]);
    }

    public function delete($id){
        $notif = Notification::where('user_id', Auth::id())->findOrFail($id);

        DB::beginTransaction();

        try{
            $notif->delete();

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'Notification Deleted',
                'description' => 'Deleted notification #' . $notif->id . '.',
            ]);

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete notification.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted.',
            'unread_count' => $this->countUnread(),
        ]);
    }

    public function registerDevice(Request $request)
    {
        $validated = $request->validate([
            'registration_id' => ['required', 'string', 'max:255'],
        ]);

        DB::beginTransaction();

        try{
            $device = FcmDevice::updateOrCreate(
                ['registration_id' => $validated['registration_id']],
                ['user_id' => Auth::id()]
            );

            // Registration refreshes on every page, so skip unchanged registrations.
            if ($device->wasRecentlyCreated || $device->wasChanged('user_id')){
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'Push Enabled',
                    'description' => 'Registered this browser for incident push notifications.',
                ]);
            }

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to register browser.',
            ], 500);
        }

        // Remember this browser so logout removes only its registration.
        $request->session()->put('fcm_registration_id', $validated['registration_id']);

        return response()->json([
            'success' => true,
            'message' => 'Browser registered for notifications.',
        ]);
    }

    public function removeDevice(Request $request)
    {
        $validated = $request->validate([
            'registration_id' => ['required', 'string', 'max:255'],
        ]);

        DB::beginTransaction();

        try{
            $removed = FcmDevice::where('user_id', Auth::id())
                ->where('registration_id', $validated['registration_id'])
                ->delete();

            if ($removed > 0){
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action' => 'Push Disabled',
                    'description' => 'Removed this browser registration for incident push notifications.',
                ]);
            }

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to remove browser registration.',
            ], 500);
        }

        if ($request->session()->get('fcm_registration_id') === $validated['registration_id']){
            $request->session()->forget('fcm_registration_id');
        }

        return response()->json([
            'success' => true,
            'message' => 'Browser registration removed.',
        ]);
    }
}
