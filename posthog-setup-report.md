# PostHog setup report

PostHog analytics, user identification, error tracking, and a starter dashboard were added to the Laravel application.

## What was installed and initialized

- Installed and locked `posthog/posthog-php` 4.10.0 in Composer (`composer.json` and `composer.lock`).
- Added environment-backed PostHog configuration in `config/posthog.php`.
- Configured `POSTHOG_PROJECT_TOKEN` and `POSTHOG_HOST` in the local environment, and documented both variable names in `.env.example` without exposing the token.
- Added `app/Services/PostHogService.php` as the dedicated wrapper around the PHP SDK. It initializes the SDK once, respects the configured disabled state, and provides capture, identification, and exception-capture methods.
- PostHog calls use stable authenticated user identifiers; event properties avoid personally identifiable information.

## Events captured

| Event name | What it measures | File |
|---|---|---|
| `user_registered` | A new Firefly III account is successfully registered. | `app/Http/Controllers/Auth/RegisterController.php` |
| `user_logged_in` | An authenticated user successfully completes password login. | `app/Http/Controllers/Auth/LoginController.php` |
| `user_logged_out` | An authenticated user explicitly signs out. | `app/Http/Controllers/Auth/LoginController.php` |
| `account_created` | A user creates a financial account. | `app/Http/Controllers/Account/CreateController.php` |
| `budget_created` | A user creates a budget. | `app/Http/Controllers/Budget/CreateController.php` |
| `recurring_transaction_created` | A user creates a recurring transaction schedule. | `app/Http/Controllers/Recurring/CreateController.php` |
| `piggy_bank_contribution_added` | A user adds money to a piggy bank. | `app/Http/Controllers/PiggyBank/AmountController.php` |
| `piggy_bank_contribution_removed` | A user removes money from a piggy bank. | `app/Http/Controllers/PiggyBank/AmountController.php` |
| `data_exported` | A user successfully exports transaction data from the web interface. | `app/Http/Controllers/Export/IndexController.php` |
| `api_transaction_created` | An authenticated API user creates a transaction group. | `app/Api/V1/Controllers/Models/Transaction/StoreController.php` |
| `api_transaction_updated` | An authenticated API user updates a transaction group. | `app/Api/V1/Controllers/Models/Transaction/UpdateController.php` |
| `api_transaction_deleted` | An authenticated API user deletes a transaction group. | `app/Api/V1/Controllers/Models/Transaction/DestroyController.php` |

## User identification

Identification was wired. Users are identified with stable database authentication identifiers after successful password login, after registration when authenticated, and when the remote-user guard resolves an authenticated user. Email is sent only as a PostHog person property, not as an event property, so returning users can retain a consistent identity.

## Error tracking

Global Laravel exception reporting now forwards application exceptions through `PostHogService::captureException`. Telemetry failures are guarded so they do not disrupt normal exception handling, and console exception reporting is skipped to avoid complicating CLI lifecycle failures.

## Dashboard

The starter dashboard, **Analytics basics (wizard)**, contains five wizard-tagged insights covering the financial setup funnel, new registrations, core financial setup activity, transaction API activity, and data exports:

[Open the Analytics basics dashboard](https://us.posthog.com/project/228144/dashboard/1856138)

Event-schema discovery was unavailable because the PostHog MCP connector lacks `event_definition:read` and `property_definition:read` scopes; the dashboard insights therefore use the exact event names from the integration event plan.

## Build conflict

Composer lifecycle scripts could not complete because this checkout lacks `APP_KEY`, which is a pre-existing application setup requirement unrelated to the PostHog integration. Generate or configure the application key before running Laravel Artisan lifecycle commands. No build or lint scripts exist in `package.json`.

## Next steps

1. Set `APP_KEY` for the target environment and run the normal Composer/Laravel lifecycle checks.
2. Run the production build and test suite in an environment with the required application configuration.
3. Set `POSTHOG_PROJECT_TOKEN` and `POSTHOG_HOST` in every deployment environment, not only the local `.env` file.
4. Exercise registration, authentication, financial setup, export, and API transaction flows, then confirm events and exceptions appear in PostHog.
5. Review the starter dashboard after production traffic arrives and refine its insights for the team’s reporting needs.

## Before you merge

- [ ] Run a full production build and fix any lint or type errors introduced by the integration.
- [ ] Run the test suite; instrumented call sites may need updated mocks or fixtures.
- [ ] Confirm `POSTHOG_PROJECT_TOKEN` and `POSTHOG_HOST` are documented in `.env.example` and set in all deployment environments.
- [ ] Because authentication identification was wired, verify the returning-visitor path also calls `identify` so returning sessions do not fragment onto anonymous distinct IDs.
