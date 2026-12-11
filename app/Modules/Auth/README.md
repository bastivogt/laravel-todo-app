# Auth module

This module provides registration, login, logout, profile editing and password
changing for Laravel 12 applications using Laravel's session authentication.
Password reset and email verification are not included.

## Installation

1. Copy the complete `app/Modules/Auth` directory into the same location in the
   target project.
2. Open `bootstrap/providers.php` and add the `AuthServiceProvider` import and
   array entry:

   ```php
   <?php

   use App\Modules\Auth\AuthServiceProvider;
   use App\Providers\AppServiceProvider;

   return [
       AppServiceProvider::class,
       AuthServiceProvider::class,
   ];
   ```

   Keep any other providers already present in the file.
3. Configure guest redirects in `bootstrap/app.php`:

   ```php
   ->withMiddleware(function (Middleware $middleware): void {
       $middleware->redirectGuestsTo(fn () => route('auth.show.login.form'));
   })
   ```

   Merge this into an existing middleware callback if the project already has
   one. The module registers its routes with the `web` middleware, including
   sessions and CSRF protection.
4. Run the target project's migrations. The module expects the standard
   `App\Models\User` Eloquent model and Laravel `users` table with `name`,
   `email`, and `password` fields, plus a working session configuration.
   The model must allow mass assignment of those fields. It does not create
   its own user or session tables.
5. Link to `route('auth.show.login.form')` and, for logged-in users,
   `route('auth.edit.profile')`. Logout is a POST to `route('auth.logout')`
   with a CSRF token. Ensure the target project has no conflicting `/auth/*`
   paths or `auth.*` route names.

No separate autoload registration is required for Laravel's standard `App\`
namespace. If application configuration or routes are cached, rebuild those
caches after installation or configuration changes.

## Configuration

The module works without an application configuration file. To override its
defaults, create `config/auth-module.php` with only the desired keys:

```php
return [
    'layout' => 'layouts.app',
    'redirect_after_auth' => '/dashboard',
    'home_url' => '/dashboard',
    'home_label' => 'Back to dashboard',
];
```

By default the module uses its own minimal layout and redirects to `/` after
login or registration. `home_url` and `home_label` control the back link on
the profile and password pages. A custom Blade layout must provide the `title`
and `content` sections and should display the `success` and `fail` session
messages. The forms use Bootstrap class names, but do not require Bootstrap.
