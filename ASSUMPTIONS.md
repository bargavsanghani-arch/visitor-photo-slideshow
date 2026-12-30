# Assumptions and decisions

1. **Returning visitor identity:** phone number is treated as the unique visitor key. This is practical for a check-in flow and avoids relying on names, which are not unique. The phone number is personal data and must be protected.
2. **Phone format:** international `+` prefix is optional; 7–20 digits/spaces/parentheses/hyphens are accepted. The venue may need to adapt this to its country.
3. **Photo formats:** JPEG, PNG and WebP are accepted. SVG, GIF, HEIC and other formats are not accepted to reduce risk and keep display behaviour predictable.
4. **Upload limits:** at most five images per submission, each no larger than 5 MB. PHP server-level upload limits must also allow the request.
5. **Display duration:** each photo is shown for 300 seconds (five minutes). The value is configurable.
6. **Returning visitors:** every new check-in queues all of that visitor's previously consented photos as well as newly uploaded photos. This deliberately repeats their history.
7. **Shared display:** all visitors use one global FIFO queue. Photos are displayed one at a time in queue order.
8. **Concurrent uploads:** database transactions and row locking are used when the display claims the next queue item. New uploads append to the queue; they do not interrupt the current photo.
9. **Consent:** one required checkbox covers all selected photos in a submission. Photos without consent are not accepted or shown. A real deployment should capture a timestamp, consent wording/version, and a withdrawal process.
10. **No visitor account/password:** the assignment asks for identification of returning visitors, not account login. Phone number is used for matching.
11. **Display availability:** the TV/computer browser remains open on `display.php` and polls every three seconds.
12. **Retention:** no automatic deletion period was specified. Photos remain stored until an operator removes them through a future administration/retention feature.
13. **Network access:** visitor form and display are assumed to be on the same web application/server. Production use should use HTTPS.
14. **Scope:** this submission has no admin dashboard, moderation queue, SMS verification or automated face recognition because these were not required and would add privacy/security complexity.
