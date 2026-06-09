<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Diagnostic;
use App\Models\Expert;
use App\Models\Role;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\DiagnosticAgentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Main database seeder with demo accounts and sample data.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $adminRole = Role::where('slug', 'admin')->first();
        $expertRole = Role::where('slug', 'expert')->first();
        $clientRole = Role::where('slug', 'client')->first();

        // Admin account
        User::updateOrCreate(
            ['email' => 'admin@autodiag.ma'],
            [
                'role_id' => $adminRole->id,
                'name' => 'System Administrator',
                'phone' => '+212600000001',
                'password' => Hash::make('password'),
            ]
        );

        // Expert accounts
        $expertsData = [
            ['name' => 'Youssef Benali', 'email' => 'youssef.expert@autodiag.ma', 'specialty' => 'Engine & Electronics', 'years' => 12],
            ['name' => 'Sara El Amrani', 'email' => 'sara.expert@autodiag.ma', 'specialty' => 'Brakes & Suspension', 'years' => 8],
        ];

        foreach ($expertsData as $index => $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'role_id' => $expertRole->id,
                    'name' => $data['name'],
                    'phone' => '+21260000000'.($index + 2),
                    'password' => Hash::make('password'),
                ]
            );

            Expert::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'specialty' => $data['specialty'],
                    'years_experience' => $data['years'],
                    'is_active' => true,
                ]
            );
        }

        // Client accounts
        $clientsData = [
            ['name' => 'Ahmed Karim', 'email' => 'ahmed.client@autodiag.ma'],
            ['name' => 'Fatima Zahra', 'email' => 'fatima.client@autodiag.ma'],
        ];

        foreach ($clientsData as $index => $data) {
            $client = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'role_id' => $clientRole->id,
                    'name' => $data['name'],
                    'phone' => '+21261000000'.($index + 1),
                    'password' => Hash::make('password'),
                ]
            );

            $vehicle = Vehicle::updateOrCreate(
                ['user_id' => $client->id, 'license_plate' => '12345-'.chr(65 + $index).'-6'],
                [
                    'brand' => $index === 0 ? 'Renault' : 'Peugeot',
                    'model' => $index === 0 ? 'Clio' : '308',
                    'year' => 2018 + $index,
                ]
            );

            $expert = Expert::first();

            Appointment::updateOrCreate(
                [
                    'user_id' => $client->id,
                    'vehicle_id' => $vehicle->id,
                    'preferred_date' => now()->addDays(3 + $index)->toDateString(),
                ],
                [
                    'expert_id' => $expert?->id,
                    'problem_description' => $index === 0
                        ? 'Engine makes knocking noise when accelerating, especially in cold weather.'
                        : 'Brake pedal feels soft and squealing noise when stopping.',
                    'status' => $index === 0 ? 'pending' : 'confirmed',
                    'scheduled_at' => $index === 1 ? now()->addDays(5) : null,
                ]
            );

            // Sample AI diagnostic for first client
            if ($index === 0) {
                $diagnostic = Diagnostic::updateOrCreate(
                    ['user_id' => $client->id, 'title' => 'Engine knocking diagnostic'],
                    [
                        'vehicle_id' => $vehicle->id,
                        'symptom_summary' => 'Knocking on acceleration, cold start',
                        'status' => 'active',
                    ]
                );

                $agent = app(DiagnosticAgentService::class);
                if ($diagnostic->chatMessages()->count() === 0) {
                    $agent->startSession($diagnostic);
                    $agent->processUserMessage($diagnostic, 'My engine knocks when I accelerate and the check engine light is on sometimes.');
                }
            }
        }
    }
}
