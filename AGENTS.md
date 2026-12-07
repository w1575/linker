# Linker

## Local development

- Use Laravel Sail from the repository root for PHP, Composer, Artisan, PHPUnit, and Pint. The app runs on the PHP 8.5 image defined in `docker/8.5`. The database service is PostgreSQL (`pgsql`).
- For a fresh checkout, copy `.env.example` to `.env` if it does not exist. Set `DB_CONNECTION=pgsql`, `DB_HOST=pgsql`, and `DB_PORT=5432`. Set `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` for the local Compose database. Keep local credentials in `.env`.
- If `vendor/bin/sail` is missing, install the locked dependencies with the repository's Docker image:

  ```sh
  WWWUSER="$(id -u)" WWWGROUP="$(id -g)" docker compose run --build --rm --no-deps laravel.test composer install
  ```

- Start the stack with `./vendor/bin/sail up -d`. Generate the application key on first setup with `./vendor/bin/sail artisan key:generate --no-interaction`, then run `./vendor/bin/sail artisan migrate --no-interaction`.
- Run targeted tests with `./vendor/bin/sail php vendor/bin/phpunit tests/Feature/LinkCrudTest.php` or replace the path with the test that covers the change. PHPUnit uses the dedicated PostgreSQL database `testing` configured in `phpunit.xml`. Compose creates it when initializing a new PostgreSQL volume. If it is missing from an existing volume, create the test database separately.
- Run Pint with `./vendor/bin/sail php vendor/bin/pint --dirty --format agent`. With uncommitted changes from other work, pass only the changed file paths to Pint and omit `--dirty`, which formats all dirty PHP files.
- Inspect the migration history with `./vendor/bin/sail artisan migrate:status --no-interaction`. Use a new migration to change a schema that has already been applied.

## Queues

- Sail uses Redis for queues (`QUEUE_CONNECTION=redis`, `REDIS_HOST=redis`). Apply these values to existing local `.env` files. The Redis service is available within the Compose network and stores its append-only log in the `sail-redis` volume.
- Run the local worker in a separate terminal with `./vendor/bin/sail artisan queue:work redis --no-interaction`. PHPUnit uses the synchronous queue driver by default. Use a separate queue for checks that require a real Redis worker.

## Web authentication and links

- The CRUD routes in `routes/api.php` use `App\Http\Controllers\LinkController` and Sanctum. Use the existing form requests, `LinkPolicy`, and `LinkResource` for validation, owner authorization, and serialization.
- Browser authentication uses the session-based `web` guard. The protected `/dashboard` uses Blade and `WebLinkController`. It shares the link form requests and `LinkPolicy` with the API.
- `users.id` and `links.id` are UUID primary keys. `links.user_id` is a UUID foreign key to `users.id`. Both CRUD entry points derive ownership from the authenticated user and leave `clicks_count` under server control.
- Create links through `Link::createFor()`. It generates an eight-character alphanumeric `short` code and retries on a unique constraint violation. The code is read-only in CRUD and remains unique across active and soft-deleted links.
- `sessions.user_id` and Sanctum's `personal_access_tokens.tokenable_id` are strings so they can store a user's UUID. Keep both compatible with `User` when changing authentication or key types.

## Seed data

- Use `DatabaseSeeder` as the entry point for baseline local data. Run `./vendor/bin/sail artisan db:seed --class=LinkSeeder --no-interaction` for link data used in manual checks. In automated tests, use factories to set up the specific records and owners each test needs.

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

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

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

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

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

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

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
