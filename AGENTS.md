# AGENTS.md - Lifeline Application

This file contains guidelines for agentic coding agents working in this repository.

## Build, Lint & Test Commands

```bash
# Frontend
npm run build        # Build frontend assets
npm run dev          # Start Vite dev server

# Testing
php artisan test --compact                      # Run all tests
php artisan test --compact --filter=testName    # Run single test

# Code formatting (Pint)
vendor/bin/pint --dirty --format agent   # Format modified PHP files
vendor/bin/pint --format agent           # Format all PHP files

# Full project setup
composer run setup      # Install deps, generate key, migrate, npm install
composer run dev        # Run all dev services concurrently

# Artisan
php artisan route:list                    # List routes
php artisan config:show app.name          # Show config value
php artisan make:livewire CreatePost     # Create Livewire component
php artisan make:model User --pest        # Create model with Pest test
```

## Package Versions

- PHP: 8.4
- Laravel: 13
- Livewire: 4
- Laravel Boost: 2
- Pest: 4
- TailwindCSS: 4
- Mary UI: 2.8
- Spatie Media: 11
- Spatie Permissions: 7.2

## Skills Activation

Invoke these skills when working in their domain:

- `laravel-best-practices` - PHP/Laravel backend code, Eloquent queries, RBAC
- `livewire-development` - Livewire components, Mary UI, RBAC, localization
- `livewire-zero-requests` - Minimize server requests, use Alpine.js by default
- `pest-testing` - Writing/editing Pest tests
- `tailwindcss-development` - Tailwind styling in Blade templates

## Code Style Guidelines

### PHP
- Use PHP 8 constructor property promotion: `public function __construct(public Type $prop) {}`
- Use explicit return types and type hints: `function process(User $user): ?int`
- Use curly braces for all control structures, even single-line
- Use TitleCase for Enum keys: `ActiveStatus`, `Monthly`
- Use PHPDoc blocks for complex logic; avoid inline comments

### Naming Conventions
- Variables: `camelCase` - `$userName`, `$isActive`
- Methods: `camelCase` - `getUser()`, `processOrder()`
- Classes: `PascalCase` - `UserService`, `OrderController`
- Constants: `UPPER_SCASE` - `MAX_RETRY_COUNT`
- Database columns: `snake_case` - `created_at`, `user_id`

### Imports
- Use fully qualified class names within classes
- Group imports: built-in, third-party, application
- Sort alphabetically within groups

### Error Handling
- Use try-catch for operations that may fail
- Use `throw new \Exception()` for expected errors
- Use Laravel's exception handling: `report($e)` and custom render methods

### Blade Templates
- Use `{{ $variable }}` for escaping output
- Use `{!! $html !!}` only for trusted HTML
- Use `@forelse` for empty-handling loops
- Use `wire:key` in all `@foreach` loops

## Livewire Best Practices

### Minimize Server Requests (See livewire-zero-requests skill)

Default to Alpine.js for UI interactions:
- Toggles, modals, tabs → use `x-data` + `@click`
- Counter increment → use `#[Js]` attribute
- Use `wire:model` (deferred by default); avoid `.live` unless searching
- Use `wire:show` instead of `@if` for visibility toggles
- Use `@island` to isolate re-renders

### Component Creation
```bash
# Default: single-file component (SFC)
php artisan make:livewire create-post

# Multi-file component
php artisan make:livewire create-post --mfc

# Namespaced (creates subdirectory)
php artisan make:livewire Posts/CreatePost
```

### Authorization (Uses Spatie Permissions)
- Permissions follow `{action} {module}` pattern: `view users`, `edit posts`
- Core roles: `super-admin`, `admin`, `user`
- Use `@can('permission')` in Blade for UI protection
- Use `$this->authorize('permission')` in Livewire for server-side protection
- `super-admin` bypasses all permission checks

### Localization
- Use `__('text')` in PHP and `{{ __('text') }}` in Blade
- Use bound colon syntax for Mary UI: `:title="__('Dashboard')"`
- Store translations in `/lang/{locale}.json`

### Media Management (Uses Spatie Media Library)
- Models use `Spatie\MediaLibrary\InteractsWithMedia` trait
- Define collections in `registerMediaCollections()`
- Use `$model->addMedia($file)->toMediaCollection('name')`
- Use `$model->getFirstMediaUrl('name', 'thumb')` for retrieval
- Avoid direct file operations; use Spatie API for cloud compatibility

## Testing

- Create tests: `php artisan make:test --pest {name}` or `--unit`
- Run tests: `php artisan test --compact`
- Filter: `--filter=testName`
- Use Pest's `it()`, `expect()`, datasets
- Follow existing test conventions in `/tests/`

