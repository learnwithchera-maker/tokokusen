<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Mark a single notification as read.
     */
    public function markRead(Request $request, UserNotification $notification): RedirectResponse
    {
        $user = $request->user();
        $allowed = ($notification->target_role === 'admin' && $user->isAdmin())
            || ($notification->user_id === $user->id);

        if (! $allowed) {
            abort(403);
        }

        $notification->update(['is_read' => true]);

        return back();
    }

    /**
     * Mark all notifications for the current user role as read.
     */
    public function markAllRead(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            UserNotification::query()
                ->where('target_role', 'admin')
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        UserNotification::query()
            ->where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
