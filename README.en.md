# Laravel Multi-tenant (no package)

Study project demonstrating a multi-tenant approach in Laravel without external packages. The goal is to keep the domain simple and show how to isolate data per tenant using global scopes, `tenant_id` columns, and switching the tenant context for the authenticated user.

## Overview
- **Stack:** PHP 8.4, Laravel 12.x, SQLite by default, Vite + TailwindCSS.
- **Authentication:** Laravel Breeze (routes `auth` + `verified`).
- **Queues/Jobs:** Laravel Queue (optional; see `Jobs/SendEmailInvitation.php`).
- **Objective:** Learn multi-tenant without a package, with clear scope rules and tenant switching.

## Multi‑tenant Approach
- **Data model:**
  - `tenants` table with an N:N relationship to `users` via `tenant_user` and pivot `is_owner`.
  - User has a `current_tenant_id` column to indicate the tenant in context.
  - Domain tables (`projects`, `tasks`) have a `tenant_id` column for isolation.
- **Global scope per tenant:** The trait [app/Traits/FilterByTenantId.php](app/Traits/FilterByTenantId.php) applies:
  - `creating`: automatically sets `tenant_id` based on `Auth::user()->current_tenant_id`.
  - `addGlobalScope`: filters all queries by the current `tenant_id`.
  - This ensures users only see/create data for the selected tenant.
- **Tenant switching:** [app/Http/Controllers/TenantController.php](app/Http/Controllers/TenantController.php) has `changeTenant($tenantID)` which validates the user belongs to the tenant and updates `current_tenant_id`, then redirects to the dashboard. Route: `GET /tenant/{tenantID}` inside the authenticated and verified group.
- **Permissions:** In [app/Providers/AppServiceProvider.php](app/Providers/AppServiceProvider.php) there is a `Gate` named `manage_users` that allows managing users only if the user is an `is_owner` of the current tenant.

## Key Routes
- `GET /` and `GET /dashboard` (authenticated/verified).
- `GET /tenant/{tenantID}`: switches the current tenant.
- `resource /projects` and `resource /tasks`: CRUD scoped by tenant.
- `GET /users` and `POST /users` (owners only; `can:manage_users`).
- `GET /invitation/{token}`: accept invitation (example flow with notifications/jobs).

See details in [routes/web.php](routes/web.php).

## Prerequisites
- PHP >= 8.2 with standard extensions.
- Composer.
- Node.js (for Vite/Tailwind).
- SQLite (default) or another database configured in `.env`.

## Installation and Run
1. Clone the repository
   
   ```bash
   git clone <your-fork-or-url>
   cd tenancy
   ```

2. Install dependencies and prepare the environment (shortcut script)

   ```bash
   composer run setup
   ```

   The script runs `composer install`, creates `.env` if needed, `key:generate`, migrations, `npm install` and `npm run build`.

3. SQLite database (Windows)

   If using local SQLite, ensure `database/database.sqlite` exists:

   ```powershell
   type NUL > database\database.sqlite
   php artisan migrate
   ```

4. Development with server, queue and Vite (script)

   ```bash
   composer run dev
   ```

   This starts: `php artisan serve`, `queue:listen` and `npm run dev` in parallel.

5. Manual alternative

   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan migrate --force
   npm install
   npm run dev # or npm run build
   php artisan serve
   ```

## How to Use (examples)
- **Create a user and authenticate** via Breeze using the standard routes (`/register`, `/login`).
- **Create a tenant and associate it to the user** (example via Tinker):

  ```bash
  php artisan tinker
  ```

  ```php
  use App\Models\Tenant;
  use App\Models\User;

  $user = User::first();
  $tenant = Tenant::create(['name' => 'Acme', 'subdomain' => 'acme']);
  $user->tenants()->attach($tenant->id, ['is_owner' => true]);
  $user->update(['current_tenant_id' => $tenant->id]);
  ```

- **Switch tenant**: visit `/tenant/{tenantID}` (e.g., `/tenant/1`).
- **Create projects and tasks**: use the `projects` and `tasks` routes. `tenant_id` will be set automatically and all listings/queries are filtered by the current tenant.
- **Manage users in the tenant**: available only for those with `manage_users` permission (owner of the current tenant).

## Related Structure
- Traits: [app/Traits/FilterByTenantId.php](app/Traits/FilterByTenantId.php), [app/Traits/FilterUserById.php](app/Traits/FilterUserById.php) (alternative example by `user_id`).
- Models: [app/Models/Tenant.php](app/Models/Tenant.php), [app/Models/Project.php](app/Models/Project.php), [app/Models/Task.php](app/Models/Task.php), [app/Models/User.php](app/Models/User.php).
- Permissions: [app/Providers/AppServiceProvider.php](app/Providers/AppServiceProvider.php).
- Routes: [routes/web.php](routes/web.php).

## Tests
- Run the suite:

  ```bash
  composer test
  ```

## Useful Scripts
- `composer run setup`: prepares the full environment.
- `composer run dev`: development with server, queue and Vite.
- `npm run dev` / `npm run build`: assets.

## Limitations and Considerations
- The `FilterByTenantId` trait uses `Auth::user()` in `boot()`. Ensure actions occur in an authenticated context; for background operations, adjust the context or handle missing users.
- This project focuses on column-based scoping (`tenant_id`) and does not cover subdomains or physical database isolation. It is a study base for further evolution.
