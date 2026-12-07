# IDRI website

Laravel 13 website for IDRI: construction, roofing, finishing and furniture.
Release 1 of the SRS: public site, announcements posted by admins, projects, furniture catalogue,
contact form, Kiswahili/English, Light/Dark, staff login and admin area.

## Run it (PHP 8.3+, Composer, MySQL)

    git clone https://github.com/mechermacha/IDRI-WEBSITE.git
    cd IDRI-WEBSITE
    composer install
    cp .env.example .env
    php artisan key:generate
    mysql -u root -p -e "CREATE DATABASE idri CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    # edit .env: DB_USERNAME, DB_PASSWORD, IDRI_ADMIN_EMAIL, IDRI_ADMIN_PASSWORD
    php artisan migrate --seed
    php artisan serve

Open http://127.0.0.1:8000. Staff login: /login, then Admin area, then New announcement.
More notes are in INSTALL-IDRI.md.
