<?php

namespace App\Http\Controllers\Expert;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Notifications\AppointmentStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Expert appointment management.
 */
class AppointmentController extends Controller
{
    public function index(): View
    {
        $expert = Auth::user()->expert;

        $appointments = Appointment::with(['user', 'vehicle'])
            ->where(function ($q) use ($expert) {
                $q->where('expert_id', $expert->id)
                    ->orWhereNull('expert_id');
            })
            ->latest()
            ->paginate(15);

        return view('expert.appointments.index', compact('appointments'));
    }

    public function show(Appointment $appointment): View
    {
        $appointment->load(['user', 'vehicle', 'expert.user']);

        return view('expert.appointments.show', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
            'scheduled_at' => ['nullable', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $expert = Auth::user()->expert;

        $appointment->update([
            'expert_id' => $appointment->expert_id ?? $expert->id,
            'status' => $validated['status'],
            'scheduled_at' => $validated['scheduled_at'] ?? $appointment->scheduled_at,
            'admin_notes' => $validated['admin_notes'] ?? $appointment->admin_notes,
        ]);

        $message = match ($validated['status']) {
            'confirmed' => 'Your appointment has been confirmed by our expert.',
            'cancelled' => 'Your appointment has been cancelled.',
            'completed' => 'Your appointment has been marked as completed.',
            default => 'Your appointment status has been updated.',
        };

        $appointment->user->notify(new AppointmentStatusNotification($appointment, $message));

        return back()->with('success', 'Appointment updated successfully.');
    }
}
