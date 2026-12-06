NEXORA store - setup
=====================
FRESH INSTALL (XAMPP)
1. Copy this folder to C:\xampp\htdocs\nexora and start Apache + MySQL.
2. phpMyAdmin > Import > database/ecommerce_db.sql   (creates everything, with sample data)
3. Store: http://localhost/nexora/
   Admin: http://localhost/nexora/admin/login.php  (admin / admin123 - created on first visit)

ALREADY IMPORTED AN OLDER VERSION?  In phpMyAdmin > ecommerce_db > Import, run in order (skip ones already run):
   database/update_v3.sql, update_v4.sql, update_v5.sql   (v5 adds ads, addresses, settings, password reset)
   database/update_v6.sql   (coupon minimum order + expiry, product image gallery) - run ONCE
   database/update_v7.sql   (product colours) - run ONCE
   database/update_v8.sql   (delivery note on orders) - run ONCE
   database/update_v9.sql   (brand logos, colour-specific images, size/storage options, back-in-stock alerts) - run ONCE

BEFORE GOING LIVE
1. config/database.php: set your hosting DB name, user and a strong password.
2. Import the SQL on the hosting database (phpMyAdmin / cPanel).
3. Log in to /admin, open Profile and change the admin password. Open Settings and set store name,
   currency, shipping fee, free-shipping amount, email and phone.
4. Turn on HTTPS (SSL) on your domain.
5. config/app.php: keep DEBUG_RESET_LINK = false on the live site.
6. Password-reset emails use PHP mail(); make sure your hosting can send mail (or ask host to enable it).
7. Admin > Products: upload real product photos. Admin > Ads: create banners and popups.
8. Edit the wording of Privacy, Terms, Shipping and Returns in includes/static.php for your business.
9. Make sure the uploads/ folder is writable by the server.

SETTINGS TO FILL IN (Admin > Settings)
- WhatsApp number: the green chat button shows on every page (bottom right). Add your number so customers reach YOU.
- Guest checkout: allow customers to order without an account (default ON) or require login
- Google Analytics ID (optional)
- Store name, currency symbol, shipping fee and free-shipping amount
- Contact email/phone, WhatsApp number (shows a chat button), Instagram/Facebook links
- Bank / wallet payment instructions: if filled, customers can choose bank transfer at checkout (you confirm payment manually)
- Send emails: turn ON only when your hosting can send mail (order confirmations, status updates)

STORE STRUCTURE
- The store is organised by BRAND: the menu, home page and footer list your brands; each brand page shows only its products.
- Admin > Brands: add a brand (optional logo). A brand appears on the store once it has at least one product.
- Admin > Products > edit: Colours (with several photos each), Gallery (assign each image to a colour or All colours), Options (size/storage with their own prices).

PHOTOS
- Uploaded photos are automatically resized (max 1600px) and compressed. This needs PHP GD (enabled by default in XAMPP and most hosts).
- If a big photo does not upload, your host's upload limit is too small. Ask the host to raise upload_max_filesize / post_max_size (php.ini), e.g. to 20M.

CONNECTION / ERRORS
- If a customer loses internet, a red banner appears, buttons show a spinner/clear message, and an offline page is shown (offline.html + sw.js). The service worker needs HTTPS (or localhost) - keep sw.js and offline.html in the main folder.
- If the database is down or a PHP error happens, visitors see a friendly page (not a blank screen). Technical details are written to the PHP error log only.

NOTES
- The browser tab shows the NEXORA icon and the page name (e.g. 'Smartphones | NEXORA').
- sitemap.php lists all products/categories for Google. Submit it in Google Search Console.
- Admin > Orders can search and export orders to CSV.
- Payment: Cash on Delivery only. No online payment gateway is included.
- Ads: banners show on homepage/shop; one popup shows once per visitor per 24h. Views and clicks are counted.
