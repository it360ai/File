# GEMINI.md — IT360AI Mandatory Project Instructions

## Read This First

This repository is the official source of truth for **IT360AI**.

Before doing anything:

1. Read this file completely.
2. Read `TASK.md` completely.
3. Inspect the current repository structure.
4. Work only on the exact scope in `TASK.md`.
5. Never modify unrelated files.
6. Never continue to another phase unless `TASK.md` explicitly requests it.

## Project Identity

This is an existing production-oriented:

- Laravel 13 PHP application
- PHP 8.3+ project
- MySQL application
- Blade frontend
- Laravel Fortify authentication system
- Filament 5 administration panel
- Laravel Vite asset pipeline
- Centralized PHP language and phrase system

This is **not** a React, TypeScript, TSX, Firebase, Node.js, or standalone Vite project.

## Forbidden Actions

Never:

- Convert the application to React, TypeScript, TSX, Vue, Firebase, Node.js, or another framework.
- Create a separate SPA or frontend application.
- Create a root `src/` application or replace Blade.
- Create a new root `index.html`.
- Replace Laravel routing, authentication, migrations, Blade, Fortify, or Filament.
- Install Composer or npm packages without explicit approval.
- Modify `.env`.
- modify or rewrite existing migrations.
- Run migrations, seeders, destructive database commands, Composer commands, npm commands, or Artisan commands.
- Use Google AI Studio Preview as proof that Laravel works.
- Delete existing authentication, localization, tests, or security functionality.
- Hardcode user-facing Arabic or English phrases in PHP, Blade, JavaScript, Filament resources, notifications, validation messages, emails, or styles.
- Add fake statistics, fake reviews, fake customers, fake activity, or fake content.
- Make unrelated refactors.

Vite is only Laravel's existing frontend asset builder.

## Existing Foundation That Must Be Preserved

The project already includes:

- Laravel 13
- Fortify
- Two-factor authentication
- Passkey support
- Filament 5 panel at `/admin`
- Administrator access protection
- Arabic default locale
- English fallback locale
- Locale middleware
- User locale preference
- Locale switching
- RTL/LTR Blade layout foundation
- PHP translation files under `lang/ar` and `lang/en`
- Central JavaScript phrase bridge
- Localized error pages
- Automated authentication and localization tests

Do not remove or break these features.

## Phrase and Language Rules

IT360AI uses a centralized phrase system inspired by XenForo, adapted to this platform.

Mandatory:

- Arabic and English must remain fully supported.
- Arabic uses RTL and English uses LTR.
- Every visible system phrase must be loaded using translation keys.
- Arabic and English translation files must contain matching keys.
- Use dedicated organized files such as:
  - `lang/ar/admin.php`
  - `lang/en/admin.php`
  - `lang/ar/appearance.php`
  - `lang/en/appearance.php`
  - `lang/ar/users.php`
  - `lang/en/users.php`
  - `lang/ar/permissions.php`
  - `lang/en/permissions.php`
  - `lang/ar/pages.php`
  - `lang/en/pages.php`
- Database-managed content that administrators can edit must support localized Arabic and English values.
- JavaScript may receive only explicitly exported phrase keys.
- Never duplicate language or direction logic.

Correct:

```blade
{{ __('common.save') }}
```

```php
__('admin.users.title')
```

Incorrect:

```blade
<button>حفظ</button>
```

## Laravel File Rules

Treat:

- `.php` as Laravel PHP source.
- `.blade.php` as Blade templates.
- `lang/` as the centralized phrase system.
- `database/migrations/` as append-only.
- `app/Filament/` as Filament 5 administration code.
- `resources/css/` and `resources/js/` as Laravel Vite assets.

Follow the current Laravel 13 and Filament 5 conventions already used by the repository.

## Security Rules

- Enforce permissions server-side.
- Never rely only on hidden buttons or client-side checks.
- Validate and authorize every administration action.
- Protect system identifiers and privileged fields from unsafe mass assignment.
- Avoid open redirects.
- Keep CSRF protection.
- Do not expose secrets or technical exception details.
- Preserve account security, 2FA, Passkeys, and rate limits.
- Add safe foreign keys, indexes, rollback support, and constrained deletes.

## Required Workflow

For this task:

1. Inspect first.
2. Implement only `TASK.md`.
3. Create new migrations rather than altering old migrations.
4. Add focused automated tests.
5. Do not run commands.
6. At the end report:
   - exact files created
   - exact files modified
   - migrations created in order
   - routes and middleware added
   - authorization logic
   - translation files and keys
   - tests added
   - local commands required
   - unresolved risks or decisions
7. Stop and wait for approval.
