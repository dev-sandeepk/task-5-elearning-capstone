<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$conn = mysqli_connect('localhost', 'root', '', 'task5_elearning');
if (!$conn) die('DB Connection failed: ' . mysqli_connect_error());
mysqli_set_charset($conn, 'utf8mb4');
function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
