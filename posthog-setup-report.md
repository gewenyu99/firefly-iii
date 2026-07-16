# PostHog setup report

PostHog analytics, user identification, server-side event capture, global error tracking, and a starter dashboard were added to Firefly III.

## Installed and initialized

- Installed `posthog/posthog-php` **4.10.0** and updated `composer.lock`.
- Added environment-backed configuration in `config/posthog.php` for `POSTHOG_PROJECT_TOKEN`, `POSTHOG_HOST`, and `POSTHOG_DISABLED`.
- Added `App\Services\PostHogService` with guarded, one-time SDK initialization and wrappers for identify, capture, and exception capture.
- Documented the PostHog environment variables in `.env.example`; local values are configured in `.env`.
- Composer dependency installation completed with `composer install --no-scripts`.

## Events captured

| Event name | What it measures | File |
|---|---|---|
| `user_logged_in` | Authenticated user completes a password login. | `app/Http/Controllers/Auth/LoginController.php` |
| `user_logged_out` | Authenticated user ends a web session. | `app/Http/Controllers/Auth/LoginController.php` |
| `user_registered` | New user registration completes successfully. | `app/Http/Controllers/Auth/RegisterController.php` |
| `account_created` | User creates a financial account. | `app/Http/Controllers/Account/CreateController.php` |
| `budget_created` | User creates a budget. | `app/Http/Controllers/Budget/CreateController.php` |
| `bill_created` | User creates a bill. | `app/Http/Controllers/Bill/CreateController.php` |
| `category_created` | User creates a transaction category. | `app/Http/Controllers/Category/CreateController.php` |
| `piggy_bank_created` | User creates a savings goal. | `app/Http/Controllers/PiggyBank/CreateController.php` |
| `recurrence_created` | User creates a recurring transaction. | `app/Http/Controllers/Recurring/CreateController.php` |
| `rule_created` | User creates an automation rule. | `app/Http/Controllers/Rule/CreateController.php` |
| `transaction_created` | API client creates a transaction group. | `app/Api/V1/Controllers/Models/Transaction/StoreController.php` |
| `transaction_updated` | API client updates a transaction group. | `app/Api/V1/Controllers/Models/Transaction/UpdateController.php` |
| `transaction_deleted` | API client deletes a transaction group. | `app/Api/V1/Controllers/Models/Transaction/DestroyController.php` |
| `transactions_exported` | User exports transaction data as CSV. | `app/Http/Controllers/Export/IndexController.php` |

Capture properties use authenticated numeric user IDs and avoid financial values, names, descriptions, account details, and other sensitive content.

## User identification

Identification was wired for successful password login and registration. Both paths use the stable database user ID as `distinctId`; email is sent only as a person property. Remote-user authentication and MFA flows were skipped because the reviewed paths do not establish a new local user identity there.

## Error tracking

Laravel's global exception handler now reports every `Throwable` through `PostHogService::captureException()`, using the authenticated user ID or an anonymous fallback. Telemetry failures are handled defensively so they cannot disrupt normal application error handling.

## Dashboard

[Open the Analytics basics dashboard](https://us.posthog.com/project/228144/dashboard/1856703)

The dashboard contains five wizard-tagged insights covering registration-to-first-account conversion, daily registrations, daily accounts created, transaction API lifecycle, and transaction exports.

## Build conflict

Composer lifecycle scripts cannot run because the local environment has no `APP_KEY`; `composer install --no-scripts` succeeded, and no build/lint scripts are defined. The manifest exposes no build, lint, format, or typecheck scripts, so none were available to run. The available Composer scripts are tests only, and no project lint or build script is defined.

## Next steps

1. Set `POSTHOG_PROJECT_TOKEN`, `POSTHOG_HOST`, and `POSTHOG_DISABLED` in every deployment environment, not only local `.env` files.
2. Provide a valid production `APP_KEY` and run the normal Composer lifecycle/install commands in the deployment environment.
3. Run the full production build and test suite; exercise login, registration, object creation, transaction API, export, and an intentional exception to confirm events arrive.
4. Review the dashboard after representative traffic and refine insights or add breakdowns as needed.

## Before you merge

- [ ] Run a full production build and fix any lint or type errors the generated code introduced.
- [ ] Run the test suite; instrumented call sites may need updated mocks or fixtures.
- [ ] Confirm `POSTHOG_PROJECT_TOKEN`, `POSTHOG_HOST`, and `POSTHOG_DISABLED` are documented in `.env.example` and set in deployment environments, not just locally.
- [ ] Confirm the returning-visitor authentication path also calls `identify` so returning sessions do not fragment onto anonymous distinct IDs.
