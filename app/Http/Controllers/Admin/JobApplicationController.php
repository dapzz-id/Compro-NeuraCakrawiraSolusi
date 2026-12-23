<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ApplicationApprovedMail;
use App\Models\Career;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Mail;

class JobApplicationController extends Controller
{
    public function index(Career $career)
    {
        $q = request('q');

        if (request()->ajax() || request()->wantsJson()) {
            $term = request('term', $q);
            $results = $career->applications()
                ->when($term, function ($query) use ($term) {
                    $query->where('full_name', 'like', "%{$term}%")
                          ->orWhere('email', 'like', "%{$term}%")
                          ->orWhere('phone', 'like', "%{$term}%");
                })
                ->limit(8)
                ->get(['id', 'full_name', 'email', 'phone'])
                ->map(fn($a) => [
                    'label' => $a->full_name,
                    'sub'   => $a->email,
                    'value' => $a->full_name,
                ]);
            return response()->json($results);
        }

        $query = $career->applications()->withCount('answers')->latest();
        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('full_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhere('blood_type', 'like', "%{$q}%")
                    ->orWhere('status', 'like', "%{$q}%");
            });
        }
        $applications = $query->paginate(10)->withQueryString();

        return view('admin.careers.applications', compact('career', 'applications', 'q'));
    }

    public function show(JobApplication $application)
    {
        $application->load(['career', 'answers.question']);
        return view('admin.careers.application-detail', compact('application'));
    }

    public function updateStatus(JobApplication $application)
    {
        $status = request()->validate([
            'status' => 'required|in:pending,reviewed,accepted,rejected',
        ])['status'];

        $previousStatus = $application->status;
        $application->update(['status' => $status]);

        // Send acceptance email only once (when transitioning TO accepted)
        if ($status === 'accepted' && $previousStatus !== 'accepted') {
            $application->load('career');
            Mail::to($application->email)->send(new ApplicationApprovedMail($application));
        }

        return back()->with('success', __('Application status updated.'));
    }
}
