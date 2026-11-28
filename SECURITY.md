# Security and privacy limitations

The application is an academic prototype intended for isolated local testing with fictional data only.

## Existing controls

- Password hashing and verification using PHP built-in functions.
- Prepared statements for many user-input database operations.
- Session checks and administrator role checks on protected pages.
- HTML escaping for many displayed database values.

## Known limitations and recommended improvements

- Administrator approval and denial use GET requests; convert to POST and add CSRF tokens to all state-changing forms.
- Login does not regenerate the session ID; add session rotation, secure cookie settings, HTTPS, session expiration, and login rate limiting.
- Input validation is incomplete; enforce server-side validation for dates, facility names, wellness ranges and password strength.
- Booking checks are application-level and can race under concurrent requests; enforce transactional or database-level conflict protection. Free-text facility names can also bypass consistent matching.
- Announcements are accessible without login; decide whether this is intended and enforce access rules accordingly. Some administrator checks use session roles that can become stale.
- Some pages expose database errors; replace these with generic messages and private logging.
- Wellness and profile data are sensitive; implement least-privilege access, consent, retention policies, audit logging, and appropriate encryption before collecting real records.
- No comprehensive automated security or integration testing has been performed.

## Repository hygiene

The SQL file contains schema only. Local credentials belong in ignored `db.php`. University images are excluded pending permission. Review screenshots and documents for private information before publication. Do not deploy this prototype publicly as-is.
