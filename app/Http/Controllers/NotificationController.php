<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\FcmDevice;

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
            $notif->is_read = true;
            $notif->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
            'unread_count' => $this->countUnread(),
        ]);
    }
    public function markAllRead(){
        $update = Notification::where('user_id', Auth::id())->where('is_read', false)->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.',
            'updated' => $update,
        ]);
    }

    public function delete($id){
        $notif = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notif->delete();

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

        FcmDevice::updateOrCreate(
            ['registration_id' => $validated['registration_id']],
            ['user_id' => Auth::id()]
        );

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

        FcmDevice::where('user_id', Auth::id())
            ->where('registration_id', $validated['registration_id'])
            ->delete();

        if ($request->session()->get('fcm_registration_id') === $validated['registration_id']){
            $request->session()->forget('fcm_registration_id');
        }

        return response()->json([
            'success' => true,
            'message' => 'Browser registration removed.',
        ]);
    }
}
