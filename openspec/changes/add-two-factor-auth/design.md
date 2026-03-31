## Context

The application currently uses standard Laravel password-based authentication. There is no second factor, making accounts susceptible to credential stuffing and phishing attacks. We will implement TOTP (Time-based One-Time Password) two-factor authentication using authenticator apps (e.g., Google Authenticator, Authy, Microsoft Authenticator).

The stack is Laravel 13 + Livewire 4 + TailwindCSS v4  + MaryUI

## Goals / Non-Goals

**Goals:**
- Allow users to opt-in to TOTP-based 2FA via their security settings
- Require enrolled users to pass a TOTP challenge after successful password login before gaining full session access
- Generate and display recovery codes so users can regain access if their device is lost
- Allow users to disable 2FA (with password re-confirmation)

**Non-Goals:**
- SMS-based 2FA
- WebAuthn / hardware security keys
- Mandatory 2FA enforcement for all users (opt-in only)
- Admin-forced 2FA per role or plan

## Decisions

### Decision 1: Use `pragmarx/google2fa-laravel` over manual TOTP

**Chosen**: `pragmarx/google2fa-laravel` + `bacon/bacon-qr-code` for QR generation.  
**Rationale**: Battle-tested Laravel integration, handles secret generation, QR URL building, and TOTP verification. Mirrors the approach taken by Laravel Fortify, reducing custom cryptographic code risk.  
**Alternatives considered**:
- Manual OTPHP library — more control, but requires custom integration glue
- Laravel Fortify's built-in 2FA — opinionated and couples us to Fortify's route/guard conventions; not appropriate here

### Decision 2: Store 2FA state on the `users` table, not a separate model

**Chosen**: Three columns on `users`: `two_factor_secret` (encrypted), `two_factor_recovery_codes` (encrypted JSON array), `two_factor_confirmed_at` (nullable timestamp).  
**Rationale**: Keeps all auth state in one table; simpler queries; aligns with Fortify's data model for future compatibility.  
**`two_factor_confirmed_at`** distinguishes "setup started but not confirmed" from "fully enrolled" — prevents enabling 2FA without verifying the device works.

### Decision 3: Livewire components for 2FA UI, not traditional blade+controller

**Chosen**: Two Livewire components — `TwoFactorSetup` (security settings) and `TwoFactorChallenge` (login challenge).  
**Rationale**: Consistent with the rest of the application's Livewire-first approach. Enables reactive UI for the QR display + confirmation step without a page reload.

### Decision 4: Middleware-based 2FA challenge enforcement

**Chosen**: A dedicated `RequiresTwoFactorChallenge` middleware added to the `web` middleware group (after authentication).  
**Rationale**: Centrally enforces the challenge gate for all protected routes without modifying every controller. Redirects enrolled users who haven't completed the challenge to '/two-factor-challenge'. Stores challenge state in the session (`two_factor_passed`).

### Decision 5: Recovery codes as encrypted JSON array, regeneratable on demand

**Chosen**: 8 single-use recovery codes, stored encrypted in the DB. Displayed once after setup. User can regenerate (invalidating old ones).  
**Rationale**: Standard approach; single-use prevents replay. Encrypting at rest protects codes even in a DB breach.

## Risks / Trade-offs

- **Secret key exposure** → Mitigation: Secret is encrypted at rest via Laravel's `encrypted` cast. Never logged or exposed in API responses.
- **User lockout (lost device, lost recovery codes)** → Mitigation: Admin manual reset path should be documented; recovery codes are shown at enrollment and can be regenerated. Out of scope for this change but noted.
- **QR code library compatibility** → Mitigation: `bacon/bacon-qr-code` is a well-maintained Composer package; pinned to a tested version.
- **Session fixation during challenge** → Mitigation: After completing the challenge, we do not re-issue the session (user is already authenticated); only the `two_factor_passed` session flag is set.
- **Race condition on recovery code use** → Low risk for this scale; single-use codes are nulled immediately upon use inside a DB transaction.

## Migration Plan

1. Add migration for `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at` to `users`
2. Install `pragmarx/google2fa-laravel` and `bacon/bacon-qr-code` via Composer
3. Deploy without enforcing 2FA — existing sessions are unaffected (middleware check skips unenrolled users)
4. Users opt-in via security settings; no forced migration needed

**Rollback**: Drop the three columns (they are nullable/added); remove middleware reference; uninstall packages.

## Open Questions

- Should admins be able to disable 2FA on behalf of a user (e.g., for support cases)? (Assumed out of scope; to be addressed separately if needed.)
- Should there be a session expiry for the 2FA "already passed" flag (e.g., require re-challenge after X hours)? (Not in scope for initial implementation.)
