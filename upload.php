<?php
// video_store_lab/upload.php
require_once __DIR__ . '/includes/functions.php';

// Simple handler for POSTed file
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<p>Invalid request method.</p>";
    echo '<p><a href="index.php">Go back</a></p>';
    exit;
}

if (!isset($_FILES['datafile'])) {
    echo "<p>No file uploaded.</p>";
    echo '<p><a href="index.php">Go back</a></p>';
    exit;
}

$file = $_FILES['datafile'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    echo "<p>Upload error: " . esc_html((string)$file['error']) . "</p>";
    echo '<p><a href="index.php">Go back</a></p>';
    exit;
}

$destDir = __DIR__ . '/data';
$destFile = $destDir . '/games.csv';

// Ensure data dir exists
if (!is_dir($destDir)) {
    if (!mkdir($destDir, 0755, true)) {
        echo "<p>Failed to create data directory.</p>";
        exit;
    }
}

// Move uploaded file to destination
if (!move_uploaded_file($file['tmp_name'], $destFile)) {
    echo "<p>Failed to move uploaded file.</p>";
    echo '<p><a href="index.php">Go back</a></p>';
    exit;
}

// Optionally, reload rows and rewrite using write_csv_rows to normalize
$rows = read_csv_rows($destFile);
if (!write_csv_rows($destFile, $rows)) {
    echo "<p>Uploaded but failed to persist via write_csv_rows().</p>";
    echo '<p><a href="view.php">View uploaded data</a></p>';
    exit;
}

echo "<p>File uploaded and saved to data/games.csv.</p>";
echo '<p><a href="view.php">View uploaded games</a></p>';
