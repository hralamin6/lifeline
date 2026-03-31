## Why

User accounts currently rely solely on password-based authentication, leaving them vulnerable to credential theft and account takeover. Adding TOTP-based two-factor authentication (2FA) via authenticator apps (Google Authenticator, Authy, etc.) significantly raises the security bar by requiring a second factor that only the user controls.

## What Changes

- Users can enroll in 2FA by scanning a QR code in their profile/security settings
- Upon login with 2FA enabled, users are prompted to enter a 6-digit TOTP code after successful password authentication
- Users can view and securely store recovery codes to regain access if they lose their authenticator device
- Users can disable 2FA from their security settings (requires password confirmation)
- Administrators can see 2FA enrollment status for users

## Capabilities

### New Capabilities

- `two-factor-setup`: Allows authenticated users to enable, configure, and disable TOTP-based 2FA, including QR code generation, secret storage, and recovery code management
- `two-factor-challenge`: Intercepts post-login flow for 2FA-enrolled users, presenting a TOTP/recovery code verification screen before granting full session access

### Modified Capabilities

## Impact

- **Authentication flow**: Login process gains a conditional 2FA challenge step between credential verification and session establishment
- **User model**: Requires new database columns: `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`
- **New migration**: Adds 2FA columns to the `users` table
- **New Livewire components**: `TwoFactorSetup` (settings page), `TwoFactorChallenge` (login challenge screen)
- **Dependencies**: Requires `pragmarx/google2fa-laravel` for TOTP secret/QR generation and `bacon/bacon-qr-code` for QR rendering
- **Routes**: New routes for the 2FA challenge page and setup page
- **Middleware**: Needs a `EnsureTwoFactorAuthenticated` (or similar) middleware to enforce the challenge for enrolled users
