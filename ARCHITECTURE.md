# Architecture — Customer Loyalty Rewards App

## 1. Stack Choices & Rationale

| Component | Choice | Reason |
|-----------|--------|--------|
| **Framework** | Laravel 12 | Batteries‑included MVC; built‑in auth, migrations, validation, rate‑limiter, and service container. |
| **Language** | PHP 8.2+ | Modern PHP LTS/current releases (verified on PHP 8.5 via XAMPP). |
| **Database** | SQLite | Zero‑configuration, file‑based, no separate server process. Ideal for local development and demos. |
| **Views** | Blade + Tailwind CSS v4 + Vite 7 | Laravel's native templating engine paired with compiled utility CSS and lightweight vanilla JS interactivity. |
| **Testing** | PHPUnit 11 | Standard Laravel test runner; `RefreshDatabase` rolls migrations per test so each test is isolated. |
| **Auth** | Hand‑written controllers | Custom `RegisterController`, `LoginController`, and `LogoutController` using only framework primitives. |

---

## 2. High‑Level Request Lifecycle

```
Browser → routes/web.php
        → Middleware (auth / admin)
        → Controller
        → Service / Model
        → Eloquent / DB::table (SQLite)
        → Blade View → HTML response
```

---

## 3. Data Model — Table by Table

### `users`
| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | Auto‑increment |
| `name` | string | Display name |
| `email` | string UNIQUE | Login credential |
| `password` | string | Bcrypt hash |
| `is_admin` | boolean | `false` = customer, `true` = admin |
| `timestamps` | — | `created_at`, `updated_at` |

### `batches`
| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | — |
| `name` | string | Human‑readable label (e.g., "Nov 2024 Run") |
| `points_per_code` | unsigned int | Points awarded when any code from this batch is claimed |
| `voided` | boolean | `true` = all unclaimed codes from this batch become invalid |
| `timestamps` | — | — |

### `codes`
| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | — |
| `batch_id` | FK → batches | Each code belongs to exactly one batch |
| `code_hash` | string UNIQUE | HMAC‑SHA256 of the normalised plaintext; plaintext never stored |
| `claimed_by` | nullable FK → users | `null` = unclaimed |
| `claimed_at` | nullable timestamp | Set atomically when claimed |
| `timestamps` | — | — |

### `ledger`
| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | — |
| `user_id` | FK → users | — |
| `delta` | integer | Positive = points earned; negative = points spent |
| `reason` | string | `claim` / `redeem` / `refund` |
| `timestamps` | — | — |

> **Design note:** Balance is never stored as a column. It is always derived by `SELECT SUM(delta) FROM ledger WHERE user_id = ?`. This makes the ledger append‑only and tamper‑evident.

### `rewards`
| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | — |
| `name` | string | Display name |
| `description` | nullable string(500) | Optional reward details |
| `points_cost` | unsigned int | Points deducted on redemption |
| `stock` | unsigned int | Decremented atomically; 0 = out of stock |
| `timestamps` | — | — |

### `redemptions`
| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | — |
| `user_id` | FK → users | — |
| `reward_id` | FK → rewards | — |
| `status` | string | `pending` (default) → `fulfilled` (admin action) |
| `timestamps` | — | — |

---

## 4. Entity‑Relationship Diagram

```mermaid
erDiagram
    USER ||--o{ LEDGER : "has entries"
    USER ||--o{ CODE : "claims"
    USER ||--o{ REDEMPTION : "makes"
    BATCH ||--o{ CODE : "contains"
    REWARD ||--o{ REDEMPTION : "is redeemed via"
```

---

## 5. Claim Flow — Sequence Diagram

```mermaid
sequenceDiagram
    participant C as Customer
    participant F as ClaimController
    participant RL as RateLimiter
    participant DB as SQLite Transaction
    participant L as Ledger

    C->>F: POST /claim {code}
    F->>RL: tooManyAttempts(userId:IP, 5)?
    alt Locked out
        F-->>C: 302 back + "Too many attempts" error
    else Not locked
        F->>F: normalize + HMAC-SHA256(code)
        F->>DB: BEGIN
        DB->>DB: UPDATE codes SET claimed_by=uid, claimed_at=now()<br/>WHERE code_hash=hash AND claimed_by IS NULL<br/>AND batch NOT voided
        DB-->>F: affectedRows
        alt affectedRows == 1
            DB->>L: INSERT ledger (delta=points_per_code, reason='claim')
            DB->>F: COMMIT
            F->>RL: clear(key)
            F-->>C: 302 back + "Success! Earned N pts"
        else affectedRows == 0
            DB->>F: ROLLBACK
            F->>RL: hit(key, 600s)
            F-->>C: 302 back + "Invalid or already used code"
        end
    end
```

---

## 6. Fraud Prevention

| Mechanism | Implementation | Threat Mitigated |
|-----------|---------------|-----------------|
| **Hashed codes** | Only HMAC‑SHA256 (keyed by `CODE_HMAC_SECRET`) stored; plaintext never touches the DB | DB leak exposes no redeemable codes |
| **Atomic claim** | Single `UPDATE … WHERE claimed_by IS NULL` — no select‑then‑update race | Prevents double‑claim by concurrent requests |
| **Rate limiting** | `RateLimiter::hit(userId:IP, 600s)` after each failure; blocked after 5 misses | Brute‑force enumeration of valid codes |
| **Voiding batches** | `voided = true` on a batch instantly invalidates all unclaimed codes from it | Stolen boxes / leaked batch |
| **Immutable ledger** | Balance derived from `SUM(delta)`; no "balance" column to overwrite | Direct DB manipulation of a balance field |
| **Admin middleware** | `is_admin` gate on all `/admin/*` routes; 403 for non‑admins | Privilege escalation |

---

## 7. Known Limitations

| Limitation | Impact | Potential Improvement |
|------------|--------|-----------------------|
| Plaintext codes exist only during generation | Lost CSV = unrecoverable codes | Secure one‑time display with admin acknowledgment |
| No email verification | Fake accounts can accumulate points | Add Laravel's `MustVerifyEmail` |
| No real fulfillment integration | Admin marks redemptions manually | Integrate an order/shipping API |
| `CODE_HMAC_SECRET` is static | Rotating after compromise is disruptive | Use a secrets vault (e.g., AWS Secrets Manager) |
| Points never expire | Long‑term unused balance accumulation | Add an expiration policy or cron cleanup |
| SQLite not suitable for concurrent production load | File locking under high traffic | Migrate to MySQL/PostgreSQL for production |
