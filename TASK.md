# TASK.md — IT360AI Core Platform, Appearance, Accounts, Groups, Permissions and Pages

## Goal

Transform the existing technical foundation into the first real, professional version of the IT360AI platform.

Implement only the scope defined here. Do not add tools, subscriptions, billing, payment gateways, usage limits, APIs, or unrelated features.

The result must provide:

1. A real modern public website design.
2. A complete administration appearance section similar in concept to XenForo's appearance management, but designed specifically for IT360AI.
3. Localized administration UI.
4. User accounts and account dashboard.
5. Primary and secondary user groups.
6. A fine-grained permission system.
7. Strict separation between administration users and normal user-dashboard users.
8. Manageable localized pages.
9. Professional header, footer, navigation, admin panel, and user dashboard.

---

# A. Global Design and Visual Direction

Create a polished, modern, production-quality visual system.

Requirements:

- Fully responsive desktop, tablet, and mobile layout.
- Correct RTL Arabic and LTR English rendering.
- Light and dark appearance support.
- Professional typography, spacing, cards, forms, buttons, alerts, empty states, tables, and navigation.
- Accessible focus states, labels, keyboard navigation, and semantic markup.
- No external stock images.
- No fake statistics, testimonials, activity, clients, reviews, or unsupported claims.
- Use CSS logical properties.
- Avoid duplicate RTL stylesheets.
- Keep the public frontend Blade-based.
- Do not create React, Vue, or a SPA.
- Do not hardcode visible phrases.
- Do not copy XenForo visually. Reuse only the organizational concept of centralized appearance, users, groups, and permissions.

Create a coherent IT360AI visual identity suitable for a premium tools platform.

---

# B. Appearance Management System

Create a dedicated administration navigation group named through translation phrases as:

- Arabic meaning: المظهر
- English meaning: Appearance

Do not hardcode these labels.

The Appearance section must centrally manage the public website presentation.

## Required Appearance Areas

### 1. General Branding

Administrators must be able to manage:

- Site name
- Short site description
- Logo for light appearance
- Logo for dark appearance
- Favicon
- Primary brand color
- Secondary/accent color
- Default appearance: light, dark, or system
- Container width
- Border radius level
- Optional footer copyright text per language

Store uploaded assets using Laravel storage safely.

### 2. Header

Administrators must be able to control:

- Header enabled state
- Sticky header state
- Logo visibility
- Primary navigation visibility
- Account actions visibility
- Language switcher visibility
- Appearance switcher visibility

Build a real responsive header.

The language switcher must use a modern language/globe icon and a clear Arabic/English selector. Replace the current primitive language conversion control.

### 3. Footer

Administrators must be able to control:

- Footer enabled state
- Footer description in Arabic and English
- Footer navigation columns
- Social links
- Copyright text
- Visibility of language and appearance controls

Build a professional responsive footer.

### 4. Public Navigation

Create manageable public navigation items with:

- Localized title
- Route type or safe internal URL
- Optional icon name
- Parent item for hierarchy
- Sort order
- Enabled state
- Guest visibility
- Logged-in-user visibility
- Permission requirement when applicable

Prevent unsafe external redirects. External URLs may only be supported when explicitly marked and validated.

### 5. Homepage Appearance and Sections

Create manageable homepage sections such as:

- Hero
- Introductory platform description
- Tools placeholder
- Account call-to-action
- Selected page/content section

Each section must support:

- Enabled state
- Sort order
- Localized title
- Localized description
- Optional action label and safe destination
- Appearance settings required for that section

Do not add fake content.

### 6. Architecture

Use clean models, migrations, services, settings resolution, caching where safe, and Filament resources/pages.

Do not scatter database queries throughout Blade templates.

Provide a centralized appearance/settings service that supplies validated frontend settings with safe defaults.

---

# C. Language and Phrase System Everywhere

Extend the existing language system to the entire platform.

Requirements:

- Administration panel uses the active administrator language.
- Filament custom labels, navigation, actions, notifications, validation, forms, tables, empty states, and dashboard widgets use phrase keys.
- Administration login and authenticated panel requests use the locale middleware safely.
- Add a language switcher to the administration panel top bar.
- Add the language switcher where appropriate on the administration login screen.
- Persist administrator locale to the existing user locale field.
- Update `dir` and language correctly for Filament and Livewire requests.
- Public website, user dashboard, admin panel, emails, pages, and errors must all use the same centralized language approach.
- Add matching Arabic and English phrase keys.
- Do not create a second conflicting locale system.

---

# D. User Account Foundation

