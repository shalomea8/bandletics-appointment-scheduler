# Bandletics Appointment Scheduler

An academic full-stack web application developed by Shalome Anthony at Tuskegee University (2026). It centralizes facility reservations, wellness check-ins, announcements, and student athlete profiles. This is an independent student project, not an official university service.

## Features

- Account registration and login with PHP password hashing and verification
- Session-based dashboard and administrator access checks
- Field and weight room reservations with same-slot conflict checks
- Reservation history and administrator approval or denial
- Wellness logs for mood, stress, sleep, hydration, and notes
- Member profiles and announcements

## Technology stack

| Technology | Purpose |
| --- | --- |
| PHP | Server-side application logic and database queries |
| HTML and CSS | Page structure and styling |
| MySQL / MariaDB | Relational data storage |
| XAMPP / Apache | Local web server and database environment |
| phpMyAdmin | Database administration and schema import |
| VS Code | Source code development |

## Architecture

Browser (HTML/CSS) → Apache/PHP → MySQL/MariaDB → PHP response → Browser.

The database contains five related tables: users, profiles, reservations, wellness_logs, and announcements. The included SQL export contains schema only, not student records.

## Local installation (Windows / XAMPP)

1. Install XAMPP with PHP 8 and MySQL/MariaDB support (including mysqli). Start Apache and MySQL.
2. Download or clone this repository into your XAMPP `htdocs` directory as `bandletics-appointment-scheduler`.
3. Open `http://localhost/phpmyadmin/`. Create a new database named `athlete_scheduler` (use a fresh local environment; do not overwrite an existing database).
4. Select the new database, click Import, and import `database/athlete_scheduler.sql`.
5. Copy `db.example.php` to `db.php`. Set your local database username and password. Prefer a dedicated database user with only SELECT, INSERT, and UPDATE privileges on this database. For an isolated default XAMPP installation, the local root account may have an empty password; do not use that configuration in production.
6. Open `http://localhost/bandletics-appointment-scheduler/` and register a fictional test account.
7. To test the administrator interface, use phpMyAdmin to change the role of your own fictional test account to `admin`, then log out and back in. No default admin credentials are provided.
8. Optionally add authorized `athletics.jpeg` and `banner.jpeg` files to `images/` for local branding.

## Suggested functional tests

Register and log in; update a profile; submit a field and weight room reservation; try the same facility/date/time twice; submit a fictional wellness log; approve or deny a reservation using a test administrator; post an announcement; log out and verify protected pages redirect. These are manual test instructions, not a claim that the tests have passed.

## Security and privacy

This is a local academic prototype, not production-ready. See [SECURITY.md](SECURITY.md) for limitations. Use fictional data only. Never commit `db.php`, database dumps containing records, or screenshots showing personal information.

## Future improvements

Calendar views, wellness charts, mobile layout improvements, reminders, stronger authorization and privacy controls, and database-enforced booking conflict prevention.
