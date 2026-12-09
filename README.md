# EverPlan — Online Wedding Planning System

**Student:** BANKUNDIYE SLYVIE  
**Registration number:** 224013635

A vanilla HTML5, CSS3, JavaScript, PHP, and MySQL wedding planning system.

## Features

- Registration and login with `password_hash()` / `password_verify()`
- CSRF protection, output escaping, server-side validation, and PDO prepared statements
- Session-based authentication and role-based administrator access
- Full CRUD for users, couple profiles, vendors, bookings
- JSON live vendor search using `Fetch` and `api/vendors_search.php`
- Responsive layout without frameworks

## Setup

1. Install XAMPP with Apache and MySQL.
2. Place this folder in `C:\xampp\htdocs\Online_wedding`.
3. Start Apache and MySQL.
4. Import `schema.sql`, then `seed.sql`, using phpMyAdmin or MySQL CLI.
5. Open `http://localhost/Online_wedding/`.

Database configuration is in `config/database.php`:

- Host: `127.0.0.1`
- Database: `online_wedding`
- Username: `root`
- Password: *(empty)*

## Demo accounts

The seeded accounts all use password `Password123!`.

| Account | Email | Role |
|---|---|---|
| admin | admin@everplan.test | Admin |
| slyvie | slyvie@everplan.test | Couple |

## Main routes

| Route | Purpose |
|---|---|
| `index.php` | Landing page |
| `register.php` | Create user account |
| `login.php` | Login |
| `dashboard.php` | Planning overview |
| `couples.php` | Couple profile CRUD |
| `vendors.php` | Vendor CRUD (admin) and search |
| `bookings.php` | Booking CRUD |
| `account.php` | User account update/delete |
| `api/vendors_search.php?q=lens` | JSON vendor search |

## Security notes

- Every mutating form has a session CSRF token.
- Dynamic output uses `htmlspecialchars()` through `e()`.
- SQL parameters use PDO prepared statements.
- Passwords use PHP's Argon2-compatible `password_hash()` API.
- Sessions are regenerated after login and destroyed on logout.

## Test evidence

Run the demo in Chrome at desktop and mobile widths. Use the test plan in `TEST_PLAN.md` and record Pass/Fail plus screenshots or a screen recording.
