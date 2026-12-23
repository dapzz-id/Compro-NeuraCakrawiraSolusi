<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Repositories\CareerRepository;
use App\Http\Requests\Admin\StoreCareerRequest;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    protected $careerRepo;

    public function __construct(CareerRepository $careerRepo)
    {
        $this->careerRepo = $careerRepo;
    }

    public function index(Request $request)
    {
        $q = $request->query('q');

        if ($request->ajax() || $request->wantsJson()) {
            $term = $request->query('term', $q);
            $results = Career::query()
                ->when($term, function ($query) use ($term) {
                    $query->where('title', 'like', "%{$term}%")
                          ->orWhere('type', 'like', "%{$term}%")
                          ->orWhere('location', 'like', "%{$term}%");
                })
                ->limit(8)
                ->get(['id', 'title', 'type', 'location'])
                ->map(fn($c) => [
                    'label' => $c->title,
                    'sub'   => "{$c->type} • {$c->location}",
                    'value' => $c->title,
                ]);
            return response()->json($results);
        }

        $query = Career::withCount('applications')->orderBy('created_at', 'desc');
        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('type', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%");
            });
        }
        $careers = $query->paginate(10)->withQueryString();

        return view('admin.careers.index', compact('careers', 'q'));
    }

    public function create()
    {
        return view('admin.careers.create');
    }

    public function store(StoreCareerRequest $request)
    {
        $this->careerRepo->create($request->validated());
        return redirect()->route('admin.careers.index')->with('success', __('Career created successfully.'));
    }

    public function edit(Career $career)
    {
        $career->load('questions');
        return view('admin.careers.edit', compact('career'));
    }

    public function update(Request $request, Career $career)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'type'        => 'required|string|max:50',
            'location'    => 'required|string|max:100',
            'description' => 'required|string',
            'requirements'=> 'nullable|string',
            'is_active'   => 'boolean',
            'salary_min'  => 'nullable|integer|min:0',
            'salary_max'  => 'nullable|integer|min:0|gte:salary_min',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $this->careerRepo->update($career, $validated);
        return redirect()->route('admin.careers.index')->with('success', __('Career updated successfully.'));
    }

    public function destroy(Career $career)
    {
        $this->careerRepo->delete($career);
        return redirect()->route('admin.careers.index')->with('success', __('Career deleted successfully.'));
    }
}
