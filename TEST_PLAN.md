# Test Plan

Test environment: XAMPP, PHP 8.2+, MySQL, Chrome.
Demo password: `Password123!`

| ID | Area | Scenario | Steps | Expected | Status |
|---|---|---|---|---|---|
| 1 | Registration | Happy path | Register unique username/email and valid password | Account created and login succeeds | |
| 2 | Registration | Duplicate data | Register with existing username or email | Clear duplicate-account error | |
| 3 | Registration | Weak password | Submit password under 8 characters | Server/client validation stops registration | |
| 4 | Login | Happy path | Log in using seeded `slyvie` account | Redirect to dashboard | |
| 5 | Login | Failure path | Enter wrong password | Invalid credentials message | |
| 6 | CSRF | Tampered token | Submit a POST with missing/changed token | Request is rejected with 403 | |
| 7 | Couple CRUD | Create/edit/delete | Create, edit, and delete own couple profile | Each action updates database and shows feedback | |
| 8 | Vendor CRUD | Admin create/edit/delete | Log in as admin and manage a vendor | Vendor CRUD succeeds | |
| 9 | Vendor security | Non-admin create | Log in as couple and submit vendor POST | Administrator access is denied | |
| 10 | Booking CRUD | Create/edit/delete | Create booking for own couple, update status, delete it | All operations succeed | |
| 11 | Live search | Fetch JSON | Search "lens" on Vendors page | Matching JSON vendor appears without reload | |
| 12 | JSON API | Empty query | Call `api/vendors_search.php?q=lens` | HTTP 200 JSON with success and vendor array | |
| 13 | XSS | Unsafe input | Enter `<script>` in a text field | Text is escaped and script does not execute | |
| 14 | SQL injection | Login/search input | Enter `' OR 1=1 --` | Login fails and search returns no unsafe query | |
| 15 | Account CRUD | Update/delete | Update account details, then delete account | Account updates; delete removes account and session | |
| 16 | Responsive UI | Mobile width | Open pages at 375 px width | Navigation and tables/forms remain usable | |
