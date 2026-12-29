# OrgShirt v3 (gckasoho)

Campus organization t-shirt ordering and payment management system built with **Laravel 13**, **PHP 8.5**, and **MySQL**.

## Requirements
- PHP 8.5+
- Composer
- MySQL / MariaDB (via XAMPP)
- Node.js & npm (optional, for frontend assets)

## Setup Instructions
1. Clone the repository:
   `git clone https://github.com/marlithalbarida/gckasoho-orgshirt-v3.git`
   `cd gckasoho-orgshirt-v3`
2. Install dependencies:
   `composer install`
3. Configure environment variables:
   `copy .env.example .env`
   `php artisan key:generate`
   Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match your local MySQL setup.
4. Import the sample database:
   - Create a MySQL database in phpMyAdmin.
   - Import `database/orgshirt_v3_db.sql`.
5. Prepare storage and run the server:
   `php artisan storage:link`
   `php artisan serve`
   Open `http://127.0.0.1:8000` in your browser.

## Notes
- Sample/dummy records are included in `database/orgshirt_v3_db.sql` for demonstration purposes (no real credentials, API keys, or live student PII).
- `.env` and `vendor/` are intentionally excluded via `.gitignore`.
