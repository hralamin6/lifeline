## ADDED Requirements

### Requirement: User can enable two-factor authentication
An authenticated user SHALL be able to initiate 2FA setup from their security settings, which generates a TOTP secret and QR code for scanning with an authenticator app.

#### Scenario: User views 2FA setup screen when 2FA is not enabled
- **WHEN** an authenticated user navigates to the security settings page and 2FA is not yet enabled
- **THEN** the system displays an "Enable two-factor authentication" button and no QR code

#### Scenario: User requests QR code to begin setup
- **WHEN** the user clicks "Enable two-factor authentication"
- **THEN** the system generates a TOTP secret, stores it unconfirmed, and displays a QR code plus the plain-text secret for manual entry

#### Scenario: User confirms device by entering a valid TOTP code
- **WHEN** the user scans the QR code in their authenticator app and submits the 6-digit code
- **THEN** the system verifies the code, sets `two_factor_confirmed_at` to the current timestamp, and presents recovery codes

#### Scenario: User submits an invalid TOTP code during confirmation
- **WHEN** the user submits a 6-digit code that does not match the TOTP secret
- **THEN** the system rejects the code with an error and keeps 2FA in the unconfirmed state

### Requirement: System displays recovery codes after successful 2FA enrollment
After confirming their authenticator device, the user SHALL be shown a one-time list of recovery codes with instructions to store them securely.

#### Scenario: Recovery codes are shown after confirmation
- **WHEN** 2FA enrollment is confirmed (valid TOTP code submitted)
- **THEN** the system generates 8 unique recovery codes, encrypts and stores them, and displays them once in plain text

#### Scenario: Recovery codes can be regenerated
- **WHEN** the user requests new recovery codes from their security settings
- **THEN** the system invalidates existing codes, generates a new set of 8, and displays them once

### Requirement: User can disable two-factor authentication
An authenticated user with 2FA enabled SHALL be able to disable it after confirming their password.

#### Scenario: User disables 2FA with correct password
- **WHEN** the user submits the disable form with their correct current password
- **THEN** the system clears `two_factor_secret`, `two_factor_recovery_codes`, and `two_factor_confirmed_at`, fully disabling 2FA

#### Scenario: User attempts to disable 2FA with incorrect password
- **WHEN** the user submits the disable form with an incorrect password
- **THEN** the system rejects the request with a validation error and 2FA remains enabled
