<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
  public function index()
  {
    $notifications = Notification::where('utilisateur_id', session('user_id'))
      ->latest()
      ->get();

    $unreadCount = $notifications->whereNull('lu_at')->count();

    // Mark all as read when viewing
    Notification::where('utilisateur_id', session('user_id'))
      ->whereNull('lu_at')
      ->update(['lu_at' => now()]);

    return view('employee.notifications.index', compact('notifications', 'unreadCount'));
  }

  public function markRead(Notification $notification)
  {
    if ($notification->utilisateur_id == session('user_id')) {
      $notification->update(['lu_at' => now()]);
    }
    return back();
  }

  public function markAllRead()
  {
    Notification::where('utilisateur_id', session('user_id'))
      ->whereNull('lu_at')
      ->update(['lu_at' => now()]);
    return back()->with('success', 'All notifications marked as read!');
  }
}
