<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Vehicle;
use App\Notifications\AppointmentStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Client appointment booking and management.
 */
class AppointmentController extends Controller
{
    public function index(): View
    {
        $appointments = Auth::user()->appointments()
            ->with(['vehicle', 'expert.user'])
            ->latest()
            ->paginate(10);

        return view('client.appointments.index', compact('appointments'));
    }

    public function create(): View
    {
        $vehicles = Auth::user()->vehicles()->orderBy('brand')->get();

        return view('client.appointments.create', compact('vehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1980', 'max:'.(date('Y') + 1)],
            'license_plate' => ['nullable', 'string', 'max:20'],
            'problem_description' => ['required', 'string', 'min:10', 'max:2000'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $vehicle = Vehicle::create([
            'user_id' => Auth::id(),
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'year' => $validated['year'],
            'license_plate' => $validated['license_plate'] ?? null,
        ]);

        $appointment = Appointment::create([
            'user_id' => Auth::id(),
            'vehicle_id' => $vehicle->id,
            'problem_description' => $validated['problem_description'],
            'preferred_date' => $validated['preferred_date'],
            'status' => 'pending',
        ]);

        // Notify admins (users with admin role) - simplified: notify self for demo
        Auth::user()->notify(new AppointmentStatusNotification(
            $appointment,
            'Your appointment request has been submitted and is pending confirmation.'
        ));

        return redirect()->route('client.appointments.index')
            ->with('success', 'Appointment booked successfully. We will confirm shortly.');
    }

    public function show(Appointment $appointment): View
    {
        $this->authorizeAppointment($appointment);

        $appointment->load(['vehicle', 'expert.user']);

        return view('client.appointments.show', compact('appointment'));
    }

    protected function authorizeAppointment(Appointment $appointment): void
    {
        if ($appointment->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
