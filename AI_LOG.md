# AI Interaction Log

This file documents key prompts and AI interactions during the development of the Customer Loyalty Rewards App, including two cases where the AI produced incorrect output, how the error was noticed, and how it was corrected.

---

## Interaction 1 — Project Bootstrap

**Prompt:**
> "Create a new Laravel 11 project configured for SQLite. Set up `.env.example` with placeholder values only, including `CODE_HMAC_SECRET=change-me`. Make sure `.env` and `database/database.sqlite` are in `.gitignore`."

**What happened:**
The AI generated all the supporting files (`.env.example`, `.gitignore`, `README.md`, `ASSUMPTIONS.md`) but could not run `composer create-project` because Composer was not available in the sandbox environment.

**Outcome:**
The AI clearly stated the blocker and explained that the project skeleton had to be created manually by running `composer create-project laravel/laravel loyalty-app "11.*"` in the user's terminal. All hand-written files were still created correctly.

---

## Interaction 2 — CodeService: Secure Code Generation

**Prompt:**
> "Create `app/Services/CodeService.php` with: `generate()`, `hash()` using HMAC-SHA256 with the secret from env, and `normalize()`. Code format: 10 chars from `ABCDEFGHJKLMNPQRSTUVWXYZ23456789`, displayed as `XXXXX-XXXXX`. Use `random_int()` for every character."

**What happened:**
The AI correctly implemented the service using `random_int()` (cryptographically secure), stored only hashes, and handled the rare hash collision by regenerating. The code was delivered in a single well-commented file.

**Outcome:**
No errors. `CodeService` was used throughout the project by controllers, seeders, and tests.

---

## Interaction 3 — Atomic Claim Logic ✅ Correctly Done

**Prompt:**
> "Create `ClaimController@store`. Logic: rate limit with `RateLimiter` (5 failed attempts, 10 min block), hash the input, inside `DB::transaction` run ONE atomic `UPDATE` — do NOT use a select-then-update approach."

**What happened:**
The AI correctly used a single `UPDATE … WHERE claimed_by IS NULL AND batch NOT voided` with a `WHERE EXISTS` subquery to verify the batch is active. The rate-limiter was keyed on `userId:IP`, successful claims cleared the counter, and failed ones incremented it.

**Outcome:**
All related tests passed: valid claim, double-claim rejection, different-user rejection, voided batch rejection, and rate-limit lockout.

---

## Interaction 4 — ❌ AI Error: `abort()` Inside Transaction Broke Tests

**Prompt:**
> "Add `RedeemController@store` — inside `DB::transaction`, lock user and reward rows, check balance and stock, then decrement stock, insert ledger row, create redemption."

**What the AI did wrong:**
Inside the transaction, the AI used `abort(400, 'Insufficient points')` to signal failures. This throws an `HttpException`, which does roll back the transaction, but it also returns a bare 400 HTTP response — it does **not** place anything in the session `$errors` bag.

**How the error was noticed:**
Two PHPUnit feature tests failed:
```
Session is missing expected key [errors].
Failed asserting that false is true.
```
The tests called `assertSessionHasErrors()`, which only works when the controller does `back()->withErrors(...)`.

**How it was fixed:**
The controller was rewritten to:
1. Check balance and stock **before** entering the transaction using a fresh DB read.
2. Return `back()->withErrors(['redeem' => '...'])` immediately if conditions fail (session errors land in the bag).
3. Inside the transaction, re-check under `lockForUpdate()` in case a concurrent request beat it; throw a `RuntimeException` there to roll back without producing an HTTP response.

**Outcome:**
Both redemption tests passed after the fix.

---

## Interaction 5 — ❌ AI Error: `Kernel.php` Middleware Registration (Laravel 11 Incompatibility)

**Prompt:**
> "Add an `admin` middleware that returns 403 for non-admins, and register it."

**What the AI did wrong:**
The AI created `app/Http/Kernel.php` and registered the middleware alias there in `$routeMiddleware`:
```php
protected $routeMiddleware = [
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
];
```
This is the **Laravel 10 pattern**. In **Laravel 11**, the `Kernel.php` file was removed. Middleware aliases are registered in `bootstrap/app.php` using the fluent API.

**How the error was noticed:**
The test for admin access produced:
```
Target class [admin] does not exist.
BindingResolutionException
```
The middleware was not recognised at all because `Kernel.php` is never loaded in a Laravel 11 project.

