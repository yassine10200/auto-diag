<?php

namespace App\Http\Controllers\Expert;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Expert dashboard overview.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $expert = Auth::user()->expert;

        $appointments = $expert->appointments()
            ->with(['user', 'vehicle'])
            ->latest()
            ->take(10)
            ->get();

        $stats = [
            'total' => $expert->appointments()->count(),
            'pending' => $expert->appointments()->where('status', 'pending')->count(),
            'confirmed' => $expert->appointments()->where('status', 'confirmed')->count(),
            'completed' => $expert->appointments()->where('status', 'completed')->count(),
        ];

        return view('expert.dashboard', compact('appointments', 'stats', 'expert'));
    }
}
