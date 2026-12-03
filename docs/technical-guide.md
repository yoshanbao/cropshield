# CropShield technical guide

[Documentation index](README.md) · [Local setup](../README.md#setup-from-a-fresh-clone)

## From a photo to a saved case

1. The [crop form](../resources/views/cases/create.blade.php) collects the crop, location label, date, symptoms, and photo. [Routes](../routes/web.php) direct the submission to the [screening controller](../app/Http/Controllers/ScreeningController.php).
2. The [draft service](../app/Services/DraftService.php) saves the draft in MySQL. The [photo service](../app/Services/PhotoService.php) stores uploaded files under `storage/app/private/crop-photos/`. MySQL stores the file reference in `photos`.
3. The [screening service](../app/Services/ScreeningService.php) sends live photos and symptoms to Gemini from the server. A suggested condition must match an enabled, eligible disease entry for the selected crop. Demo samples use a simulated result.
4. The matching entry in `conditions` supplies the management guidance, prevention advice, and source link. [Starter references](../database/data/conditions.json) cover corn common rust and eggplant Cercospora leaf spot. If guidance is unavailable, the user can still save an observation for monitoring.
5. The [case controller](../app/Http/Controllers/CaseController.php) saves the original observation and case together. The [follow-up controller](../app/Http/Controllers/ObservationController.php) adds new dated observations under the same case ID. Previously saved cases for other crops remain readable by authorized users through their saved links.

## Access checks

The [role middleware](../app/Http/Middleware/EnsureRole.php) restricts role-specific routes. The [case policy](../app/Policies/CropCasePolicy.php) checks permissions for individual cases. The [photo controller](../app/Http/Controllers/PhotoController.php) checks access before serving uploaded images.

## Coding style from the Blade components lesson

The interface uses anonymous components in `resources/views/components/`, matching the lesson's props, bound props, slots, attribute merging, `old()`, and field-level `@error` pattern. CSS and the small photo-preview helpers load through `@vite`.

```blade
<x-layout :title="$title">
    @forelse ($cases as $case)
        <x-case-card :case="$case" />
    @empty
        <p class="text-stone-500">No matching cases yet.</p>
    @endforelse
</x-layout>
```

- `layout.blade.php`: `@props`, the shared page shell, `{{ $slot }}`, navigation, flash alerts, and Vite assets.
- `input-field.blade.php`: label, input/textarea, `old($name, $value)`, help text, `$attributes->merge()`, and `@error($name)`.
- `select-field.blade.php`, `button.blade.php`, `alert.blade.php`, `case-card.blade.php`, and `guidance.blade.php`: reusable interface pieces.
- Mutations use named routes and POST forms with `@csrf`. Editing forms include `@method('PATCH')` or `@method('PUT')`; draft deletion uses `@method('DELETE')`.

## Existing-project migration

Laravel now replaces the previous Next.js application at the project root. The local conversion uses `cropshield_laravel`, leaving the previous database unchanged. Current accounts, monitoring cases, observations, private photo bytes, assignments, guidance, and drafts were imported. Existing real-user bcrypt digests were preserved with PHP-compatible prefixes. Earlier FARMER/EXPERT roles import as workers; owner/admin roles retain their corresponding access. Old verification tables remain only in the original database.

For a separate installation that already has the old database, set the private `LEGACY_DATABASE_URL`, run Laravel migrations, then:

```bash
php artisan cropshield:import-nextjs --dry-run
php artisan cropshield:import-nextjs
php artisan db:seed
```

The import refuses to use the same source and target database. It copies records without modifying the source and does not overwrite existing target records. It is optional; fresh-clone demonstrations need only migrations and seeding. Local source/settings backups are ignored by Git, and the previous public version remains in Git history.

## Security and public repository

Passwords are hashed; session IDs regenerate at login; logout invalidates the session and regenerates the CSRF token. Laravel's CSRF middleware remains enabled. Server middleware rechecks active access, policies scope records, and private image routes check authorization. Uploads accept bounded JPEG/PNG/WebP images; new photos are resized and re-encoded before private storage.

Photos live in `storage/app/private/`, outside the public document root. Keep real user records, uploaded farm photos, private environment settings, and database exports outside the repository. The public [environment template](../.env.example) contains placeholders.

Use `public/` as the web server document root. Public hosting requires `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, secure session cookies, and private deployment credentials. The published demo accounts are not available in production.

## Verification

```bash
php artisan test
vendor/bin/pint --test
composer validate
npm run build
```
