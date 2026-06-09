<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Expert;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Expert/technician professional registration.
 */
class ExpertRegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register-expert');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', 'min:8'],
            'specialty' => ['required', 'string', 'max:255'],
            'years_experience' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $expertRole = Role::where('slug', 'expert')->firstOrFail();

        $user = DB::transaction(function () use ($validated, $expertRole) {
            $user = User::create([
                'role_id' => $expertRole->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
            ]);

            Expert::create([
                'user_id' => $user->id,
                'specialty' => $validated['specialty'],
                'years_experience' => $validated['years_experience'],
                'is_active' => true,
            ]);

            return $user;
        });

        Auth::login($user);

        return redirect()->route('expert.dashboard')
            ->with('success', 'Expert account created successfully. Welcome aboard!');
    }
}
