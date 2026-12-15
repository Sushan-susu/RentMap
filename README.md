# RentMap 🏠

A web-based house and room rental management system built with **PHP, MySQL, HTML, CSS, and JavaScript**. RentMap provides a simple interface for browsing rental listings, filtering available rooms, viewing property details, and submitting room information with photos.

> **Project status:** Student project / development prototype. The code has received an initial cleanup, but the application has not yet been fully runtime-tested on a configured PHP/MySQL server or independently security-reviewed. It is **not production-ready** until the deployment and testing checklist is completed.

## ✨ Features

- Browse available room and house rental listings.
- Filter listings by location, room type, and availability/status.
- View individual room details.
- Submit rental listings with up to three photos.
- Use prepared SQL statements for database writes.
- Apply HTML output escaping and CSRF tokens in supported forms.
- Validate uploaded image MIME types and file sizes on the server.
- Store uploads using randomized filenames.
- Submit contact messages (requires mail configuration on the hosting server).

## 🧰 Technology stack

| Layer | Technology |
|---|---|
| Backend | PHP 8+ |
| Database | MySQL 5.7+ or MariaDB |
| Frontend | HTML, CSS, JavaScript |
| Local development | Apache + PHP + MySQL (for example, XAMPP) |

## 🚀 Getting started

### Requirements

- PHP 8 or later
- MySQL 5.7+ or MariaDB
- A web server configured for PHP (Apache is used in the included local-development example)
- PHP extensions required by your environment, including MySQLi and file upload support

### Installation

1. Clone or download this repository.
   ```bash
   git clone https://github.com/Sushan-susu/RentMap.git
   ```
2. Configure a local PHP/MySQL environment. XAMPP is one option; another Apache/Nginx + PHP + MySQL setup can also be used.
3. Place the project in your web server's document root. For a typical XAMPP installation, use `C:/xampp/htdocs/RentMap`.
4. Start the web server and database service.
5. Create the database and import the schema from `database/schema.sql` using phpMyAdmin or the MySQL command line.
6. Configure the database connection using environment variables:
   - `DB_HOST` — defaults to `127.0.0.1`
   - `DB_USER` — defaults to `root`
   - `DB_PASS` — defaults to an empty password
   - `DB_NAME` — defaults to `room_rent_system`
7. Make sure the `uploads/` directory exists and is writable by the PHP process.
8. Open the project in your browser. With the default XAMPP folder, visit:
   ```
   http://localhost/RentMap/
   ```

The database must be created before using the application. The application does not create the database automatically on each page request.

## ✉️ Contact form configuration

The contact form requires a server-side `CONTACT_EMAIL` environment variable and a working PHP mail transport. Some hosting providers require SMTP configuration. Keep SMTP credentials outside the repository and configure them securely on the server. Without mail configuration, the form may display a setup message rather than deliver email.

## 🔐 Deployment and security checklist

Before hosting RentMap for real users:

- [ ] Configure database credentials and other secrets through environment variables; never commit real credentials.
- [ ] Use HTTPS.
- [ ] Use a dedicated database account with only the permissions the application needs.
- [ ] Confirm that uploaded files cannot execute as scripts. The included `.htaccess` applies to Apache; configure equivalent restrictions separately for Nginx or other servers.
- [ ] Review uploaded/sample images and repository history for personal information or accidentally committed secrets.
- [ ] Configure and test contact-form email delivery.
- [ ] Add appropriate upload limits, abuse protection, and rate limiting.
- [ ] Test listing creation, filtering, details pages, uploads, and contact flows on the actual hosting environment.
- [ ] Review server logs and arrange regular database backups.
- [ ] Complete a security review before using the application with real users.

## 📁 Project structure

```
RentMap/
├── database/
│   └── schema.sql
├── uploads/
├── README.md
└── PHP application files
```

The structure above highlights the main database and upload directories; see the repository for the complete set of application files.

## 🤝 Contributing

Suggestions and bug reports are welcome. For substantial changes, consider opening an issue first to discuss the proposed improvement.

## 📄 License

RentMap is licensed under the [MIT License](LICENSE).

Copyright (c) 2026 Sushan Pokhrel.

You may use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the software, subject to the conditions in the MIT License.
