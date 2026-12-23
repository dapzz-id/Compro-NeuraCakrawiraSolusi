<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        if ($request->ajax() || $request->wantsJson()) {
            $term = $request->input('term', $q);
            $results = User::query()
                ->when($term, fn($query) => $query->where('name', 'like', "%$term%")->orWhere('email', 'like', "%$term%"))
                ->limit(8)
                ->get(['id', 'name', 'email'])
                ->map(fn($u) => [
                    'label' => $u->name,
                    'sub'   => $u->email,
                    'value' => $u->name,
                ]);
            return response()->json($results);
        }

        $users = User::query()
            ->when($q, fn($query) => $query->where('name','like',"%$q%")->orWhere('email','like',"%$q%"))
            ->orderBy('created_at','desc')
            ->paginate(10)
            ->withQueryString();
        return view('admin.users.index', compact('users', 'q'));
    }

    public function show(User $user)
    {
        $services = $user->services()->orderByPivot('created_at', 'desc')->paginate(10, ['*'], 'services_page')->withQueryString();
        $transactions = $user->transactions()->latest()->paginate(10, ['*'], 'transactions_page')->withQueryString();
        return view('admin.users.show', compact('user', 'services', 'transactions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:client,superadmin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->role === 'superadmin') {
            return back()->with('error', __('Cannot modify superadmin account.'));
        }
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', __('User status updated.'));
    }
}
