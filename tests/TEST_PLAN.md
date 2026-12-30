# Manual test plan

Run these tests after importing `database/database.sql` and configuring the application.

| ID | Test | Steps | Expected result |
|---|---|---|---|
| T01 | First-time visitor | Enter a new name/phone, select one JPG, tick consent and submit | Visitor and photo are saved; success message appears |
| T02 | Returning visitor | Submit another photo using the same phone number | Existing visitor is reused; old and new consented photos are queued |
| T03 | Missing name | Submit without a name | Browser blocks submission; server also rejects invalid values |
| T04 | Invalid phone | Submit a phone value with letters | Validation error; no visitor/photo is saved |
| T05 | No consent | Submit without ticking consent | Request is rejected |
| T06 | Unsupported file | Attempt to upload a PDF renamed `.jpg` | Server MIME/image validation rejects it |
| T07 | Oversized file | Upload an image larger than 5 MB | Upload is rejected |
| T08 | Too many files | Select more than five images | Upload is rejected |
| T09 | TV display | Open `display.php`, then submit a visitor photo | Display automatically shows the photo without refresh |
| T10 | Duration | Set duration to 10 seconds for testing and submit two photos | First slide advances to the next after about 10 seconds |
| T11 | Concurrent visitors | Submit from two separate browser sessions | Both submissions are saved and queue entries are created |
| T12 | Queue ordering | Submit multiple photos and inspect the display | Photos are shown one at a time in FIFO order |
| T13 | Returning photo replay | Visit again with the same phone number | Previously consented photos are queued again |
| T14 | Direct photo request | Request a non-existent photo ID | Server returns 404 |
| T15 | CSRF protection | Remove/change the hidden CSRF token and submit | Server returns HTTP 419 |

## Result recording

| Test ID | Pass/Fail | Actual result / notes | Date |
|---|---|---|---|
| T01–T15 | Pending | Run and record each test separately before submission. | — |

Automated tests are not included; this is a documented manual test plan.
