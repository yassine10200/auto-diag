<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Client dashboard overview.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $appointments = $user->appointments()
            ->with(['vehicle', 'expert.user'])
            ->latest()
            ->take(5)
            ->get();

        $diagnostics = $user->diagnostics()
            ->with('repairEstimation')
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'appointments' => $user->appointments()->count(),
            'pending' => $user->appointments()->where('status', 'pending')->count(),
            'diagnostics' => $user->diagnostics()->count(),
            'vehicles' => $user->vehicles()->count(),
        ];

        return view('client.dashboard', compact('appointments', 'diagnostics', 'stats'));
    }
}
