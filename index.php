<?php
require_once __DIR__ . '/config/config.php';
$message = $_SESSION['flash_message'] ?? '';
$messageType = $_SESSION['flash_type'] ?? 'success';
unset($_SESSION['flash_message'], $_SESSION['flash_type']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visitor Photo Check-in</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="visitor-page">
<nav class="navbar navbar-expand-lg navbar-dark app-nav">
  <div class="container"><a class="navbar-brand fw-bold" href="index.php">Visitor<span>View</span></a>
    <a class="btn btn-outline-light btn-sm" href="display.php" target="_blank">Open TV Display ↗</a>
  </div>
</nav>
<main class="container py-5">
  <div class="row justify-content-center align-items-center g-4">
    <div class="col-lg-6">
      <div class="eyebrow">WELCOME • CHECK IN</div>
      <h1 class="display-5 fw-bold mt-2">Your visit deserves<br><span class="text-accent">a moment on screen.</span></h1>
      <p class="lead text-secondary mt-3">Enter your details and share a photo. Once uploaded, your photo joins the visitor slideshow.</p>
      <div class="feature-line"><span>01</span> Quick visitor check-in</div>
      <div class="feature-line"><span>02</span> Photos shown on the welcome display</div>
      <div class="feature-line"><span>03</span> Your photos can appear again on your next visit</div>
    </div>
    <div class="col-lg-6 col-xl-5">
      <div class="form-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div><div class="eyebrow">VISITOR FORM</div><h2 class="h4 fw-bold mb-0">Check in</h2></div>
          <div class="form-icon">↗</div>
        </div>
        <?php if ($message): ?><div class="alert alert-<?= e($messageType) ?>"><?= e($message) ?></div><?php endif; ?>
        <form action="upload.php" method="post" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label class="form-label" for="full_name">Full name</label>
            <input class="form-control form-control-lg" id="full_name" name="full_name" maxlength="100" required placeholder="Enter your name">
          </div>
          <div class="mb-3">
            <label class="form-label" for="phone">Phone number</label>
            <input class="form-control form-control-lg" id="phone" name="phone" inputmode="tel" maxlength="20" required placeholder="Used to recognise your next visit">
            <div class="form-text">Your phone number identifies your returning visitor profile.</div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="photos">Choose photo(s)</label>
            <input class="form-control" type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
            <div class="form-text">JPG, PNG or WebP · Maximum 5 MB each · Up to 5 photos.</div>
          </div>
          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="consent" name="consent" value="1" required>
            <label class="form-check-label small" for="consent">I consent to these selected photos being displayed publicly on the visitor slideshow.</label>
          </div>
          <button class="btn btn-accent btn-lg w-100" type="submit">Submit photos <span class="ms-2">→</span></button>
        </form>
        <p class="privacy-note mt-3 mb-0">Only photos submitted with your consent are added to the public display.</p>
      </div>
    </div>
  </div>
</main>
<footer class="container pb-4 text-center text-secondary small">VisitorView · Visitor Photo Slideshow System</footer>
</body></html>
