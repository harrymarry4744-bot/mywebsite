<?php

if (!isset($_GET['file'])) {
    die("No file selected.");
}

$file = "uploads/" . basename($_GET['file']);

if (!file_exists($file)) {
    die("File not found.");
}

header('Content-Type: application/vnd.android.package-archive');
header('Content-Disposition: attachment; filename="'.basename($file).'"');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;

?>
