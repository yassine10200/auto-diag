# Essouna Diag — Automobile Diagnostic Management Platform (PFE)

Full-stack web application for a car repair company built with **Laravel** and **MySQL**.

## Features

- **Client portal**: Register, book appointments, AI diagnostic chat, notifications
- **Expert portal**: Manage and confirm appointments
- **Admin panel**: Users, experts, appointments, AI reports, statistics
- **AI Diagnostic Agent**: Symptom analysis with repair difficulty and price estimates
- **Role-based access**: Admin, Expert, Client

## Requirements

- PHP 8.2+
- Composer
- MySQL (XAMPP)
- Apache (XAMPP) or `php artisan serve`

## Installation (XAMPP)

1. Place project in `C:\xampp\htdocs\yss_prj_pfe`
2. Create MySQL database:
   ```sql
   CREATE DATABASE yss_autodiag CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Configure `.env` (already set for XAMPP defaults):
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=yss_autodiag
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Run migrations and seeders:
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Access the app:
   - Apache: `http://localhost/yss_prj_pfe/public`
   - Artisan: `php artisan serve` → `http://127.0.0.1:8000`

## Demo Accounts

| Role   | Email                      | Password  |
|--------|----------------------------|-----------|
| Admin  | admin@autodiag.ma          | password  |
| Expert | youssef.expert@autodiag.ma | password  |
| Client | ahmed.client@autodiag.ma  | password  |

## Database Schema

- `roles` — admin, expert, client
- `users` — accounts with role_id
- `experts` — technician profiles
- `vehicles` — client cars
- `appointments` — service bookings
- `diagnostics` — AI chat sessions
- `chat_messages` — conversation history
- `repair_estimations` — AI-generated estimates
- `notifications` — appointment alerts

## Project Structure

```
app/
  Http/Controllers/   # Auth, Client, Expert, Admin
  Http/Middleware/    # EnsureRole
  Models/             # Eloquent models
  Services/           # DiagnosticAgentService
  Notifications/      # AppointmentStatusNotification
database/migrations/  # Schema
database/seeders/     # Demo data
resources/views/      # Blade templates
public/css/app.css    # Custom UI
routes/web.php        # All routes
```

## License

University PFE project — educational use.
