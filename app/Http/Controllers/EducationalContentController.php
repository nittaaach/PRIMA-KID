<?php

namespace App\Http\Controllers;

use App\Models\EducationalContent;
use Illuminate\Http\Request;

class EducationalContentController extends Controller
{
    /**
     * Public index - Browse educational content
     */
    public function index(Request $request)
    {
        $query = EducationalContent::published();

        // Filter by category
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Filter by age group
        if ($request->filled('age_group')) {
            $query->byAgeGroup($request->age_group);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $contents = $query->latest('published_at')->paginate(12);
        $categories = EducationalContent::getCategories();
        $ageGroups = EducationalContent::getAgeGroups();

        return view('educational-content.index', compact('contents', 'categories', 'ageGroups'));
    }

    /**
     * Public show - View single content
     */
    public function show($slug)
    {
        $content = EducationalContent::where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Increment view count
        $content->incrementViews();

        // Get related content (same category, exclude current)
        $relatedContents = EducationalContent::published()
            ->byCategory($content->category)
            ->where('id', '!=', $content->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('educational-content.show', compact('content', 'relatedContents'));
    }
}
