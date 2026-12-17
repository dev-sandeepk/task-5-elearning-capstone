<?php
require_once 'config.php';
if (!isset($_SESSION['uid'])) { header('Location: auth.php'); exit; }
$uid = (int)$_SESSION['uid'];
$rows = mysqli_query($conn, "SELECT c.title, c.category, c.duration_hrs, e.enrolled_at FROM enrollments e JOIN courses c ON e.course_id=c.id WHERE e.user_id=$uid");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>My Courses | LearnHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<nav class="navbar navbar-dark" style="background:#0f3d3e;"><div class="container">
  <a class="navbar-brand" href="index.php">LearnHub</a>
  <div class="d-flex gap-2"><a href="index.php" class="btn btn-outline-light btn-sm">Catalog</a><a href="logout.php" class="btn btn-light btn-sm">Logout</a></div>
</div></nav>
<main class="container my-4">
  <h4 class="fw-bold mb-3"><?= e($_SESSION['name']) ?> — Enrolled Courses</h4>
  <div class="card border-0 shadow-sm p-3"><table class="table mb-0">
    <thead><tr><th>Course</th><th>Category</th><th>Hours</th><th>Enrolled On</th></tr></thead>
    <tbody><?php while ($r = mysqli_fetch_assoc($rows)): ?>
      <tr><td><?= e($r['title']) ?></td><td><?= e($r['category']) ?></td><td><?= (int)$r['duration_hrs'] ?></td><td><?= e($r['enrolled_at']) ?></td></tr>
    <?php endwhile; ?></tbody>
  </table></div>
</main></body></html>
