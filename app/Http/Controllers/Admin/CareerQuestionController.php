<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\CareerQuestion;
use Illuminate\Http\Request;

class CareerQuestionController extends Controller
{
    public function store(Request $request, Career $career)
    {
        $validated = $request->validate([
            'question'    => 'required|string|max:500',
            'is_required' => 'boolean',
        ]);

        $maxOrder = $career->questions()->max('sort_order') ?? 0;

        $career->questions()->create([
            'question'    => $validated['question'],
            'is_required' => $request->boolean('is_required', true),
            'sort_order'  => $maxOrder + 1,
        ]);

        return back()->with('success', __('Question added successfully.'));
    }

    public function destroy(CareerQuestion $question)
    {
        $question->delete();
        return back()->with('success', __('Question deleted.'));
    }
}