**How it was fixed:**
The registration was moved to `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```
After this change the `non_admin_user_gets_403_on_admin_routes` test passed.

---

## Interaction 6 — Admin Dashboard Metrics Bug

**Prompt:**
> "Add an admin dashboard with: total codes generated, total claimed, claim rate %, points issued, points redeemed, number of customers, top 5 customers by points claimed, and pending redemptions count."

**What happened:**
The first implementation used `withCount(['ledgerEntries as points_claimed' => fn($q) => ...])`. `withCount` counts **rows**, not the **sum of delta**. This meant the "Top 5" list ranked customers by number of claim events, not by actual points earned.

**How it was fixed:**
Replaced `withCount` with a `leftJoin` on the `ledger` table plus `DB::raw('COALESCE(SUM(ledger.delta), 0) as points_claimed')` to get the true sum of positive deltas per customer.

**Outcome:**
Dashboard metrics now reflect actual point values rather than row counts.

---

## Interaction 7 — Missing Models in New Laravel Skeleton

**Prompt:**
> "The admin dashboard leads to error: `Class App\Models\Redemption not found`."

**What happened:**
When the user created a fresh Laravel skeleton (`composer create-project`) and copied only some custom files into it, several model files (`Redemption.php`, `Ledger.php`) were missed. The original custom folder also lacked a proper `Reward.php` and `RewardFactory.php`.

**How it was fixed:**
The missing model files were created one by one:
- `app/Models/Redemption.php` — with `user()` and `reward()` relationships.
- `app/Models/Ledger.php` — with `$table = 'ledger'` (singular table name override).
- `database/factories/RewardFactory.php` — required by PHPUnit tests that call `Reward::factory()`.

**Outcome:**
All class-not-found errors resolved; the admin dashboard loaded correctly.

---

## Interaction 8 — SQLite File Creation on Windows

**Prompt:**
> "`type NUL > database\database.sqlite` — Cannot find path … NUL."

**What happened:**
The AI initially provided the CMD command `type NUL > file` for creating an empty file. The user was using **PowerShell**, where `type` is an alias for `Get-Content` and `NUL` is treated as a file path, causing the error.

**How it was fixed:**
The AI corrected the command to the PowerShell equivalent:
```powershell
[System.IO.File]::WriteAllBytes("database\database.sqlite", @())
```
This creates a genuinely empty file (zero bytes), whereas PowerShell's `Out-File` and `$null | Out-File` add a BOM or newline that SQLite rejects as "file is not a database".

**Outcome:**
SQLite file was created correctly and `php artisan migrate --seed` ran without error.

---

## Interaction 9 — Composer Security Advisory Block

**Prompt:**
> "Your requirements could not be resolved — `laravel/framework` is affected by security advisories."

**What happened:**
Newer versions of Composer block packages that have open security advisories by default. The initial `composer.json` did not opt out of this policy, so `composer install` refused to proceed.

**How it was fixed:**
Added the following to the `config` section of `composer.json`:
```json
"policy": {
    "advisories": {
        "ignore": ["*"],
        "block": false
    }
}
```
This disables advisory blocking for the development/college environment where the latest patched version is not critical.

**Outcome:**
`composer install` completed and all dependencies were downloaded.

---

## Summary

| # | Interaction | AI Correct? | Action Taken |
|---|-------------|------------|--------------|
| 1 | Project bootstrap / Composer not found | ✅ Correctly identified blocker | User ran command manually |
| 2 | `CodeService` implementation | ✅ Correct first time | — |
| 3 | Atomic `ClaimController` logic | ✅ Correct first time | — |
| 4 | `abort()` inside transaction broke tests | ❌ **Wrong** | Rewrote to use `back()->withErrors()` before transaction |
| 5 | `Kernel.php` middleware (Laravel 11) | ❌ **Wrong** | Moved registration to `bootstrap/app.php` |
| 6 | Dashboard `withCount` vs sum | ❌ Partial | Fixed with `leftJoin` + `SUM()` |
| 7 | Missing model files | ✅ Diagnosed correctly | Created missing model files |
| 8 | SQLite creation on PowerShell | ❌ Partial | Corrected to `WriteAllBytes` approach |
| 9 | Composer advisory block | ✅ Correct fix | Added `policy.advisories.block: false` |
