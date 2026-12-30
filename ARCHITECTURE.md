# Architecture

## Stack
- PHP 8.1+ with PDO
- MySQL / MariaDB (InnoDB)
- Bootstrap 5, custom CSS and vanilla JavaScript
- Apache / XAMPP for local development

## Components
- `index.php`: visitor check-in UI and CSRF token.
- `upload.php`: validates visitor details and files, stores visitor/photos, appends photos to the queue.
- `api/next_slide.php`: returns the active slide or atomically promotes the next pending queue item.
- `display.php`: TV/computer display shell.
- `assets/js/display.js`: polls the slideshow API every three seconds.
- `serve_photo.php`: serves only consented photo records by database ID.
- `config/config.php`: database connection and shared configuration.

## Data model

```mermaid
erDiagram
    VISITORS ||--o{ PHOTOS : uploads
    PHOTOS ||--o{ SLIDESHOW_QUEUE : queued_as
    VISITORS {
        bigint id PK
        varchar full_name
        varchar phone UK
        timestamp created_at
    }
    PHOTOS {
        bigint id PK
        bigint visitor_id FK
        varchar stored_name
        varchar mime_type
        int file_size
        boolean public_consent
    }
    SLIDESHOW_QUEUE {
        bigint id PK
        bigint photo_id FK
        enum status
        datetime starts_at
        datetime ends_at
    }
```

## Queue flow
1. A visitor checks in and uploads photos.
2. A unique phone number finds or creates the visitor record.
3. Each validated photo is stored once in `photos`.
4. All consented photos for that visitor are inserted into `slideshow_queue`.
5. The display endpoint checks the current playing queue item.
6. If it has expired, it is marked done and the oldest pending item is promoted.
7. The display receives the photo URL and visitor name as JSON.

## Security controls
- PDO prepared statements.
- CSRF token on the upload form.
- MIME and image-content checks on the server.
- 5 MB per-file and five-file request limits.
- Random server-generated filenames.
- Upload directory is not directly linked from the UI.
- Public display requires explicit consent.
- Output is HTML-escaped.

## Deployment notes
Use HTTPS, a least-privilege database user, backups, server-side upload limits and a documented deletion/retention policy in production. The current project is a teaching assignment and does not include identity verification or an admin moderation panel.
