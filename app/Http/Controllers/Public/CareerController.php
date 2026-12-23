<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\JobApplication;
use App\Models\JobApplicationAnswer;
use App\Repositories\CareerRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CareerController extends Controller
{
    protected $careerRepo;

    public function __construct(CareerRepository $careerRepo)
    {
        $this->careerRepo = $careerRepo;
    }

    public function index()
    {
        $careers = $this->careerRepo->getActive();
        $selected = $careers->first();
        return view('careers.index', compact('careers', 'selected'));
    }

    public function show(Career $career)
    {
        abort_if(!$career->is_active, 404);
        $career->load('questions');
        return view('careers.show', compact('career'));
    }

    public function apply(Request $request, Career $career)
    {
        abort_if(!$career->is_active, 404);

        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('status', __('Please login to submit your application.'))
                ->with('intended', route('careers.show', $career->id));
        }

        $career->load('questions');

        $rules = [
            'full_name'    => 'required|string|max:255',
            'npwp'         => 'nullable|string|max:30',
            'blood_type'   => 'required|in:A,B,AB,O,A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address'      => 'required|string|max:1000',
            'phone'        => 'required|string|max:20',
            'email'        => 'required|email|max:255',
            'cv'           => 'required|file|mimes:pdf,doc,docx|max:5120',
            'cover_letter' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ];

        foreach ($career->questions as $q) {
            $rules['question_' . $q->id] = $q->is_required ? 'required|string|max:2000' : 'nullable|string|max:2000';
        }

        $validated = $request->validate($rules);

        $cvPath = $request->file('cv')->store('applications/cv', 'public');
        $coverLetterPath = null;
        if ($request->hasFile('cover_letter')) {
            $coverLetterPath = $request->file('cover_letter')->store('applications/cover_letters', 'public');
        }

        $application = JobApplication::create([
            'career_id'         => $career->id,
            'user_id'           => Auth::id(),
            'full_name'         => $validated['full_name'],
            'npwp'              => $validated['npwp'] ?? null,
            'blood_type'        => $validated['blood_type'],
            'address'           => $validated['address'],
            'phone'             => $validated['phone'],
            'email'             => $validated['email'],
            'cv_path'           => $cvPath,
            'cover_letter_path' => $coverLetterPath,
            'status'            => 'pending',
        ]);

        foreach ($career->questions as $q) {
            $answer = $request->input('question_' . $q->id);
            if ($answer) {
                JobApplicationAnswer::create([
                    'job_application_id' => $application->id,
                    'career_question_id' => $q->id,
                    'answer'             => $answer,
                ]);
            }
        }

        return redirect()->route('client.careers.index')
            ->with('success', __('Your application has been submitted successfully. We will contact you soon.'));
    }
}
