<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    /**
     * Display notification history or JSON list for dropdown.
     */
    public function index(Request $request): View|JsonResponse|RedirectResponse
    {
        $userId = auth()->id();

        // AJAX / JSON request from navbar dropdown
        if ($request->expectsJson() || $request->ajax()) {
            $totalUnread = Notification::where('user_id', $userId)
                ->where('read', false)
                ->count();

            $notifications = Notification::where('user_id', $userId)
                ->latest()
                ->limit(3)
                ->get();

            return response()->json([
                'notifications' => $notifications,
                'unread_count'  => $totalUnread,
            ]);
        }

        // Standard Web Browser Visit: Mark all unread notifications as read immediately!
        Notification::where('user_id', $userId)
            ->where('read', false)
            ->update(['read' => true]);

        $q = trim((string) $request->input('q', ''));
        $filter = $request->input('filter', 'all');

        $query = Notification::where('user_id', $userId)->latest();

        if ($q !== '') {
            $query->where(function ($sq) use ($q) {
                $sq->where('title', 'like', "%{$q}%")
                   ->orWhere('message', 'like', "%{$q}%");
            });
        }

        if ($filter === 'unread') {
            $query->where('read', false);
        } elseif ($filter === 'system') {
            $query->whereIn('type', ['info', 'warning']);
        } elseif ($filter === 'success') {
            $query->where('type', 'success');
        }

        $notifications = $query->paginate(10)->withQueryString();

        return view('client.notifications.index', compact('notifications', 'q', 'filter'));
    }

    /**
     * Mark single notification as read and redirect immediately to the target feature.
     */
    public function readAndRedirect(Notification $notification): RedirectResponse
    {
        if ($notification->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$notification->read) {
            $notification->update(['read' => true]);
        }

        return redirect()->to($notification->target_url);
    }

    /**
     * Mark single notification as read via AJAX.
     */
    public function markAsRead(Notification $notification): JsonResponse
    {
        if ($notification->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notification->update(['read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Mark all user notifications as read manually.
     */
    public function markAllAsRead(Request $request): RedirectResponse|JsonResponse
    {
        Notification::where('user_id', auth()->id())
            ->where('read', false)
            ->update(['read' => true]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', __('Semua notifikasi berhasil ditandai sebagai telah dibaca.'));
    }
}
