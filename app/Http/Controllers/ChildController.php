<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChildController extends Controller
{
    /**
     * Display a listing of children (for current user or posyandu)
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isParent()) {
            $children = $user->children()->with(['posyandu', 'growthRecords'])->get();
            return view('children.index', compact('children'));
        }

        // Kader sees all children in their posyandu with sorting and pagination
        if ($user->isKader() && $user->posyandu) {
            $query = $user->posyandu->children()->with(['user', 'growthRecords', 'immunizationRecords']);

            // Handle Search
            if ($search = request('search')) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nik', 'like', "%{$search}%");
                });
            }

            // Handle Sorting
            $sortBy = request('sort_by', 'created_at');
            $order = request('order', 'desc');

            if (in_array($sortBy, ['name', 'date_of_birth', 'gender'])) {
                $query->orderBy($sortBy, $order);
            } else {
                $query->orderBy('created_at', 'desc'); // Default fallback
            }

            // Handle Pagination
            $perPage = request('per_page', 10);
            
            // Kader needs full paginated list for the table
            $children = $query->paginate($perPage)->appends(request()->query());

            return view('children.index', compact('children'));
        }

        return redirect('/dashboard');
    }

    /**
     * Show the form for creating a new child
     */
    public function create()
    {
        $posyandus = Posyandu::all();
        $parents = User::where('role', 'ortu')->orderBy('name')->get();
        return view('children.create', compact('posyandus', 'parents'));
    }

    /**
     * Store a newly created child
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'max:16'],
            'date_of_birth' => ['required', 'date'],
            'place_of_birth' => ['nullable', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'birth_weight' => ['nullable', 'numeric', 'min:0'],
            'birth_length' => ['nullable', 'numeric', 'min:0'],
            'birth_head_circumference' => ['nullable', 'numeric', 'min:0'],
            'blood_type' => ['nullable', 'string', 'in:A,B,AB,O'],
            'posyandu_id' => ['nullable', 'exists:posyandus,id'],
            'user_id' => ['nullable', 'exists:users,id'],
        ]);

        $user = Auth::user();

        // Set user_id and posyandu_id based on role
        if ($user->isParent()) {
            $validated['user_id'] = $user->id;
        } else {
            $validated['user_id'] = $request->input('user_id');
        }
        
        $validated['posyandu_id'] = $validated['posyandu_id'] ?? $user->posyandu_id;

        $child = Child::create($validated);

        return redirect()->route('children.show', $child)
            ->with('success', 'Data anak berhasil ditambahkan!');
    }

    /**
     * Display the specified child
     */
    public function show(Child $child)
    {
        $child->load(['growthRecords', 'immunizationRecords', 'posyandu', 'user']);

        // Prepare data for Growth Charts
        $growthRecords = $child->growthRecords->sortBy('measurement_date');
        
        $chartLabels = [];
        $weightData = [];
        $heightData = [];

        foreach ($growthRecords as $record) {
            // Calculate age in months at the time of measurement
            $ageInMonths = $child->date_of_birth->diffInMonths($record->measurement_date);
            
            $chartLabels[] = "{$ageInMonths} Bln";
            $weightData[] = $record->weight;
            $heightData[] = $record->height;
        }

        return view('children.show', compact('child', 'chartLabels', 'weightData', 'heightData'));
    }

    /**
     * Show the form for editing
     */
    public function edit(Child $child)
    {
        $posyandus = Posyandu::all();
        $parents = User::where('role', 'ortu')->orderBy('name')->get();
        return view('children.edit', compact('child', 'posyandus', 'parents'));
    }

    /**
     * Update the specified child
     */
    public function update(Request $request, Child $child)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'max:16'],
            'date_of_birth' => ['required', 'date'],
            'place_of_birth' => ['nullable', 'string', 'max:255'],
            'gender' => ['required', 'in:L,P'],
            'birth_weight' => ['nullable', 'numeric', 'min:0'],
            'birth_length' => ['nullable', 'numeric', 'min:0'],
            'birth_head_circumference' => ['nullable', 'numeric', 'min:0'],
            'blood_type' => ['nullable', 'string', 'in:A,B,AB,O'],
            'user_id' => ['nullable', 'exists:users,id'],
        ]);

        if (Auth::user()->isKader() || Auth::user()->isAdmin()) {
            // Allow changing parent association
            if ($request->has('user_id')) {
                $validated['user_id'] = $request->input('user_id');
            }
        }

        $child->update($validated);

        return redirect()->route('children.show', $child)
            ->with('success', 'Data anak berhasil diperbarui!');
    }

    /**
     * Kader-specific index
     */
    public function kaderIndex()
    {
        return $this->index();
    }

    /**
     * Parent-specific index
     */
    public function parentIndex()
    {
        return $this->index();
    }
}
