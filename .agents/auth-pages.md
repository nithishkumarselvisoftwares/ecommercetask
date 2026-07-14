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
- Team migration files should remain unchanged unless a missing production table blocks auth; `password_reset_tokens` now needs to exist.
- OTP and invitation tokens use expiring hashed database/cache entries to fit the existing schema.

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
- Customer login now requires an emailed OTP before the session is established.
- Forgot password now uses a database-backed OTP reset flow with no new migration.
- Admin has its own forgot-password flow under `/admin/forgot-password`, and reset emails go only to the matching Super Admin email.
- Admin now has a queued promotional broadcast email composer for all users with email addresses.
- Broadcast emails are queued through an admin-only composer page and delivered in chunks to all database users with email addresses.
- Registration, profile, and address forms now normalize phone numbers with a selectable country code.
- Registration password field now has an eye-toggle for show/hide.
- Brand system now uses Bluriz Commerce everywhere: logo asset, favicon, splash animation, navbar mark, and email header.
- Splash overlay now appears on customer, admin, and welcome screens.
- Customer navbar now includes semantic search plus a floating help bot that highlights key areas with captions.
- Semantic search launcher now uses a compact search icon button and the modal uses a floating-label input.
- The help bot now includes a customer-side chat panel with quick replies, guided answers, and highlight actions.
- Bot replies can now auto-navigate to key pages like home, products, cart, orders, and profile.
- Quick-reply search now opens the search modal directly instead of highlighting the search icon.
- Local `APP_URL` matches `127.0.0.1:8000`, so public-disk product images generate valid URLs.
- `QueuedEmailTest` guards queued delivery for all mail notifications and the product broadcast job.
- After queue configuration changes, run `php artisan queue:restart`; workers are long-lived and otherwise retain stale settings.
- Admin order status updates now respond with JSON for AJAX, so the order page updates without a refresh while still keeping the normal redirect fallback.
- Order status change emails still send to the customer after every successful transition, including the delivered state.
- Delivered customer orders now expose a receipt page plus a downloadable HTML receipt from order history and order details.
- Shared notification emails now use the Bluriz Commerce brand mark instead of the default Laravel logo.
- Admin broadcast emails now support optional header and footer image URLs in addition to subject, headline, body, and CTA button fields.
- Promotional broadcast mail now renders through a dedicated branded email template so the header/footer images appear in the email content.
- Customer-facing order and profile status labels now auto-refresh with polling, so admin changes appear without a browser refresh on home, profile, order history, order detail, and receipt pages.
- Common admin and customer action controls now use reusable SVG icon buttons with hover-revealed labels for view, edit, delete, and download actions.
- Address editing continues through the profile address edit route, and the address list now uses icon actions for edit/delete.
- Admin customer invitations require only email; optional name/phone remain nullable and every invited account starts inactive.
- Invitation links use hashed, expiring database tokens; setting a password verifies the invited email and activates the account atomically.
- Profile completion checks required name, phone, and first delivery address on login/home access, rendering only fields that are still missing.
- Admin customer actions use padded amber view/edit icons and a confirmed red delete action; order-linked customers remain safely deactivated instead of deleted.
- Admin action icons keep a fixed size and show external hover/focus tooltips without expanding rows; the admin sidebar uses a larger wide brand logo.
- Environment defaults now identify the application as Bluriz Commerce, so config-driven navbar and page titles never display Laravel.
- The branded notification email template renders standard intro/outro line data instead of an unavailable slot, preventing queued login and OTP mail failures.
- Admin broadcast header/footer artwork now uses validated optional file uploads, stored on the public disk and converted to stable URLs before queue dispatch.
- The admin sidebar brand link and logo fill the available width as a square; a square white backdrop masks the source SVG's rounded transparent corners.
- The admin panel uses a dedicated square logo with a sidebar-matched background; customer and email logo assets remain unchanged.
- The shared splash uses GPU-friendly perspective transforms for a smooth 3D receding zoom exit, with a reduced-motion fade fallback.
- The splash runs for roughly 1.9 seconds with a strong depth zoom and three independently rotating 3D loading rings around the logo.
- Standard notification emails now use framework-compatible Markdown components, preventing activation emails from exposing indented HTML tags as text.
- Admin customer creation restores soft-deleted customer rows before issuing a fresh inactive-account invitation, avoiding unique email collisions.
- Checkout displays complete multi-address cards with phone details, enforces one selected address, and supports checkout-aware address creation/editing with safe return routing.
- Editing an address already referenced by an order creates a new active version and soft-deletes the old one, preserving historical order delivery data.
- Customers can cancel pending/confirmed unpaid orders with a reason; cancellation is transactional, restores stock once, notifies by email, and updates live controls.
- Newly placed orders show a dismissible full-screen animated confirmation after the shared splash completes.
- On order details, the customer cancellation control is positioned at the bottom of the Products card.
- Order placement/status emails use a branded detailed template with product image, SKU, quantity, snapshot pricing, totals, payment, delivery phones/address, transition, and cancellation data.
- Email headers consistently show “Bluriz Commerce” with a blue verified check badge; sender naming and automated-response suppression headers are standardized for cleaner delivery.
- Promotional broadcasts exclude opted-out users and include signed visible plus RFC one-click unsubscribe links/headers to improve compliance and deliverability.
- Email logos use an embedded PNG CID and order product images use embedded MIME CID parts, so external inboxes do not depend on localhost/public image URLs.
- Order placement/status/cancellation can queue WhatsApp Cloud API utility-template updates with recipient normalization, full order details, retries, and optional uploaded image headers; integration remains disabled until Meta credentials/template approval are configured.
- Product details now provide an SVG Buy Now action that adds the selected quantity and opens the cart; cart update/remove actions use accessible fixed-size SVG controls with external tooltips.
- The customer help bot now sits above the navbar in a viewport-safe dialog, closes by SVG button/backdrop/Escape, safely renders messages, and answers expanded intent-matched store questions before guided navigation.
- Admin categories support nested subcategories without schema/model additions by storing a validated materialized hierarchy path in the existing unique slug; creation, moving, descendant path updates, cycle checks, and safe deletion are supported.
- Admin products can now be created or updated only under subcategories; both dropdown queries and database-backed request validation reject top-level categories.
- Promotional broadcasts use the Markdown mail renderer and pass body copy as `content` instead of Laravel mail's reserved `message` view variable, preventing queued template rendering failures.
- Promotional broadcast header/footer uploads are passed as storage paths and embedded as inline CID MIME parts, so inboxes never depend on inaccessible localhost image URLs.
- Home displays top-level category images in a horizontal scroll strip; category pages show direct subcategories below the navbar and products from the full subtree, while admin categories are separated into one hierarchy table per main category.
- Admin category tables and their rows support drag placement with CSRF-protected AJAX persistence in the existing database cache; saved placement also controls Home and customer subcategory ordering without schema changes.
- The Home category image scroller is positioned immediately before the Fresh picks/latest-products section, after the account overview.
- Home dynamically loads supported images from `public/caressol_images` into a responsive carousel directly before the Browse products/View activity buttons, with smooth GPU transitions, autoplay pause, arrows, dots, swipe, lazy loading, and reduced-motion support.
- The Home shopping summary is kept in the upper hero row, while the carousel uses the full centered content width below it and remains directly above the action buttons.
- Carousel banners preserve their native 1672:941 aspect ratio and use contain sizing, preventing laptop displays from cropping any part of an image.
- The 16:9 Home carousel forces `intro.mp4` first and `orderstatus.mp4` last; videos autoplay muted without controls, advance on completion, and replay when the continuously cycling carousel returns to them.
- The Home hero no longer renders the duplicate shopping-summary card; shopping statistics remain available in the account overview below.
- Home hero typography and spacing are compact, while the carousel uses the full responsive 16:9 width and natural height with uncropped contained media.
- The Home carousel can expand beyond the standard content column up to 1440px and uses a slightly wider 2:1 desktop frame to reduce height while preserving complete contained media.
- Carousel media has no backdrop or gradient overlay; only the navigation arrows and indicator buttons remain over the images/videos.
- The Home welcome badge, heading, and greeting are positioned after the Browse products and View activity buttons.
- The Home carousel spans the full viewport width edge to edge, while buttons and other content remain aligned to the centered page container.
- The full-width carousel uses a slightly shorter 21:10 desktop frame while retaining 16:9 on mobile and uncropped contained media.
