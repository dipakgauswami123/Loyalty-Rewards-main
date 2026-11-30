# Assumptions & Design Decisions

This document records every significant gap in the original brief, the assumption made to fill it, and the reason for that choice. All assumptions are reflected in the actual implemented code.

## Assumption Table

| # | Gap in Brief | Assumption Made | Reason / Justification |
|---|-------------|-----------------|------------------------|
| 1 | **Proof of purchase format** | A hidden, single‑use secret code printed inside each product box | Simple to produce (print on insert card), no hardware required, fits the assignment scope, and maps naturally to a unique hash per row in the `codes` table |
| 2 | **How codes are secured** | Store only an HMAC‑SHA256 hash (`code_hash`); plaintext codes are generated in memory and exported once to a CSV, then discarded | A database breach cannot reveal any usable code; HMAC uses a server‑side secret (`CODE_HMAC_SECRET`) so offline precomputation is infeasible |
| 3 | **Admin access model** | A single boolean `is_admin` flag on the `users` table; one custom `AdminMiddleware` returns 403 for non‑admins | Keeps the access model trivially simple — a college project does not need RBAC or multi‑tenant permissions |
| 4 | **User registration & email verification** | Standard register/login/logout with Bcrypt passwords; **no** email verification step | Email verification requires a mail server that may not be available in a local demo environment; focus is on points logic, not onboarding |
| 5 | **Points storage** | Balance is **not** stored as a column; it is derived at query time via `SUM(ledger.delta)` | Prevents balance from being updated independently of the ledger, keeping an auditable history of every point movement |
| 6 | **Points expiry** | Points never expire | Avoids scheduled‑job complexity that is out of scope for the assignment |
| 7 | **Reward fulfillment** | Rewards are fulfilled manually by an admin changing status from `pending` → `fulfilled` in the admin UI | No shipping or payment integration required; manual fulfilment matches the factory's small‑scale scenario described in the brief |
| 8 | **Payments and shipping** | No payment gateway, no shipping API | Keeps the stack to Laravel + SQLite + Blade with zero extra Composer packages |
| 9 | **Stolen boxes / leaked codes** | Voiding an entire batch (`voided = true`) instantly invalidates all unclaimed codes in that batch | Provides a practical mitigation without a complex per‑code revocation system; admin is prompted to confirm before voiding |
| 10 | **Fraud / brute force** | Laravel's built‑in `RateLimiter`: key = `claim:{userId}:{IP}`, max 5 consecutive failed attempts, 10‑minute lockout; successful claims reset the counter | Prevents systematic guessing of valid codes; the generic error message ("Invalid or already used code") does not reveal which failure case occurred |
| 11 | **Atomic claim** | A single `UPDATE … WHERE claimed_by IS NULL AND batch NOT voided` with no prior `SELECT` | Eliminates the select‑then‑update race condition; if two requests submit the same code simultaneously, exactly one will see `affectedRows = 1` |
| 12 | **Redemption race condition** | `lockForUpdate()` on both the user (for balance check) and the reward (for stock check) inside a `DB::transaction` | Prevents two simultaneous redemptions from each reading sufficient balance / stock and then both succeeding |
| 13 | **Code format** | 10 characters from alphabet `ABCDEFGHJKLMNPQRSTUVWXYZ23456789` (no I, O, 0, 1 to avoid visual confusion), displayed as `XXXXX-XXXXX` | Visually unambiguous for customers reading printed codes; `random_int()` used for each character (cryptographically secure) |
| 14 | **Admin dashboard metrics** | Total codes, total claimed, claim‑rate %, points issued, points redeemed, customer count, top‑5 customers by points earned, pending redemptions | Gives the factory enough visibility to monitor programme health without requiring a separate analytics tool |