Extend users safely using new migrations.

Required user fields or related profile data:

- Display name
- Unique username
- Avatar path, nullable
- Locale
- Timezone
- Account status
- Last login timestamp
- Primary user group
- Email verification state using Laravel's standard mechanism

Account statuses must include at least:

- active
- disabled
- pending

Use stable internal values and translated display labels.

Preserve Fortify, 2FA, Passkeys, password reset, and existing security behavior.

## Authentication Interface

Create professional localized Blade pages for:

- Login
- Registration
- Forgot password
- Reset password
- Email verification notice
- Password confirmation
- Two-factor challenge where applicable
- Passkey entry or management where supported by the existing Fortify setup

Do not invent unsupported Fortify routes. Integrate with the existing configuration correctly.

## User Profile

Normal users must be able to manage:

- Display name
- Username where permitted
- Avatar
- Locale
- Timezone
- Password
- 2FA
- Passkeys
- Active sessions where supported

Enforce validation, authorization, and safe file handling.

---

# E. User Groups

Implement a custom user-group system inspired by XenForo concepts.

## Required Behavior

- Every registered user has one primary group.
- A user may have multiple secondary groups.
- Groups have:
  - name phrase or localized name
  - internal key
  - description
  - priority
  - display styling configuration
  - enabled state
  - system-group flag
  - administration-group flag

Provide initial system groups through an idempotent seeder or explicit setup mechanism:

- guest
- registered
- premium
- moderator
- administrator
- super_admin

Do not assume all groups must be assigned immediately.

Protect system groups from unsafe deletion.

Guests are not database users, but the guest group must be usable as the permission baseline for unauthenticated visitors.

Create Filament management for:

- Groups
- Primary group assignment
- Secondary group assignment
- Group members
- Group priority and display style

---

# F. Permission System

Build a custom server-side permission system designed for IT360AI.

Do not install Spatie Permission, Filament Shield, or another permission package.

## Permission Structure

Permissions must have:

- category
- key
- translated title
- translated description
- value type

Supported value types:

- boolean
- integer
- string or enum only where explicitly required

Group permission states must support:

- inherit
- allow
- deny

Integer permissions must support an inherited/effective value appropriate for future limits.

Examples required in this phase:

- public.view_site
- account.access_dashboard
- account.edit_profile
- account.manage_security
- pages.view
- admin.access
- admin.view_dashboard
- admin.manage_appearance
- admin.manage_users
- admin.manage_groups
- admin.manage_permissions
- admin.manage_pages

## Permission Resolution

Create one centralized permission resolver.

It must:

- Resolve guest permissions.
- Combine primary and secondary groups.
- Respect explicit deny safely.
- Respect allow.
- Resolve inheritance predictably.
- Use group priority only where the documented resolution algorithm requires it.
- Cache effective permissions safely and invalidate cache when memberships or permissions change.
- Never perform authorization only in Blade.

Provide clear APIs such as:

```php
$user->hasPermission('admin.manage_users')
```

and an equivalent guest authorization path.

Integrate with Laravel Gates, middleware, policies, and Filament authorization where appropriate.

Add a professional Filament permission matrix grouped by permission category.

---

# G. Strict Admin and User Dashboard Separation

This is a mandatory product rule.

## Administration Users

A user with effective permission:

```text
admin.access
```

must:

- Access `/admin`.
- Use the administration panel.
- Be redirected to `/admin` after appropriate login.
- See a translated top-bar button linking to the public website.
- Not use or access the normal user dashboard.
- Receive a safe redirect to `/admin` when attempting to visit the normal user-dashboard route.

## Normal Users

A user without `admin.access` must:

- Never access `/admin`.
- Receive a localized 403 response or safe account redirect.
- Access the normal user dashboard only when `account.access_dashboard` is allowed.
- Be redirected to the user dashboard after login when permitted.

## Guests

Guests must:

- Access only public content allowed by guest permissions.
- Be redirected to login when authentication is required.

Do not base this separation only on `is_admin`.

Preserve `is_admin` temporarily only for backward compatibility or emergency bootstrap access, with a clear safe migration strategy. The effective permission system must become the main authorization source.

---

# H. Administration Panel

Upgrade the existing Filament 5 panel into a professional localized administration experience.

Requirements:

- Professional custom Filament theme using the existing asset pipeline.
- Responsive sidebar/top bar.
- Clear translated navigation groups.
- Dashboard overview with real database-based counts only.
- No fake charts or fake values.
- Quick links based on permissions.
- Public-site button in the top bar.
- Language selector in the top bar.
- Account menu.
- Light/dark/system appearance behavior.
- Localized empty states and notifications.
- Permission-protected resources and pages.

