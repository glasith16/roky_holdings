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

$allowedTypes = ['video', 'award', 'exhibition', 'training'];
$type = $_POST['type'] ?? '';
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$titleLength = function_exists('mb_strlen') ? mb_strlen($title, 'UTF-8') : strlen($title);

if (!in_array($type, $allowedTypes, true)) {
    http_response_code(400);
    exit('Choose a valid media content type.');
}
if ($title === '' || $titleLength > 180) {
    http_response_code(400);
    exit('A title of no more than 180 characters is required.');
}

$youtubeId = null;
if ($type === 'video') {
    $youtubeUrl = trim($_POST['youtube_url'] ?? '');
    $parts = filter_var($youtubeUrl, FILTER_VALIDATE_URL) ? parse_url($youtubeUrl) : false;
    $host = strtolower($parts['host'] ?? '');
    $scheme = strtolower($parts['scheme'] ?? '');
    $path = trim($parts['path'] ?? '', '/');
    $allowedHosts = ['youtu.be', 'www.youtu.be', 'youtube.com', 'www.youtube.com', 'm.youtube.com'];

    if ($scheme !== 'https' || !in_array($host, $allowedHosts, true)) {
        http_response_code(400);
        exit('Enter a valid HTTPS YouTube video link.');
    }

    if ($host === 'youtu.be' || $host === 'www.youtu.be') {
        $youtubeId = explode('/', $path)[0] ?? '';
    } elseif ($path === 'watch') {
        parse_str($parts['query'] ?? '', $query);
        $youtubeId = $query['v'] ?? '';
    } elseif (preg_match('~^(?:embed|shorts|live)/([^/]+)$~', $path, $matches)) {
        $youtubeId = $matches[1];
    }

    if (!is_string($youtubeId) || !preg_match('/^[A-Za-z0-9_-]{11}$/', $youtubeId)) {
        http_response_code(400);
        exit('The YouTube link must point to a valid video.');
    }
}

$imagePath = '';
$upload = $_FILES['image'] ?? null;
$hasUpload = $upload && $upload['error'] !== UPLOAD_ERR_NO_FILE;
if ($type === 'video' && $hasUpload) {
    http_response_code(400);
    exit('Video thumbnails are loaded from YouTube; no image upload is needed.');
}
if (($type === 'award' || $type === 'exhibition') && !$hasUpload) {
    http_response_code(400);
    exit('An image is required for awards and exhibition updates.');
}
if ($hasUpload) {
    if ($upload['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        exit('The image upload failed. Please try again.');
    }
    if ($upload['size'] > 5 * 1024 * 1024) {
        http_response_code(400);
        exit('Images must be smaller than 5MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($upload['tmp_name']);
    $allowedImages = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowedImages[$mime])) {
        http_response_code(400);
        exit('Only JPG, PNG and WEBP images are allowed.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedImages[$mime];
    $target = __DIR__ . '/../uploads/' . $filename;
    if (!move_uploaded_file($upload['tmp_name'], $target)) {
        http_response_code(500);
        exit('Image upload failed.');
    }
    $imagePath = 'uploads/' . $filename;
}

$stmt = $pdo->prepare('INSERT INTO media_items (type, title, description, youtube_id, image) VALUES (?, ?, ?, ?, ?)');
$stmt->execute([$type, $title, $description, $youtubeId, $imagePath]);
header('Location: dashboard.php#media-management');
exit;
