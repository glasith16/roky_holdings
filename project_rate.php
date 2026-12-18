<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
verify_csrf();

$projectId = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);
$rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 5],
]);
if (!$projectId || $projectId < 1 || $rating === false || $rating === null) {
    http_response_code(400);
    exit('Choose a project and a rating from 1 to 5 stars.');
}

$projectQuery = $pdo->prepare('SELECT id FROM projects WHERE id = ?');
$projectQuery->execute([$projectId]);
if (!$projectQuery->fetch()) {
    http_response_code(404);
    exit('Project not found.');
}

$visitorHash = hash('sha256', session_id());
$saveRating = $pdo->prepare('INSERT INTO project_ratings (project_id, visitor_hash, rating)
  VALUES (?, ?, ?)
  ON DUPLICATE KEY UPDATE rating = VALUES(rating), updated_at = CURRENT_TIMESTAMP');
$saveRating->execute([$projectId, $visitorHash, $rating]);

header('Location: projects.php#project-' . $projectId);
exit;
