<?php require_once __DIR__ . '/config/config.php'; ?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>VisitorView — TV Slideshow</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head><body class="display-page">
<div class="display-top"><div class="brand-mark">Visitor<span>View</span></div><div class="live-pill"><i></i> LIVE VISITOR WALL</div><a href="index.php" class="display-back">Visitor check-in ↗</a></div>
<main class="display-stage">
  <div id="emptyState" class="empty-state"><div class="empty-symbol">✦</div><h1>Welcome</h1><p>Visitor photos will appear here automatically.</p><span>Waiting for the next photo…</span></div>
  <img id="slideImage" class="slide-image d-none" alt="Visitor photo">
  <div id="slideCaption" class="slide-caption d-none"><span>WELCOME</span><h2 id="visitorName"></h2><p>We're glad you're here.</p></div>
</main>
<div class="display-footer"><span>VISITOR PHOTO SLIDESHOW</span><span id="slideStatus">Connecting to slideshow…</span></div>
<script>window.SLIDESHOW_API = <?= json_encode(app_url('api/next_slide.php')) ?>;</script>
<script src="assets/js/display.js"></script>
</body></html>
