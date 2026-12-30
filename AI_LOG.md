# AI usage log

This log records representative AI-assisted design interactions. The developer should update it with the exact prompts and corrections used during their own build process.

## Interaction 1 — Requirements breakdown
**Prompt:** Convert the Visitor Photo Slideshow assignment into a PHP/MySQL feature list and identify missing decisions.

**AI output:** Suggested visitor identity, consent, file validation, queue behaviour and display polling.

**Human decision:** Phone number was selected as the returning visitor identifier; a global FIFO queue was selected.

## Interaction 2 — Database design
**Prompt:** Design MySQL tables for visitors, uploaded photos and a shared slideshow queue.

**AI output:** Suggested visitor, photo and queue tables with foreign keys and status fields.

**Human decision:** Kept a separate queue table so one photo can be replayed on later visits without duplicating the photo file.

## Interaction 3 — Upload security
**Prompt:** Review a PHP multi-file upload flow for common security issues.

**AI output:** Recommended server-side MIME inspection, size/count limits, random filenames, CSRF protection and prepared statements.

**Human decision:** Implemented these checks. Browser `accept` is only a convenience; server validation remains authoritative.

## Interaction 4 — Slideshow concurrency
**Prompt:** How should multiple visitors upload while one shared TV slideshow is running?

**AI output:** Recommended a database-backed FIFO queue and transaction/row locking when promoting a pending item.

**Human decision:** Uploads append to the queue and never interrupt the active slide.

## Interaction 5 — Display polling
**Prompt:** Build a TV display that updates without a manual refresh.

**AI output:** Suggested a small JSON endpoint polled by JavaScript.

**Human decision:** The browser polls every three seconds and only changes the image when the active photo ID changes.

## AI mistakes / review notes
1. **Potential issue:** A browser-only file extension check could be mistaken for secure validation. **Correction:** The final upload handler checks server-reported upload status, file size, Fileinfo MIME type and `getimagesize()`.
2. **Potential issue:** A naive slideshow endpoint could mark two different photos as active when two display requests arrive together. **Correction:** The endpoint uses a transaction and `FOR UPDATE` row locking. This should still be tested against the actual MySQL/MariaDB version and deployment isolation settings.

## Human verification still required
- Run the manual test plan on the target PHP/MySQL environment.
- Verify concurrent queue behaviour with two browser sessions.
- Confirm the consent wording and retention policy with the venue.
- Record any additional AI suggestions, mistakes found, and code changes made during your own development.
