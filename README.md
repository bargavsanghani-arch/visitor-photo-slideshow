# VisitorView — Visitor Photo Slideshow

A Core PHP + MySQL application for visitor check-in and a shared TV/computer photo slideshow.

## Features
- Visitor check-in using full name and phone number.
- Phone number is the unique returning-visitor identifier.
- Upload up to five JPG, PNG or WebP photos per check-in (5 MB each).
- Explicit consent is required before a photo can enter the public slideshow.
- A returning visitor's previously submitted consented photos are queued again.
- The TV display polls the server every three seconds and updates automatically.
- Each photo is shown for five minutes by default; change `SLIDE_DURATION_SECONDS`.
- PDO prepared statements, CSRF protection, MIME validation and random stored filenames.

## Requirements
- PHP 8.1+ (8.2 recommended) with PDO MySQL, Fileinfo and mbstring extensions.
- MySQL 5.7+ or MariaDB 10.4+.
- Apache (XAMPP is suitable).

## XAMPP setup
1. Extract this folder into `C:\\xampp\\htdocs\\visitor-photo-slideshow`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/database.sql`.
5. Check database settings in `config/config.php` (default XAMPP values: user `root`, blank password).
6. Ensure `storage/uploads` is writable by the web server.
7. Open `http://localhost/visitor-photo-slideshow/`.
8. Open `http://localhost/visitor-photo-slideshow/display.php` on the TV/computer. Use browser full-screen mode (F11).

## Configuration
Edit `config/config.php` or set environment variables shown in `.env.example`.
The `.env.example` is documentation only; PHP does not load it automatically.
`SLIDE_DURATION_SECONDS` defaults to 300 seconds (5 minutes).

## Important upload settings
PHP's `upload_max_filesize` and `post_max_size` in `php.ini` must permit the request. Suggested:
```
upload_max_filesize=5M
post_max_size=30M
max_file_uploads=10
```
Restart Apache after changing `php.ini`.

## Data and privacy
- The phone number is stored to recognise returning visitors. Inform visitors of this before collection.
- Consent is mandatory for public slideshow display.
- Uploaded photos are stored under `storage/uploads` and served through `serve_photo.php`, not by exposing the upload directory URL.
- Add a retention/deletion policy and an authorised deletion workflow before using this at a real public venue.
- Use HTTPS in production and restrict server access to the upload directory.

## How the slideshow works
1. Visitor submits details and one or more photos.
2. PHP validates fields, file size, actual MIME type and image readability.
3. The visitor row is inserted or updated by unique phone number.
4. Photos are saved and associated with the visitor.
5. All consented photos for that visitor are appended to the shared queue.
6. `display.php` polls `api/next_slide.php`. The API promotes the next pending photo and keeps it active for the configured duration.
7. When the duration expires, the next queued photo is displayed.

## Troubleshooting
- **Database connection error:** verify MySQL is running and DB credentials in `config/config.php`.
- **Upload rejected:** check PHP upload limits, file type, file size and `storage/uploads` permissions.
- **Display stays empty:** submit a photo with consent, then check the API URL in browser developer tools.
- **mb_strlen missing:** enable PHP's mbstring extension.
- **Slides advance slowly:** the display checks the queue every three seconds; the photo duration is configured in seconds.

## Project structure
```
visitor-photo-slideshow/
├── api/next_slide.php
├── assets/css/style.css
├── assets/js/display.js
├── config/config.php
├── database/database.sql
├── storage/uploads/
├── tests/TEST_PLAN.md
├── index.php
├── upload.php
├── display.php
└── serve_photo.php
```
