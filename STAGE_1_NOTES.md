# Stage 1: Baseline repair + Module 1 (Authentication and Authorization)

## Run it (Laragon terminal, inside this folder)
```
composer install
copy .env.example .env        (macOS/Linux: cp .env.example .env)
php artisan key:generate
```
Create an empty MySQL database named `spamast_ssg` in phpMyAdmin, check DB_* in `.env`, then:
```
php artisan optimize:clear
php artisan migrate:fresh --seed
php artisan db:seed --class=AdminSeeder
php artisan serve
```
Admin login: admin@spamast.edu.ph / Admin@12345 (local lab only).

## Prompts covered
1.1.1 login repair - 1.1.2 profile - 1.1.3 role redirects - 1.2.1 role middleware and routes
1.3.1 gates and policy - 1.3.2 layout and dashboards - 1.3.3 AdminSeeder - 1.3.4 Admin user management

## Not an official guide prompt (list it under Deviations)
The group base lacked the roles table, first/last-name users, and working login/logout/register.
These were rebuilt to match what the guide assumes. Old group code is kept in `legacy_group_work/`.

## Theme
Black and purple (dark UI), applied to the landing, login, register and app layout.

## Quick test
| Signed in as | Open | Expect |
|---|---|---|
| Guest | /officer/dashboard | redirect to /login |
| Student | /admin/dashboard | 403 |
| Officer | /officer/dashboard | opens |
| Adviser | /login | redirect to /adviser/dashboard |
