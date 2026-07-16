# PostHog setup report

PostHog analytics was installed and initialized for the Laravel application, with authenticated user identification, twelve product events, global error tracking, and a starter dashboard.

## Installation and initialization

- Installed and locked `posthog/posthog-php` 3.7.3 with Composer.
- Added centralized configuration in `config/posthog.php`, reading `POSTHOG_API_KEY` and `POSTHOG_HOST` from the environment and honoring the disabled setting.
- Added guarded one-time SDK initialization in `AppServiceProvider`.
- Added the PostHog environment variable names to `.env.example`; configure the real values in each deployment environment.
- Added a dedicated `PostHogService` wrapper so controllers use consistent associative SDK payloads and stable numeric authenticated-user IDs.

## Instrumented events

| Event | What it measures | File |
|---|---|---|
| `user_registered` | A user successfully completes account registration. | `app/Http/Controllers/Auth/RegisterController.php` |
| `user_logged_in` | An authenticated user successfully completes a password login. | `app/Http/Controllers/Auth/LoginController.php` |
| `account_created` | A user successfully creates a financial account. | `app/Http/Controllers/Account/CreateController.php` |
| `onboarding_completed` | A user completes initial financial account setup. | `app/Http/Controllers/NewUserController.php` |
| `budget_limit_saved` | A user saves or updates a budget limit. | `app/Http/Controllers/Budget/BudgetLimitController.php` |
| `recurrence_triggered` | A user manually runs a recurring transaction. | `app/Http/Controllers/Recurring/TriggerController.php` |
| `piggy_bank_amount_added` | A user successfully adds funds to a savings goal. | `app/Http/Controllers/PiggyBank/AmountController.php` |
| `piggy_bank_amount_removed` | A user successfully removes funds from a savings goal. | `app/Http/Controllers/PiggyBank/AmountController.php` |
| `rule_group_executed` | A user applies a rule group to selected transactions. | `app/Http/Controllers/RuleGroup/ExecutionController.php` |
| `data_exported` | A user requests and receives a transaction export. | `app/Http/Controllers/Export/IndexController.php` |
| `transaction_group_cloned` | A user successfully duplicates an existing transaction group. | `app/Http/Controllers/Transaction/CreateController.php` |
| `transactions_bulk_edited` | A user applies a bulk update to one or more transactions. | `app/Http/Controllers/Transaction/BulkController.php` |

## User identification

Identification was wired for successful password login and registration. The database user ID is used as the stable distinct ID, while the email is sent as a person property. Returning authenticated users therefore receive identification at the login entry point rather than remaining fragmented under anonymous IDs.

## Error tracking

Global error tracking was added at Laravel's existing exception reporting boundary. Reported throwables are captured with the authenticated user ID when available and an anonymous fallback otherwise. Tracking respects the PostHog disabled configuration, and failures in PostHog capture are guarded so they cannot disrupt exception handling.

## Dashboard

[Open the Analytics basics (wizard) dashboard](https://us.posthog.com/project/228144/dashboard/1856562)

The dashboard contains five wizard-tagged insights covering the registration-to-onboarding funnel, registrations, onboarding completions, unique login activity, and financial workflow activity.

## Build conflict

Composer lifecycle scripts could not run because `APP_KEY` is missing, and the harness blocks `php artisan` verification commands. Composer installation and locking completed successfully, and the SDK was verified as `posthog/posthog-php` 3.7.3. No project build or lint script is declared, so full application verification could not be completed in this environment.

## Next steps

1. Set `POSTHOG_API_KEY` and `POSTHOG_HOST` in every deployment environment using the real project configuration; keep secrets out of source control.
2. Ensure `APP_KEY` is configured, then run the normal Laravel Composer lifecycle commands and application verification locally or in CI.
3. Exercise registration, login, onboarding, financial workflows, exports, and bulk edits in a non-production environment and confirm the expected events arrive in PostHog.
4. Review the dashboard after representative traffic and adjust insight filters or breakdowns to match product reporting needs.

## Before you merge

- [ ] Run a full production build and fix any lint or type errors introduced by the generated integration.
- [ ] Run the test suite; instrumented call sites may need updated mocks or fixtures.
- [ ] Confirm the exact environment variable names are documented in `.env.example` and set in deployment environments, not only locally.
- [ ] Confirm the returning-visitor path calls `identify` so authenticated sessions do not fragment onto anonymous distinct IDs.
