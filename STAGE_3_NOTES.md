# Stage 3: Module 3 (Advanced Features and External Services)

## Update your project
Extract this zip over your project folder (keep your `.env`). In the Laragon terminal:
```
cd C:\laragon\www\spamast-ssg-system
composer install
php artisan storage:link
php artisan optimize:clear
php artisan migrate:fresh --seed
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=DemoDataSeeder
php artisan serve
```
`storage:link` is required once, so uploaded photos and attachments can be opened in the browser.
If you do NOT want to wipe your data, skip `migrate:fresh`: Stage 3 adds no new tables.

Add to `.env` if missing (already in .env.example): `WEATHER_LAT=6.41` and `WEATHER_LON=125.61`.
Requires internet and the PHP curl extension for the weather widget.

## Prompts covered
3.1.1 session filters + flash messages - 3.2.1 cached dashboard stats - 3.3.1 profile photo
3.3.2 announcements - 3.4.1 Str helpers - 3.5.1 fine summary (Support Collection)
3.6.1 helpers - 3.7.1 WeatherService - 3.7.2 weather widget - 3.8 links and redirections

## What to test (and screenshot)
| Report ID | How to test |
|---|---|
| R3.1 | Attendance page: pick an institute, leave, come back (still applied), press Clear Filters |
| R3.2 | Officer dashboard, add an event, dashboard count updates at once. Admin dashboard counts |
| R3.3 | Profile: upload photo (shows in the top bar), upload another (folder storage/app/public/avatars keeps one file), upload a PDF (error) |
| R3.4 | Officer: Announcements > New with a PDF. Student/Adviser: open it. Latest 3 on dashboards |
| R3.5 | Event page shows "Half Day"; long announcements are shortened; names have no double spaces |
| R3.6 | Report page "Fine summary" grand total equals the Fines page total for the same event |
| R3.7 | Fines and report pages show amounts like P1,234.00 |
| R3.8 | Any dashboard shows weather. Turn off internet, run `php artisan cache:clear`, reload: "Weather is currently unavailable", page still loads |
| R3.9 | `php artisan route:list --except-vendor` and search the editor for `href="#"` (none left) |

## Where each Laravel topic lives (for the T1-T13 table)
T1 LoginController@login/logout - T2 EnsureUserHasRole@handle + bootstrap/app.php
T3 AppServiceProvider@boot (Gates) + UserPolicy@delete - T4 ReportController@show (DB::table joins)
T5 Officer\StudentController@index - T6 Student.php, Event.php, Program.php
T7 AttendanceController@index (session filters) - T8 DashboardController (Cache::remember) + DashboardCache::forgetAll
T9 ProfileController@update (Storage) - T10 User@getFullNameAttribute + Str::limit/headline in views, Officer\AnnouncementController@storeAttachment
T11 ReportController@show (fine summary collect/groupBy/map/sum) - T12 route(), old(), filled(), abort_unless(), now(), today(), data_get() across controllers/views
T13 app/Services/WeatherService@fetch (Http::timeout(3), ConnectionException)

## Notes for the Deviations table
- Sidebar Attendance and Fines tabs list events first (they are per-event pages), then open the chosen event.
- The default Laravel welcome.blade.php was removed (it was unused).
