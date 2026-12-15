# RentMap

A PHP and MySQL room-rental listing project. RentMap is intended to help people browse room listings and let property owners submit accommodation details, including rent, facilities, availability, contact information, and photos.

> **Project status:** Development prototype. This repository documents the current codebase; it has not yet been audited or prepared for production deployment.

## Features in the current code

- Browse room listings from a MySQL database.
- Filter listings marked as available.
- View room details through a dedicated details page.
- Submit room information through a form.
- Capture owner contact details, room type, facilities, rent, restrictions, availability, and up to three room images.
- Display informational About and Contact sections.

Some flows and integrations are incomplete or need verification. In particular, the contact form refers to `send_message.php`, which is not present in the current repository snapshot.

## Technology

- PHP
- MySQL
- HTML and CSS
- JavaScript
- XAMPP (for local development)

## Run locally

1. Install [XAMPP](https://www.apachefriends.org/) with Apache, PHP, and MySQL.
2. Clone this repository into the XAMPP web root, usually `C:\\xampp\\htdocs\\RentMap`.
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Review `db.php` and configure database connection settings for your local environment.
5. Verify and create the required database schema before using the application. The current database file defines a `room_detail` table statement, but the checked-in version does not execute that table-creation statement.
6. Open `http://localhost/RentMap/` in your browser.

## Main files

| File or folder | Purpose |
|---|---|
| `index.php` | Main room-listing page |
| `form.php` | Room submission form |
| `submit_room.php` | Handles submitted room details and image uploads |
| `room_detail1.php`, `room_details.php` | Room detail pages |
| `db.php` | Database connection and schema setup code |
| `Navbar.php`, `footer.php`, `dropdown.php` | Shared interface components |
| `about.php`, `contact.php` | Informational pages |
| `uploads/` | Sample/current room image assets |

## Before public or production deployment

This is an educational/development project and should not be deployed publicly as-is. Before making the repository public or hosting the application:

- Move database credentials into environment-specific configuration; never commit real credentials.
- Add server-side validation for all form fields and uploaded files (file type, size, generated filenames, and upload errors).
- Escape user-provided values when rendering HTML to prevent cross-site scripting.
- Add CSRF protection and appropriate abuse/rate limiting to public forms.
- Review database setup and ensure the required table is actually created.
- Verify all referenced endpoints and assets exist, including the contact form handler.
- Remove personal data and any private or identifying information from sample uploads and commit history.
- Add tests and document the supported PHP/MySQL versions.

## Contributing

For changes, create a branch, make a focused update, and open a pull request with a clear description and testing notes.

## License

No license is currently specified. All rights remain with the respective copyright holders unless a license is added.
