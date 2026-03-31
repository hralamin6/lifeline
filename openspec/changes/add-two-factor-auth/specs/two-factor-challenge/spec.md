## ADDED Requirements

### Requirement: Enrolled users are intercepted for 2FA challenge after login
A user with confirmed 2FA SHALL be redirected to the 2FA challenge screen after a successful password login, before accessing any protected route.

#### Scenario: Enrolled user is redirected to challenge screen after login
- **WHEN** a user with `two_factor_confirmed_at` set logs in with a valid password
- **THEN** the system redirects them to `/two-factor-challenge` instead of the intended destination

#### Scenario: Non-enrolled user logs in normally
- **WHEN** a user without 2FA enabled logs in with a valid password
- **THEN** the system grants them full session access without a 2FA challenge

#### Scenario: Enrolled user who has already passed the challenge accesses protected routes
- **WHEN** a session has `two_factor_passed = true` set
- **THEN** the middleware allows access to protected routes without re-challenging

### Requirement: User can complete the 2FA challenge using a TOTP code
A user intercepted at the 2FA challenge screen SHALL be able to submit a valid 6-digit TOTP code from their authenticator app to gain full session access.

#### Scenario: User submits valid TOTP code
- **WHEN** the user enters a correct 6-digit TOTP code and submits the challenge form
- **THEN** the system sets `two_factor_passed = true` in the session and redirects to the originally intended URL

#### Scenario: User submits invalid TOTP code
- **WHEN** the user enters an incorrect 6-digit TOTP code
- **THEN** the system rejects the attempt with a validation error and the user remains on the challenge screen

### Requirement: User can complete the 2FA challenge using a recovery code
A user who does not have access to their authenticator app SHALL be able to use one of their single-use recovery codes to pass the challenge.

#### Scenario: User submits a valid unused recovery code
- **WHEN** the user enters a valid, unused recovery code and submits the challenge form
- **THEN** the system marks the code as used, sets `two_factor_passed = true` in the session, and redirects to the intended destination

#### Scenario: User submits an already-used recovery code
- **WHEN** the user enters a recovery code that has already been used
- **THEN** the system rejects the attempt with a validation error and the user remains on the challenge screen

#### Scenario: User submits an invalid recovery code
- **WHEN** the user enters a string that does not match any of their recovery codes
- **THEN** the system rejects the attempt with a validation error
