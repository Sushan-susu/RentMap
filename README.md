# RentMap

A PHP and MySQL room-rental listing application. Users can browse accommodation listings, filter by location/status/type, view details, and submit room information with photos.

> **Status:** Student project / development prototype. An initial security and reliability cleanup is being applied. It has not yet been runtime-tested on a configured PHP/MySQL server or independently security-reviewed; do not treat it as production-ready until the checklist below is complete.

## Stack
- PHP 8+
- MySQL 5.7+ or MariaDB
- HTML, CSS and JavaScript
- XAMPP for local development

## Features
- Browse room listings and view details
- Search by owner/location and filter by room type/availability
- Submit listing details and three room photos
- Prepared SQL statements, HTML output escaping and CSRF tokens
- Server-side image MIME/size validation and randomized filenames
- Contact form handler (mail delivery requires server configuration)

## Local setup (XAMPP)
1. Install XAMPP and start Apache and MySQL.
2. Place the repository in the XAMPP web root, usually `C:/xampp/htdocs/RentMap`.
3. Import `database/schema.sql` using phpMyAdmin.
4. Set `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME` environment variables if defaults do not match. Defaults: `127.0.0.1`, `root`, empty password and `room_rent_system`.
5. Ensure `uploads/` exists and is writable by PHP.
6. Open `http://localhost/RentMap/`.

The app expects the database to exist; it does not create databases on every page request.

## Contact form
Set `CONTACT_EMAIL` on the server and configure PHP mail transport. Many shared hosts require SMTP; configure SMTP credentials outside source control. Until configured, the form displays a setup message.

## Before public hosting
- Configure secrets through environment variables; never commit credentials.
- Use HTTPS and a least-privilege database user.
- Verify upload restrictions on the actual web server. The included `.htaccess` is for Apache; Nginx needs equivalent server rules.
- Review/remove personal information in sample photos and old Git history.
- Configure SMTP, backups, monitoring, and abuse/rate limiting.
- Test the full workflow on the target host and review server logs.
- Add a suitable license before allowing reuse.
