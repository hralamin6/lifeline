## 1. Dependencies & Database

- [x] 1.1 Install `pragmarx/google2fa-laravel` and `bacon/bacon-qr-code` via Composer
- [x] 1.2 Publish and configure the `google2fa` config file
- [x] 1.3 Create a migration to add `two_factor_secret` (text, nullable), `two_factor_recovery_codes` (text, nullable), and `two_factor_confirmed_at` (timestamp, nullable) to the `users` table
- [x] 1.4 Run the migration and verify the columns are present

## 2. User Model

- [x] 2.1 Add `two_factor_secret` and `two_factor_recovery_codes` to the `$casts` array on `User` using Laravel's `encrypted` cast
- [x] 2.2 Add helper methods to `User`: `hasTwoFactorEnabled()`, `twoFactorConfirmed()`, `generateRecoveryCodes()`, and `useRecoveryCode(string $code)`
- [x] 2.3 Add `two_factor_confirmed_at` to fillable/casts as a datetime

## 3. 2FA Setup – Livewire Component

- [x] 3.1 Create `App\Livewire\Auth\TwoFactorSetup` Livewire component
- [x] 3.2 Implement QR code generation: generate TOTP secret via Google2FA, store it as unconfirmed, render QR code as SVG/PNG using BaconQrCode
- [x] 3.3 Implement TOTP confirmation action: verify the submitted 6-digit code against the generated secret and set `two_factor_confirmed_at` on success
- [x] 3.4 Implement recovery code generation and display after confirmation (show only once)
- [x] 3.5 Implement recovery code regeneration action (invalidates old codes, generates new set of 8)
- [x] 3.6 Implement 2FA disable action: require password confirmation, then clear all three 2FA columns
- [x] 3.7 Create the Blade view `resources/views/livewire/auth/two-factor-setup.blade.php` with conditional states: not enabled / QR shown (unconfirmed) / recovery codes display / enabled (manage)
- [x] 3.8 Register the `TwoFactorSetup` component on the security settings page/route

## 4. 2FA Challenge – Livewire Component

- [x] 4.1 Create `App\Livewire\Auth\TwoFactorChallenge` Livewire component
- [x] 4.2 Implement TOTP verification action: validate the 6-digit code, set `two_factor_passed = true` in session, redirect to intended URL
- [x] 4.3 Implement recovery code verification action: find and invalidate the used code in the DB, set session flag, redirect
- [x] 4.4 Create the Blade view `resources/views/livewire/auth/two-factor-challenge.blade.php` with TOTP input and a toggle for recovery code input
- [x] 4.5 Create a named route (`two-factor.challenge`) pointing to a controller/page that renders the `TwoFactorChallenge` component

## 5. Middleware

- [x] 5.1 Create `App\Http\Middleware\RequiresTwoFactorChallenge` middleware
- [x] 5.2 Logic: if the user is authenticated, has confirmed 2FA, and `session('two_factor_passed')` is not true, redirect to the challenge route
- [x] 5.3 Exclude the challenge route itself from the middleware to prevent redirect loops
- [x] 5.4 Register the middleware in the `web` middleware group (after `auth`) in `bootstrap/app.php`

## 6. Routes

- [x] 6.1 Add `GET /two-factor-challenge` route (named `two-factor.challenge`) accessible to authenticated users only, rendering the challenge Livewire component
- [x] 6.2 Add the 2FA setup section to the security/profile settings route (or create a dedicated one if it doesn't exist)
- [x] 6.3 Verify no routes bypass the `RequiresTwoFactorChallenge` middleware unexpectedly


## 8. Polish & Cleanup

- [x] 8.1 Run `vendor/bin/pint --dirty --format agent` to fix any code style issues
- [ ] 8.2 Run `npm run build` (or ask user to run `npm run dev`) if any Blade/Tailwind changes need to be reflected
- [ ] 8.3 Manually verify the end-to-end flow in the browser: enable 2FA → scan QR → confirm → logout → login → challenge → access protected page
