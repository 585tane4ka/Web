<?php
session_start();
$type = $_GET['type'] ?? 'all';

if ($type === 'file' || $type === 'all') {
    $cacheFile = __DIR__ . '/cache/report.html';
    if (file_exists($cacheFile)) {
        unlink($cacheFile);
    }
}

if ($type === 'session' || $type === 'all') {
    unset($_SESSION['cached_data'], $_SESSION['cached_time']);
}

if ($type === 'file') {
    header('Location: generate-report.php');
} elseif ($type === 'session') {
    header('Location: session-cache.php');
} else {
    header('Location: index.html');
}
exit;