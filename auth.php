<?php
require_once 'config.php';
$info = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? 'login';
    if ($mode === 'register') {
        $name = trim($_POST['name']); $email = trim($_POST['email']);
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $otp = strval(random_int(100000, 999999));
        $stmt = mysqli_prepare($conn, 'INSERT INTO users (full_name, email, password, otp_code) VALUES (?,?,?,?)');
        mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $hash, $otp);
        if (mysqli_stmt_execute($stmt)) {
            $info = "Demo OTP sent to $email: <strong>$otp</strong> (verify below)";
        } else { $err = 'Email already registered.'; }
    } elseif ($mode === 'verify') {
        $email = trim($_POST['email']); $otp = trim($_POST['otp']);
        $stmt = mysqli_prepare($conn, 'UPDATE users SET is_verified=1, otp_code=NULL WHERE email=? AND otp_code=?');
        mysqli_stmt_bind_param($stmt, 'ss', $email, $otp);
        mysqli_stmt_execute($stmt);
        $info = mysqli_stmt_affected_rows($stmt) > 0 ? 'Email verified! You can login now.' : 'Invalid OTP.';
    } else {
        $email = trim($_POST['email']); $pass = $_POST['password'];
        $stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE email=?');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($u && password_verify($pass, $u['password'])) {
            if (!$u['is_verified']) { $err = 'Please verify your OTP first.'; }
            else {
                $_SESSION['uid'] = $u['id']; $_SESSION['name'] = $u['full_name']; $_SESSION['role'] = $u['role'];
                header('Location: ' . ($u['role'] === 'admin' ? 'admin.php' : 'dashboard.php')); exit;
            }
        } else { $err = 'Invalid login credentials.'; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Auth | LearnHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light container py-5">
  <?php if ($info): ?><div class="alert alert-info"><?= $info ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <div class="row g-4">
    <div class="col-md-4"><div class="card p-3 border-0 shadow-sm"><h5>Login</h5>
      <form method="POST"><input type="hidden" name="mode" value="login">
        <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
        <button class="btn btn-dark w-100">Login</button>
      </form></div></div>
    <div class="col-md-4"><div class="card p-3 border-0 shadow-sm"><h5>Register (OTP)</h5>
      <form method="POST"><input type="hidden" name="mode" value="register">
        <input class="form-control mb-2" name="name" placeholder="Full Name" required>
        <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
        <button class="btn btn-success w-100">Send OTP</button>
      </form></div></div>
    <div class="col-md-4"><div class="card p-3 border-0 shadow-sm"><h5>Verify OTP</h5>
      <form method="POST"><input type="hidden" name="mode" value="verify">
        <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-2" name="otp" placeholder="6-digit OTP" required>
        <button class="btn btn-primary w-100">Verify</button>
      </form></div></div>
  </div>
</body></html>
