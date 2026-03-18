<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use Illuminate\Http\Request;

class MealPlanController extends Controller
{
    /**
     * Display meal plans listing with filters
     */
    public function index(Request $request)
    {
        $query = MealPlan::query();

        // Filter by age group
        if ($request->filled('age_group')) {
            $query->byAgeGroup($request->age_group);
        }

        // Filter local ingredients only
        if ($request->boolean('local_only')) {
            $query->localOnly();
        }

        // Budget filter
        if ($request->filled('max_budget')) {
            $query->budgetUnder($request->max_budget);
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $mealPlans = $query->orderBy('age_group')->orderBy('name')->get();
        $ageGroups = MealPlan::getAgeGroups();

        // Group by age_group for display
        $grouped = $mealPlans->groupBy('age_group');

        return view('meal-plans.index', compact('mealPlans', 'ageGroups', 'grouped'));
    }

    /**
     * Display single meal plan detail
     */
    public function show(MealPlan $mealPlan)
    {
        // Get related meals (same age group, exclude current)
        $relatedMeals = MealPlan::byAgeGroup($mealPlan->age_group)
            ->where('id', '!=', $mealPlan->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('meal-plans.show', compact('mealPlan', 'relatedMeals'));
    }
}
