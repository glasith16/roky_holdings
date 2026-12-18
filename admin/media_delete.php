<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
verify_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('A valid media item is required.');
}

$stmt = $pdo->prepare('SELECT image FROM media_items WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) {
    http_response_code(404);
    exit('Media item not found.');
}

$delete = $pdo->prepare('DELETE FROM media_items WHERE id = ?');
$delete->execute([$id]);
if ($item['image'] && str_starts_with($item['image'], 'uploads/')) {
    $imagePath = __DIR__ . '/../' . $item['image'];
    if (is_file($imagePath) && !unlink($imagePath)) {
        http_response_code(500);
        exit('The media item was deleted, but its uploaded image could not be removed.');
    }
}

header('Location: dashboard.php#media-management');
exit;
