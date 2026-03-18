<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Alert;

class AlertController extends Controller
{
    /**
     * Display a listing of all active alerts for the Kader's Posyandu.
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user->posyandu) {
            return redirect()->route('dashboard')->with('error', 'Anda belum terdaftar di Posyandu');
        }

        // Get all active alerts for the posyandu
        $alerts = Alert::whereHas('child', function ($query) use ($user) {
            $query->where('posyandu_id', $user->posyandu_id);
        })
        ->where('status', 'active')
        ->with(['child.user'])
        ->latest()
        ->get();

        return view('kader.alerts.index', compact('alerts'));
    }
}
