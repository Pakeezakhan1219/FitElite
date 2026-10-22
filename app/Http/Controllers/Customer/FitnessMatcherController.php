<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FitnessMatcherService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FitnessMatcherController extends Controller
{
    
    public function index(): View
    {
        return view('customers.fitness-matcher');
    }

    public function recommend(
        Request $request,
        FitnessMatcherService $fitnessMatcher
    ): View|RedirectResponse {
        $validated = $request->validate([
            'goal' => [
                'required',
                'in:fat_loss,muscle_gain,endurance,flexibility',
            ],
            'level' => [
                'required',
                'in:beginner,intermediate,advanced',
            ],
            'days_per_week' => [
                'required',
                'integer',
                'min:1',
                'max:7',
            ],
            'budget' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $result = $fitnessMatcher->getRecommendations([
            'goal' => $validated['goal'],
            'level' => $validated['level'],
            'days_per_week' => (int) $validated['days_per_week'],
            'budget' => $validated['budget'] ?? null,
        ]);

        return view('customers.fitness-matcher', [
            'result' => $result,
            'quiz' => $validated,
        ]);
    }
}


