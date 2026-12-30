<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

try {
    $pdo = db();
    $pdo->beginTransaction();

    // Lock the queue while selecting/promoting a slide so two display polls cannot
    // activate two different photos at the same time.
    $activeStmt = $pdo->query("SELECT q.id, q.ends_at, p.id AS photo_id, v.full_name
        FROM slideshow_queue q
        JOIN photos p ON p.id = q.photo_id
        JOIN visitors v ON v.id = p.visitor_id
        WHERE q.status = 'playing'
        ORDER BY q.id ASC LIMIT 1 FOR UPDATE");
    $active = $activeStmt->fetch();

    if ($active && strtotime($active['ends_at'] . ' UTC') <= time()) {
        $done = $pdo->prepare("UPDATE slideshow_queue SET status = 'done' WHERE id = ?");
        $done->execute([(int)$active['id']]);
        $active = null;
    }

    if (!$active) {
        $nextStmt = $pdo->query("SELECT q.id, p.id AS photo_id, p.stored_name, v.full_name
            FROM slideshow_queue q
            JOIN photos p ON p.id = q.photo_id
            JOIN visitors v ON v.id = p.visitor_id
            WHERE q.status = 'pending' AND p.public_consent = 1
            ORDER BY q.created_at ASC, q.id ASC LIMIT 1 FOR UPDATE");
        $next = $nextStmt->fetch();
        if ($next) {
            $seconds = max(10, min(3600, SLIDE_DURATION_SECONDS));
            $start = gmdate('Y-m-d H:i:s');
            $end = gmdate('Y-m-d H:i:s', time() + $seconds);
            $update = $pdo->prepare("UPDATE slideshow_queue SET status='playing', starts_at=?, ends_at=? WHERE id=?");
            $update->execute([$start, $end, (int)$next['id']]);
            $active = [
                'id' => $next['id'], 'photo_id' => $next['photo_id'],
                'full_name' => $next['full_name'], 'ends_at' => $end
            ];
        }
    }

    $pdo->commit();

    if (!$active) {
        echo json_encode(['active' => false]); exit;
    }
    $remaining = max(0, strtotime($active['ends_at'] . ' UTC') - time());
    echo json_encode([
        'active' => true,
        'photo_id' => (int)$active['photo_id'],
        'name' => $active['full_name'],
        'photo_url' => app_url('serve_photo.php?id=' . (int)$active['photo_id']),
        'remaining_seconds' => $remaining
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $ex) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
    error_log('Slideshow API error: ' . $ex->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Unable to load the slideshow right now.']);
}
