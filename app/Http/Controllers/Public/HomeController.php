<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::with('plans')
            ->orderBy('is_popular', 'desc')
            ->latest()
            ->limit(4)
            ->get();
            
        $logos = \App\Models\ClientLogo::where('is_active', true)->get();
        
        return view('welcome', compact('services', 'logos'));
    }
}
