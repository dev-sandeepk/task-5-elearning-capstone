<?php
require_once 'config.php';
header('Content-Type: application/json');

$q = '%' . trim($_GET['q'] ?? '') . '%';
$cat = trim($_GET['cat'] ?? '');

if ($cat !== '') {
    $stmt = mysqli_prepare($conn, 'SELECT * FROM courses WHERE (title LIKE ? OR instructor LIKE ?) AND category = ? ORDER BY id DESC');
    mysqli_stmt_bind_param($stmt, 'sss', $q, $q, $cat);
} else {
    $stmt = mysqli_prepare($conn, 'SELECT * FROM courses WHERE title LIKE ? OR instructor LIKE ? ORDER BY id DESC');
    mysqli_stmt_bind_param($stmt, 'ss', $q, $q);
}
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$rows = [];
while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
echo json_encode($rows);
