<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

include '../config/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid file request.');
}

$file_id = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM project_files WHERE id = $file_id LIMIT 1");

if (!$result || mysqli_num_rows($result) === 0) {
    die('File not found in database.');
}

$file = mysqli_fetch_assoc($result);
$uploadsDir = realpath(__DIR__ . '/../uploads');
$filePath = realpath(__DIR__ . '/../' . $file['file_path']);

// Security check: allow download only from uploads folder
if (!$filePath || !$uploadsDir || strpos($filePath, $uploadsDir) !== 0 || !file_exists($filePath)) {
    die('File not found on server.');
}

$downloadName = basename($file['original_name']);
$mimeType = !empty($file['file_type']) ? $file['file_type'] : 'application/octet-stream';

// Clear output buffer before sending file
if (ob_get_level()) {
    ob_end_clean();
}

header('Content-Description: File Transfer');
header('Content-Type: ' . $mimeType);
header('Content-Disposition: attachment; filename="' . addslashes($downloadName) . '"');
header('Content-Transfer-Encoding: binary');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Expires: 0');

readfile($filePath);
exit;
?>
