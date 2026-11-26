# Stage 2: Module 2 (Data Presentation)

## Update your project, then rebuild the database
Extract this zip over your project folder (do not overwrite your `.env`). In the Laragon terminal:
```
cd C:\laragon\www\spamast-ssg-system
composer install
php artisan optimize:clear
php artisan migrate:fresh --seed
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=DemoDataSeeder
php artisan serve
```
`migrate:fresh` wipes old test accounts. Admin: admin@spamast.edu.ph / Admin@12345.
Sample Officer: officer@spamast.edu.ph, Adviser: adviser@spamast.edu.ph, all sample accounts use Student@12345.
Sample students log in with e.g. juan.delacruz@student.spamast.edu.ph / Student@12345.

## Prompts covered
2.0.1-2.0.3 tables and models - 2.0.4 DemoDataSeeder - 2.1.1 Institute/Program (Query Builder)
2.2.1 Officer students - 2.3.1 relationships - 2.3.2 events - 2.3.3 check-in availability
2.3.4 student check-in/out - 2.3.5 attendance management - 2.3.6 fines - 2.3.7 report - 2.3.8 role views

## What to test (and screenshot for the report)
| Report ID | How to test |
|---|---|
| R2.1 | phpMyAdmin: list of tables + Designer (relationship diagram) |
| R2.2 | `students` table rows (20) + sign in as the sample Officer |
| R2.3 | Admin > Institutes / Programs: search; try deleting an institute that has programs (error) |
| R2.4 | Officer > Students: filter by institute/program; add a student; log in as them (password = student no.) |
| R2.5 | Officer > Events > New: one whole-day (2 sessions) and one half-day (1 session); check `event_sessions` rows |
| R2.6 | Manual event: Officer clicks Open/Close Check-in; check `check_in_open` changes in the table |
| R2.7 | Student event page: Check In (twice = message), Check Out before check-in = rejected |
| R2.8 | Officer corrects a time on Attendance; Adviser sees filters but no edit controls |
| R2.9 | Whole-day student with 2 of 4 scans, fine 50 = shows P100.00 |
| R2.10 | Report page; confirm one total with a SQL query; Print preview |
| R2.11 | Same event as Officer, Adviser, Student; Upcoming and Past tabs |

Tip for a Student to check in on a scheduled event: set the event date to today and a time window that includes the current time (or use a manual event and press Open Check-in).

## Notes for the Deviations table
- Check-out before check-in shows a friendly error message instead of a 404 (`firstOrFail`).
- Sidebar items Attendance, Fines and Announcements still use `#` until Prompt 3.8 (they are per-event pages, reachable from each event).
- Old sample data from Stage 1 is replaced when you run `migrate:fresh`.
