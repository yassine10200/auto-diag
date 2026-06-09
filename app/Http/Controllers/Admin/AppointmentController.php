<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Expert;
use App\Notifications\AppointmentStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin appointment management.
 */
class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Appointment::with(['user', 'vehicle', 'expert.user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->latest()->paginate(15)->withQueryString();
        $experts = Expert::with('user')->where('is_active', true)->get();

        return view('admin.appointments.index', compact('appointments', 'experts'));
    }

    public function show(Appointment $appointment): View
    {
        $appointment->load(['user', 'vehicle', 'expert.user']);
        $experts = Expert::with('user')->where('is_active', true)->get();

        return view('admin.appointments.show', compact('appointment', 'experts'));
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
            'expert_id' => ['nullable', 'exists:experts,id'],
            'scheduled_at' => ['nullable', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $appointment->update($validated);

        $message = match ($validated['status']) {
            'confirmed' => 'Your appointment has been confirmed by AutoDiag.',
            'cancelled' => 'Your appointment has been cancelled.',
            'completed' => 'Your service appointment is completed. Thank you!',
            default => 'Your appointment has been updated.',
        };

        $appointment->user->notify(new AppointmentStatusNotification($appointment, $message));

        return back()->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Appointment deleted.');
    }
}
