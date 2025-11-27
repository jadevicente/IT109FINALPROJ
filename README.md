you must install these:
1. PHP 8.1+

Download from:
https://www.php.net/downloads.php

2. Composer

Download from:
https://getcomposer.org/download/

3. XAMPP 
XAMPP  → includes Apache + MySQL need e start

next step
Inside the project folder:
                            composer install

next 
Generate App Key
Important for encryption/sessions:
                                    php artisan key:generate


next
Setup Database:
                Open phpMyAdmin -> create database named it109-google_auth

Setup/modify and sa .env, configure these:
                                            DB_DATABASE=it109-google_auth
                                            DB_USERNAME=root
                                            DB_PASSWORD=

Run Database Migrations
                        php artisan migrate ---> php artisan migrate --seed


crucial step
Setup Google Authentication pagbase lang sa guide ni sir

PAG GOODS NA ANG OAuth Client ID
set up dayun base sa imohang id, secret etc
                                      example:  GOOGLE_CLIENT_ID=yourclientid
                                                GOOGLE_CLIENT_SECRET=yoursecret
                                                GOOGLE_REDIRECT=http://localhost:8000/auth/google/callback

LAST STEP
Run Laravel Development Server
Start backend:
                php artisan serve