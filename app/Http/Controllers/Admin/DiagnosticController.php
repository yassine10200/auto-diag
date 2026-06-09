<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnostic;
use App\Models\RepairEstimation;
use Illuminate\View\View;

/**
 * Admin view of AI diagnostics and repair estimations.
 */
class DiagnosticController extends Controller
{
    public function index(): View
    {
        $diagnostics = Diagnostic::with(['user', 'vehicle', 'repairEstimation'])
            ->latest()
            ->paginate(15);

        return view('admin.diagnostics.index', compact('diagnostics'));
    }

    public function show(Diagnostic $diagnostic): View
    {
        $diagnostic->load(['user', 'vehicle', 'chatMessages', 'repairEstimation']);

        return view('admin.diagnostics.show', compact('diagnostic'));
    }

    public function estimations(): View
    {
        $estimations = RepairEstimation::with(['diagnostic.user', 'diagnostic.vehicle'])
            ->latest()
            ->paginate(15);

        return view('admin.estimations.index', compact('estimations'));
    }
}
