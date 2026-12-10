<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with('utilisateur')
            ->where('utilisateur_id', session('user_id'))
            ->latest()
            ->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.notifications.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'utilisateur_id' => 'required|exists:users,id',
            'type'           => 'required|string|max:100',
            'titre'          => 'required|string|max:255',
            'message'        => 'required|string',
            'canal'          => 'required|in:app,email,sms',
        ]);

        Notification::create($request->only(
            'utilisateur_id',
            'type',
            'titre',
            'message',
            'canal'
        ));

        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification sent successfully!');
    }

    public function markRead(Notification $notification)
    {
        $notification->markAsRead();
        return back()->with('success', 'Notification marked as read!');
    }

    public function markAllRead()
    {
        Notification::where('utilisateur_id', session('user_id'))
            ->whereNull('lu_at')
            ->update(['lu_at' => now()]);
        return back()->with('success', 'All notifications marked as read!');
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();
        return back()->with('success', 'Notification deleted!');
    }
}
