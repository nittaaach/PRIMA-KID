<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\GrowthRecord;
use App\Services\GrowthStatusService;
use App\Services\AlertService;
use Illuminate\Http\Request;

class GrowthController extends Controller
{
    /**
     * Display growth records for a child
     */
    public function index(Child $child)
    {
        // Load relationships
        $child->load(['posyandu', 'user']);

        // Get growth records separately for proper eager loading
        $growthRecords = $child->growthRecords()
            ->orderBy('measurement_date', 'desc')
            ->get();

        // Prepare data for chart (in ascending order for timeline)
        $chartData = $child->growthRecords()
            ->orderBy('measurement_date', 'asc')
            ->get()
            ->map(function ($record) {
                return [
                    'date' => $record->measurement_date->format('Y-m-d'),
                    'weight' => (float) $record->weight,
                    'height' => (float) $record->height,
                ];
            });

        return view('growth.index', compact('child', 'growthRecords', 'chartData'));
    }

    /**
     * Store a new growth record
     */
    public function store(Request $request, Child $child)
    {
        $validated = $request->validate([
            'measurement_date' => ['required', 'date'],
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'height' => ['required', 'numeric', 'min:0', 'max:200'],
            'head_circumference' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'arm_circumference' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['child_id'] = $child->id;

        // Calculate status based on WHO standards (simplified)
        $ageInMonths = $child->date_of_birth->diffInMonths($validated['measurement_date']);
        $validated['status'] = GrowthStatusService::calculateStatus(
            $ageInMonths,
            $validated['weight'],
            $validated['height'],
            $child->gender
        );

        GrowthRecord::create($validated);

        // Check and generate alerts if needed
        AlertService::checkAndGenerateAlerts($child);

        return redirect()->route('growth.index', $child)
            ->with('success', 'Data pertumbuhan berhasil ditambahkan!');
    }
}
