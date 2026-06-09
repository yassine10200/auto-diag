<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin expert management.
 */
class ExpertController extends Controller
{
    public function index(): View
    {
        $experts = Expert::with('user')->latest()->paginate(15);

        return view('admin.experts.index', compact('experts'));
    }

    public function show(Expert $expert): View
    {
        $expert->load(['user', 'appointments.vehicle', 'appointments.user']);

        return view('admin.experts.show', compact('expert'));
    }

    public function toggleActive(Expert $expert): RedirectResponse
    {
        $expert->update(['is_active' => ! $expert->is_active]);

        return back()->with('success', 'Expert status updated.');
    }
}
