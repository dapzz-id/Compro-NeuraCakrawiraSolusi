<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        if ($request->ajax() || $request->wantsJson()) {
            $term = $request->query('term', $q);
            $results = Notification::with('user')
                ->when($term, function ($query) use ($term) {
                    $query->where('title', 'like', "%{$term}%")
                          ->orWhere('message', 'like', "%{$term}%")
                          ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$term}%"));
                })
                ->limit(8)
                ->get()
                ->map(fn($n) => [
                    'label' => $n->title,
                    'sub'   => $n->user->name ?? __('All Users'),
                    'value' => $n->title,
                ]);
            return response()->json($results);
        }

        $query = Notification::with('user')->orderBy('created_at', 'desc');
        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('message', 'like', "%{$q}%")
                    ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$q}%"));
            });
        }
        $notifications = $query->paginate(10)->withQueryString();
        $users = User::orderBy('name')->get();
        return view('admin.notifications.index', compact('notifications', 'users', 'q'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|string|in:info,success,warning,error',
            'target' => 'required|string|in:all,specific',
            'user_id' => 'required_if:target,specific|nullable|exists:users,id',
        ]);

        if ($request->target === 'all') {
            $users = User::all();
            foreach ($users as $user) {
                Notification::create([
                    'id' => Str::uuid(),
                    'user_id' => $user->id,
                    'title' => $request->title,
                    'message' => $request->message,
                    'type' => $request->type,
                    'read' => false,
                ]);
                // TODO: Broadcast event for real-time
            }
            return back()->with('success', __('Notification sent to all users.'));
        } else {
            Notification::create([
                'id' => Str::uuid(),
                'user_id' => $request->user_id,
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
                'read' => false,
            ]);
            // TODO: Broadcast event for real-time
            
            return back()->with('success', __('Notification sent to specific user.'));
        }
    }
}
