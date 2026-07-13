Auth pages added:
- `app/Http/Controllers/AuthController.php`
- `app/Http/Requests/Auth/LoginRequest.php`
- `app/Http/Requests/Auth/RegisterRequest.php`
- `resources/views/login.blade.php`
- `resources/views/register.blade.php`
- `resources/views/layouts/masterblade.blade.php`
- `routes/web.php`
- `database/migrations/2026_07_13_120000_add_auth_profile_fields_to_users_table.php`

Validation uses custom messages, login uses DB-backed auth, and registration creates hashed users.

Styling fix:
- The master layout loads Tailwind CSS v4 from the official Play CDN.
- Auth pages do not require Vite or a frontend build command.
- Login and registration use a responsive light theme with accessible form and error colors.

Authenticated home:
- `HomeController@index` loads active products and user order/cart counts.
- `/home` is auth-protected; `/dashboard` redirects to it for compatibility.
- Successful login and registration redirect to `home`.
- The shared layout shows a responsive authenticated navbar and POST logout.
- `HomePageTest` covers auth protection, home rendering, dashboard redirect, and logout.

Project constraint:
- Team migration files must remain unchanged and no new migrations may be added.
- OTP and invitation tokens use expiring hashed cache entries to fit the existing schema.

Implemented modules:
- OTP verification/resend, login alerts, active/role/profile middleware, and admin/order seeders.
- Public catalog search/filter/share, cart, transactional checkout, and customer orders.
- Admin dashboard, category/product/image/order/customer management and queued notifications.
- Customer profile, profile image, password, addresses, and signed invitation password setup.
- OTP queue payloads are encrypted; OTP hashes and cooldowns are cache-backed.
- Order status transitions follow pending through delivered, with controlled cancellation.
- `verification.notice` aliases the custom OTP page for Laravel's `verified` middleware.
- `/` is the customer home, `/admin` is the Super Admin dashboard, and legacy `/home` redirects to `/`.
- Customer sessions are redirected from `/admin` with an authorization message instead of a raw 403.
- Guests opening `/admin` are redirected to `/admin/login`; only active Super Admin credentials are accepted.
- Normal login no longer redirects to OTP; email notifications use the database queue and dispatch after commit.
- Local `APP_URL` matches `127.0.0.1:8000`, so public-disk product images generate valid URLs.
- `QueuedEmailTest` guards queued delivery for all mail notifications and the product broadcast job.
- After queue configuration changes, run `php artisan queue:restart`; workers are long-lived and otherwise retain stale settings.
