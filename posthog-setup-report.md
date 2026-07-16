<wizard-report>
# PostHog post-wizard report

The wizard has completed a deep integration of PostHog analytics into the Firefly III personal finance manager. A `PostHogService` wrapper class was created in `app/Services/PostHogService.php`, a `config/posthog.php` configuration file was added, and the `posthog/posthog-php` SDK was installed via Composer. Event capture was added to 9 files spanning authentication, account management, budgeting, bills, piggy banks, recurring transactions, and the API transaction endpoint.

| Event | Description | File |
|-------|-------------|------|
| `user_registered` | A new user successfully completed the registration form and created an account. | `app/Http/Controllers/Auth/RegisterController.php` |
| `user_logged_in` | A user successfully authenticated and logged into the application. | `app/Http/Controllers/Auth/LoginController.php` |
| `user_logged_out` | A user logged out of their session. | `app/Http/Controllers/Auth/LoginController.php` |
| `account_created` | A user created a new financial account (asset, liability, etc.). | `app/Http/Controllers/Account/CreateController.php` |
| `transaction_created` | A user created a new financial transaction via the API. | `app/Api/V1/Controllers/Models/Transaction/StoreController.php` |
| `budget_created` | A user created a new budget to manage spending in a category. | `app/Http/Controllers/Budget/CreateController.php` |
| `bill_created` | A user created a new recurring bill to track expected expenses. | `app/Http/Controllers/Bill/CreateController.php` |
| `piggy_bank_created` | A user created a new piggy bank to save towards a financial goal. | `app/Http/Controllers/PiggyBank/CreateController.php` |
| `piggy_bank_money_added` | A user added money to a piggy bank savings goal. | `app/Http/Controllers/PiggyBank/AmountController.php` |
| `piggy_bank_money_removed` | A user removed money from a piggy bank savings goal. | `app/Http/Controllers/PiggyBank/AmountController.php` |
| `recurring_transaction_created` | A user created a new recurring transaction rule to automate future entries. | `app/Http/Controllers/Recurring/CreateController.php` |

## Next steps

We've built some insights and a dashboard for you to keep an eye on user behavior, based on the events we just instrumented:

- **Dashboard**: [Analytics basics (wizard)](https://us.posthog.com/project/228144/dashboard/1856161)
- **Insight 1**: [User registrations over time](https://us.posthog.com/project/228144/insights/IGzr6hN8) — daily trend of new user signups
- **Insight 2**: [Transactions created by type](https://us.posthog.com/project/228144/insights/VDmj9DGn) — transaction volume broken down by type (withdrawal, deposit, transfer)
- **Insight 3**: [Registration to first transaction funnel](https://us.posthog.com/project/228144/insights/jO95Or67) — conversion from signup to first transaction in 14 days
- **Insight 4**: [Financial goal management activity](https://us.posthog.com/project/228144/insights/8RTrBTw1) — budget, bill, and piggy bank creation over time
- **Insight 5**: [Piggy bank savings activity](https://us.posthog.com/project/228144/insights/mSl4vgoq) — money added vs removed from savings goals

## Verify before merging

- [ ] Run a full production build (the wizard only verified the files it touched) and fix any lint or type errors introduced by the generated code.
- [ ] Run the test suite — call sites that were rewritten or instrumented may need updated mocks or fixtures.
- [ ] Add `POSTHOG_PROJECT_TOKEN`, `POSTHOG_HOST`, and `POSTHOG_DISABLED` to `.env.example` so collaborators know what to set.
- [ ] Confirm the returning-visitor path also calls `identify` — a handler that only identifies on fresh login can leave returning sessions on anonymous distinct IDs.

### Agent skill

We've left an agent skill folder in your project. You can use this context for further agent development when using Claude Code. This will help ensure the model provides the most up-to-date approaches for integrating PostHog.

</wizard-report>
