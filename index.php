<?php
require_once 'config.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    if (!isset($_SESSION['uid'])) { header('Location: auth.php'); exit; }
    $cid = (int)$_POST['course_id']; $uid = (int)$_SESSION['uid'];
    $stmt = mysqli_prepare($conn, 'INSERT IGNORE INTO enrollments (user_id, course_id) VALUES (?, ?)');
    mysqli_stmt_bind_param($stmt, 'ii', $uid, $cid);
    mysqli_stmt_execute($stmt);
    $msg = 'Enrolled successfully!';
}
$cats = mysqli_query($conn, 'SELECT DISTINCT category FROM courses');
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LearnHub Capstone | Sandeep Kumar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f7f7;font-family:'Segoe UI',sans-serif;}.nav-bg{background:#0f3d3e;}.btn-teal{background:#14b8a6;color:#fff;border:none;}</style>
</head><body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-dark nav-bg"><div class="container">
  <a class="navbar-brand fw-semibold" href="index.php">LearnHub | Sandeep Kumar</a>
  <div class="d-flex gap-2">
    <?php if (isset($_SESSION['uid'])): ?>
      <a href="dashboard.php" class="btn btn-outline-light btn-sm">My Courses</a>
      <?php if ($_SESSION['role'] === 'admin'): ?><a href="admin.php" class="btn btn-teal btn-sm">Analytics</a><?php endif; ?>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    <?php else: ?>
      <a href="auth.php" class="btn btn-teal btn-sm">Login / OTP Signup</a>
    <?php endif; ?>
  </div>
</div></nav>

<main class="container my-4 flex-grow-1">
  <?php if ($msg): ?><div class="alert alert-success py-2 small"><?= e($msg) ?></div><?php endif; ?>
  <div class="row g-2 mb-4">
    <div class="col-md-7"><input id="searchBox" class="form-control" placeholder="Type to search courses live (AJAX)..."></div>
    <div class="col-md-5"><select id="catFilter" class="form-select">
      <option value="">All Categories</option>
      <?php while ($c = mysqli_fetch_assoc($cats)): ?><option value="<?= e($c['category']) ?>"><?= e($c['category']) ?></option><?php endwhile; ?>
    </select></div>
  </div>
  <div id="courseGrid" class="row g-3"></div>
</main>

<footer style="background:#0b2c2d;color:#e2e8f0;" class="py-3 text-center small mt-auto">
  Sandeep Kumar &bull; Government Engineering College, Siwan &bull;
  <a style="color:#5eead4;" href="mailto:sandeepk572y@gmail.com">Email</a> &bull;
  <a style="color:#5eead4;" href="https://github.com/dev-sandeepk/" target="_blank">GitHub</a> &bull;
  <a style="color:#5eead4;" href="https://www.linkedin.com/in/sandeep-kumar-24673036a/" target="_blank">LinkedIn</a>
</footer>

<script>
async function loadCourses() {
  const q = encodeURIComponent(document.getElementById('searchBox').value);
  const cat = encodeURIComponent(document.getElementById('catFilter').value);
  const res = await fetch(`search_ajax.php?q=${q}&cat=${cat}`);
  const data = await res.json();
  document.getElementById('courseGrid').innerHTML = data.map(c => `
    <div class="col-md-4"><div class="card border-0 shadow-sm rounded-4 p-3 h-100">
      <span class="badge bg-secondary mb-2 align-self-start">${c.category}</span>
      <h5 class="fw-bold">${c.title}</h5>
      <p class="small text-muted mb-3">Instructor: ${c.instructor} &bull; ${c.duration_hrs} hrs</p>
      <form method="POST" class="mt-auto"><input type="hidden" name="course_id" value="${c.id}">
        <button class="btn btn-sm btn-teal w-100">Enroll Now</button>
      </form>
    </div></div>
  `).join('') || '<p class="text-muted">No courses found.</p>';
}
document.getElementById('searchBox').addEventListener('input', loadCourses);
document.getElementById('catFilter').addEventListener('change', loadCourses);
loadCourses();
</script>
</body></html>
