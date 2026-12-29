# OrgShirt – Functional Requirements Fix Pack

This copy contains code updates based on `Failed Functional Requirements` (checked Dec 28, 2026).

## Addressed requirements
- FR-01: `username` is now mass assignable on the User model, so registration can persist it.
- FR-04: Create User form and controller use matching role values; email is optional and a unique local placeholder email is generated when omitted.
- FR-05: the `EnsureUserIsActive` middleware is registered on the web middleware group, checks the current database account status on each request, and logs out deactivated users on their next request.
- FR-07: campaign listing reads `available_sizes`.
- FR-09: student campaign listing is filtered against the student's stored department; direct order submissions are checked server-side and a blank student department cannot claim another department.
- FR-10: Laravel timezone is set to `Asia/Manila`; deadline checks use the configured timezone.
- FR-16: My Orders includes a receipt re-upload form and route; uploads are tied to the signed-in student's order and cannot exceed the remaining balance.
- FR-19: Record Payment form uses the correct route and `amount_paid` field.
- FR-24: Reject Payment form uses the correct `/admin/payment/{id}/reject` route.
- FR-29: size tally is filtered by `shirt_campaign_id` when the campaign is selected, not by design title.
- FR-30: Order Status values are rendered in the print view, while interactive controls remain screen-only.

## Setup
1. Extract this ZIP into a new folder. Keep your original project and database backup unchanged.
2. Copy `.env.example` to `.env`.
3. Set the database connection values in `.env` for your local MySQL/MariaDB database.
4. From the project folder, run:
   - `composer install` (only if `vendor/` is missing or incomplete)
   - `php artisan key:generate`
   - `php artisan migrate`
   - `php artisan storage:link`
   - `php artisan optimize:clear`
5. Start the local server using your usual XAMPP/Laravel setup.

## Important verification
The fixes are code-level changes. The ZIP has not been executed against your actual database or browser, so please test with a copy of your database first. In particular, verify all 11 FR items using separate test accounts and campaigns:
- BSIT student, BSBA student, and student with no department
- admin-created Student and Treasurer accounts
- cash payment, GCash proof approval/rejection, and second receipt upload
- two campaigns with the same title but different IDs
- deadline at the end of the Philippine calendar date
- printed dashboard preview

Do not run migrations on your only database copy. Back it up first.
