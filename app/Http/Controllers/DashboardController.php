<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Main dashboard - redirects based on role
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isKader()) {
            return redirect()->route('kader.dashboard');
        } elseif ($user->isParent()) {
            return redirect()->route('parent.dashboard');
        }

        return redirect('/');
    }

    /**
     * Kader dashboard showing stats and alerts
     */
    public function kaderDashboard()
    {
        $user = Auth::user();

        if (!$user->posyandu) {
            return redirect('/dashboard')->with('error', 'Anda belum terdaftar di Posyandu');
        }

        // Get stats for this posyandu
        $totalChildren = $user->posyandu->children()->count();
        $attendanceThisMonth = $user->posyandu->attendanceRecords()
            ->whereMonth('attendance_date', now()->month)
            ->count();

        // Get active alerts (top 5)
        $alerts = \App\Models\Alert::whereHas('child', function ($query) use ($user) {
            $query->where('posyandu_id', $user->posyandu_id);
        })
            ->where('status', 'active')
            ->with(['child.user'])
            ->latest()
            ->take(5)
            ->get();

        return view('kader.dashboard', compact('totalChildren', 'attendanceThisMonth', 'alerts'));
    }

    /**
     * Parent dashboard with child statistics
     */
    public function parentDashboard()
    {
        $user = Auth::user();

        // Get all children of this parent
        $children = $user->children()
            ->with([
                'growthRecords' => function ($query) {
                    $query->latest('measurement_date')->limit(1);
                },
                'posyandu'
            ])
            ->get();

        // Get active alerts for parent's children
        $alerts = \App\Models\Alert::whereIn('child_id', $children->pluck('id'))
            ->where('status', 'active')
            ->with('child')
            ->latest()
            ->take(5)
            ->get();

        // Calculate stats
        $totalChildren = $children->count();
        $activeAlerts = $alerts->count();
        $totalPoints = $user->points()->sum('amount') ?? 0;

        // Get latest growth records
        $latestGrowthRecords = [];
        foreach ($children as $child) {
            if ($child->growthRecords->isNotEmpty()) {
                $latestGrowthRecords[] = [
                    'child' => $child,
                    'record' => $child->growthRecords->first()
                ];
            }
        }

        return view('parent.dashboard', compact(
            'children',
            'alerts',
            'totalChildren',
            'activeAlerts',
            'totalPoints',
            'latestGrowthRecords'
        ));
    }
}