## Laravel Conventions

- Use Artisan commands: `php artisan make:model`, `php artisan make:controller`
- Prefer named routes with `route()` helper
- Use Eloquent API Resources for APIs
- Use `RefreshDatabase` trait for tests
- Prefer `whereHas` over raw queries for relationships

## MCP Tools (Prefer These)

- `database-query` - read-only SQL queries
- `database-schema` - inspect table structure
- `get-absolute-url` - resolve URLs
- `search-docs` - Laravel docs for installed packages
- `browser-logs` - frontend debugging

===

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application and its main Laravel ecosystems package & versions are below. You are an expert with them all. Ensure you abide by these specific packages & versions.

- php - 8.4
- laravel/framework (LARAVEL) - v13
- laravel/prompts (PROMPTS) - v0
- livewire/livewire (LIVEWIRE) - v4
- laravel/boost (BOOST) - v2
- laravel/mcp (MCP) - v0
- laravel/pail (PAIL) - v1
- laravel/pint (PINT) - v1
- pestphp/pest (PEST) - v4
- phpunit/phpunit (PHPUNIT) - v12
- tailwindcss (TAILWINDCSS) - v4

## Skills Activation

This project has domain-specific skills available. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

- `laravel-best-practices` — Apply this skill whenever writing, reviewing, or refactoring Laravel PHP code. This includes creating or modifying controllers, models, migrations, form requests, policies, jobs, scheduled commands, service classes, and Eloquent queries. Triggers for N+1 and query performance issues, caching strategies, authorization and security patterns, validation, error handling, queue and job configuration, route definitions, and architectural decisions. Also use for Laravel code reviews and refactoring existing Laravel code to follow best practices. Covers any task involving Laravel backend PHP code patterns.
- `livewire-development` — Use for any task or question involving Livewire. Activate if user mentions Livewire, wire: directives, or Livewire-specific concepts like wire:model, wire:click, wire:sort, or islands, invoke this skill. Covers building new components, debugging reactivity issues, real-time form validation, drag-and-drop, loading states, migrating from Livewire 3 to 4, converting component formats (SFC/MFC/class-based), and performance optimization. Do not use for non-Livewire reactive UI (React, Vue, Alpine-only, Inertia.js) or standard Laravel forms without Livewire.
- `pest-testing` — Use this skill for Pest PHP testing in Laravel projects only. Trigger whenever any test is being written, edited, fixed, or refactored — including fixing tests that broke after a code change, adding assertions, converting PHPUnit to Pest, adding datasets, and TDD workflows. Always activate when the user asks how to write something in Pest, mentions test files or directories (tests/Feature, tests/Unit, tests/Browser), or needs browser testing, smoke testing multiple pages for JS errors, or architecture tests. Covers: it()/expect() syntax, datasets, mocking, browser testing (visit/click/fill), smoke testing, arch(), Livewire component tests, RefreshDatabase, and all Pest 4 features. Do not use for factories, seeders, migrations, controllers, models, or non-test PHP code.
- `tailwindcss-development` — Always invoke when the user's message includes 'tailwind' in any form. Also invoke for: building responsive grid layouts (multi-column card grids, product grids), flex/grid page structures (dashboards with sidebars, fixed topbars, mobile-toggle navs), styling UI components (cards, tables, navbars, pricing sections, forms, inputs, badges), adding dark mode variants, fixing spacing or typography, and Tailwind v3/v4 work. The core use case: writing or fixing Tailwind utility classes in HTML templates (Blade, JSX, Vue). Skip for backend PHP logic, database queries, API routes, JavaScript with no HTML/CSS component, CSS file audits, build tool configuration, and vanilla CSS.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

## Replies

- Be concise in your explanations - focus on what's important rather than explaining obvious details.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Always use `search-docs` before making code changes. Do not skip this step. It returns version-specific docs based on installed packages automatically.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.
- To check environment variables, read the `.env` file directly.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

## Vite Error

- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

=== livewire/core rules ===

# Livewire

- Livewire allow to build dynamic, reactive interfaces in PHP without writing JavaScript.
- You can use Alpine.js for client-side interactions instead of JavaScript frameworks.
- Keep state server-side so the UI reflects it. Validate and authorize in actions as you would in HTTP requests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

## Pest

- This project uses Pest for testing. Create tests: `php artisan make:test --pest {name}`.
- Run tests: `php artisan test --compact` or filter: `php artisan test --compact --filter=testName`.
- Do NOT delete tests without approval.

</laravel-boost-guidelines>
