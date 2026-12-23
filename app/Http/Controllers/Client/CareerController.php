<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;

class CareerController extends Controller
{
    public function index()
    {
        $applications = JobApplication::with('career')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('client.careers.index', compact('applications'));
    }
}
