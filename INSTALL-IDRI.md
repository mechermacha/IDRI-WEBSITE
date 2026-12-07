# IDRI Laravel project: run it

This folder is a complete Laravel 13 project with the IDRI website code already inside.
It does not include `vendor/` (the PHP libraries). `composer install` downloads them.

Needs: PHP 8.3+, Composer, MySQL (or MariaDB).

1. Install the libraries
       cd IDRI
       composer install

2. Create the database (change the user if you do not use root)
       mysql -u root -p -e "CREATE DATABASE idri CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

3. Copy `.env.example` to `.env` and run `php artisan key:generate`. Then set DB_USERNAME and DB_PASSWORD for your MySQL user.
   Also change IDRI_ADMIN_EMAIL and IDRI_ADMIN_PASSWORD.

4. Create the tables and the starting data
       php artisan migrate --seed

5. Start the site
       php artisan serve
   Open http://127.0.0.1:8000
   Staff login: http://127.0.0.1:8000/login  (then Admin area, then New announcement)

Reset the database during development: php artisan migrate:fresh --seed

Seeded example managers: manager.construction@idri.test, manager.roofing@idri.test,
manager.finishing-furniture@idri.test (same password as the admin). Remove them before launch.

What is built: public site (home with announcements, departments, projects, furniture, careers,
tenders, about, contact, settings), left Menu drawer, Kiswahili/English, Light/Dark, staff login,
admin area for announcements and contact messages.
Not built yet: customer accounts, service requests, recruitment applications, tenders workflow,
quotations, invoices, furniture orders, admin screens for projects and furniture.
