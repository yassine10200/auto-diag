<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Diagnostic;
use App\Models\Expert;
use App\Models\RepairEstimation;
use App\Models\User;
use Illuminate\View\View;

/**
 * Admin statistics dashboard.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::whereHas('role', fn ($q) => $q->where('slug', 'client'))->count(),
            'experts' => Expert::count(),
            'appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'diagnostics' => Diagnostic::count(),
            'estimations' => RepairEstimation::count(),
        ];

        $recentAppointments = Appointment::with(['user', 'vehicle'])
            ->latest()
            ->take(8)
            ->get();

        $appointmentsByStatus = Appointment::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', compact('stats', 'recentAppointments', 'appointmentsByStatus'));
    }
}
