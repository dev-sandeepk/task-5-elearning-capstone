<?php
require_once 'config.php';
if (!isset($_SESSION['uid']) || $_SESSION['role'] !== 'admin') { header('Location: index.php'); exit; }

$catData = mysqli_query($conn, 'SELECT category, COUNT(*) AS cnt FROM courses GROUP BY category');
$labels = []; $counts = [];
while ($r = mysqli_fetch_assoc($catData)) { $labels[] = $r['category']; $counts[] = (int)$r['cnt']; }

$totalUsers = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM users'))[0];
$totalCourses = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM courses'))[0];
$totalEnrolls = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM enrollments'))[0];
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Analytics | LearnHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script></head>
<body class="bg-light">
<nav class="navbar navbar-dark" style="background:#0f3d3e;"><div class="container">
  <a class="navbar-brand" href="admin.php">LearnHub Analytics</a>
  <div class="d-flex gap-2"><a href="index.php" class="btn btn-outline-light btn-sm">Catalog</a><a href="logout.php" class="btn btn-light btn-sm">Logout</a></div>
</div></nav>
<main class="container my-4">
  <div class="row g-3 mb-4 text-center">
    <div class="col-md-4"><div class="card p-3 border-0 shadow-sm"><div class="small text-muted">Registered Users</div><h3 class="fw-bold"><?= $totalUsers ?></h3></div></div>
    <div class="col-md-4"><div class="card p-3 border-0 shadow-sm"><div class="small text-muted">Total Courses</div><h3 class="fw-bold"><?= $totalCourses ?></h3></div></div>
    <div class="col-md-4"><div class="card p-3 border-0 shadow-sm"><div class="small text-muted">Total Enrollments</div><h3 class="fw-bold text-success"><?= $totalEnrolls ?></h3></div></div>
  </div>
  <div class="card border-0 shadow-sm p-4 mx-auto" style="max-width:650px;">
    <h5 class="fw-bold mb-3">Courses by Category</h5>
    <canvas id="catChart"></canvas>
  </div>
</main>
<script>
new Chart(document.getElementById('catChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{ label: 'Courses', data: <?= json_encode($counts) ?>, backgroundColor: '#14b8a6' }]
  },
  options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>
</body></html>
