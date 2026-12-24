<?php
$maxAge = 86400; // 1 день (у секундах)

header('Content-Type: text/css; charset=utf-8');
header('Cache-Control: public, max-age=' . $maxAge);
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + $maxAge) . ' GMT');
?>
body {
    font-family: Arial, sans-serif;
    max-width: 900px;
    margin: 30px auto;
    padding: 0 20px;
    background: #f6f8fa;
    color: #24292f;
}
h1, h2 {
    color: #1f4e79;
}
.card {
    background: #ffffff;
    border: 1px solid #d0d7de;
    border-radius: 8px;
    padding: 16px 20px;
    margin-bottom: 16px;
}
.btn {
    display: inline-block;
    padding: 8px 14px;
    margin-right: 8px;
    margin-top: 6px;
    background: #1f4e79;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
}
.btn-danger {
    background: #a40e26;
}