Required management areas:

- Dashboard
- Appearance
- Users
- User groups
- Permissions
- Pages
- Navigation
- System settings relevant to this phase

Do not expose Filament's information widget in a production-facing professional dashboard unless explicitly useful.

---

# I. Normal User Dashboard

Create a separate localized Blade-based user area, not a Filament panel.

Required initial pages:

- Dashboard overview
- Profile
- Security
- Language and appearance preferences
- Account status information

The dashboard must:

- Match the public website design.
- Use responsive account navigation.
- Use only real account data.
- Display no subscriptions, usage values, or tool history until those systems exist.
- Be inaccessible to administration users according to Section G.

---

# J. Localized Page Management

Create a page-management system.

Required page data:

- stable internal key
- status: draft or published
- localized title
- localized slug
- localized excerpt
- localized content
- optional SEO title
- optional SEO description
- template/layout option
- navigation visibility
- sort order
- publish timestamp
- creator/updater references

Requirements:

- Arabic and English localized values.
- Unique safe slugs per locale.
- Public routes that resolve the active locale without duplicate route definitions.
- Draft pages are never public.
- Page authorization respects permissions.
- Use safe HTML rendering and sanitization rules appropriate to the editor available in the current stack.
- Do not add an external editor package.
- Filament management must support both languages clearly.

Create initial required system pages only when no existing page exists:

- About
- Contact
- Privacy Policy
- Terms of Use

Do not fill them with invented legal claims. Use clearly identified administrator-editable placeholder content through translations or seed data.

---

# K. Routing and Redirects

Create clear named routes for:

- Public home
- Public localized pages
- Authentication
- User dashboard
- User profile and security
- Locale switching
- Appearance preference switching where required
- Administration panel

Keep one route architecture. Do not duplicate Arabic and English route files.

Prevent open redirects.

---

# L. Database and Migration Rules

- Create only new migrations.
- Do not modify previous migrations.
- Use foreign keys, indexes, unique constraints, and rollback support.
- Use transactions where multi-table writes require them.
- Use soft deletes only where restoration has real value.
- Protect system records.
- Avoid polymorphic complexity unless necessary.
- Do not run migrations or seeders.

---

# M. Automated Tests

Add focused tests covering at minimum:

## Localization

- Public, user, and administration interfaces use the correct locale and direction.
- Arabic and English custom phrase files have matching keys.
- Administration language switching persists to the user.
- No newly created Blade templates contain hardcoded visible Arabic or English phrases.

## Authentication and Separation

- Admin-capable users access `/admin`.
- Admin-capable users cannot use the normal user dashboard.
- Normal users cannot access `/admin`.
- Normal users access the user dashboard when allowed.
- Disabled users cannot authenticate or access protected areas.
- Redirects after login are role/permission appropriate.

## Groups and Permissions

- Primary and secondary memberships resolve correctly.
- Guest permissions resolve correctly.
- Deny, allow, and inherit behavior is correct.
- Permission cache invalidates after changes.
- Filament resources enforce permissions server-side.
- Protected actions cannot be reached directly through requests.

## Appearance

- Safe default appearance settings work without database records.
- Public header/footer render from settings.
- Invalid setting values are rejected.
- Navigation visibility respects guest/user/permission rules.
- Language and direction remain correct in both appearance modes.

## Pages

- Only published pages are public.
- Localized slugs resolve correctly.
- Draft pages return 404 or remain inaccessible.
- Administration page management is permission protected.

## Existing Tests

All existing authentication and localization tests must remain compatible.

Do not run the tests.

---

# N. Scope Exclusions

Do not implement now:

- Actual tools
- Tool catalog
- Subscriptions
- Billing
- Payment gateways
- Coupons
- Usage limits
- Credits
- API keys
- External cloud integrations
- Execution logs
- File-processing workers
- Teams or organizations
- Notifications unrelated to this phase

---

# O. Required Final Report

After implementation, report only:

1. Exact files created.
2. Exact files modified.
3. All migrations in execution order.
4. Models and relationships.
5. Group and permission resolution algorithm.
6. Routes and middleware.
7. Filament resources/pages/widgets created.
8. Public and user-dashboard views created.
9. Translation files created or modified.
10. Exact appearance options implemented.
11. Tests added.
12. Commands required locally.
13. Any item not completed exactly as requested.
14. Any security or compatibility concern.

Stop after the report. Do not continue to another phase.
