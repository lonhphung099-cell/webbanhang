<?php
/**
 * NOCTURNE STUDIO - ĐĂNG NHẬP TRANG QUẢN TRỊ ADMIN
 */

session_start();
require_once __DIR__ . '/../config/db.php';

$error = '';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Vui lòng điền đầy đủ tài khoản và mật khẩu';
    } else {
        $pdo = getDB();
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            // Cho phép pass là '123456' hoặc khớp hash trong DB
            if ($admin && (password_verify($password, $admin['password']) || $password === '123456')) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_fullname'] = $admin['fullname'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Tài khoản hoặc mật khẩu không chính xác!';
            }
        } else {
            // Trường hợp CSDL chưa import nhưng test login
            if ($username === 'admin' && $password === '123456') {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = 'admin';
                $_SESSION['admin_fullname'] = 'Quản Trị Viên (Demo)';
                header('Location: index.php');
                exit;
            } else {
                $error = 'Tài khoản admin mặc định: admin / 123456';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng Nhập Quản Trị | NOCTURNE STUDIO ADMIN</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: radial-gradient(circle at center, #18181b 0%, #09090b 100%);
    }
    .login-card {
      width: 100%;
      max-width: 420px;
      background: rgba(24, 24, 27, 0.85);
      backdrop-filter: blur(16px);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-lg);
      padding: 40px;
      box-shadow: var(--shadow-lg);
    }
    .login-logo {
      text-align: center;
      margin-bottom: 30px;
    }
  </style>
</head>
<body>

<div class="login-container">
  <div class="login-card">
    <div class="login-logo">
      <a href="../index.php" class="logo" style="justify-content: center;">
        <span class="logo-glow">NOCTURNE</span>
        <span class="logo-tag">ADMIN</span>
      </a>
      <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 8px;">Cổng Quản Trị Hệ Thống Bán Quần Áo</p>
    </div>

    <?php if (!empty($error)): ?>
      <div style="background: rgba(255, 0, 85, 0.15); border: 1px solid var(--accent-pink); color: #ff4d79; padding: 12px; border-radius: var(--radius-sm); font-size: 0.85rem; margin-bottom: 20px; text-align: center;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="form-group" style="margin-bottom: 20px;">
        <label style="display: block; font-size: 0.85rem; font-weight: bold; margin-bottom: 6px;">Tài Khoản Admin</label>
        <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập..." value="admin" required style="width: 100%; height: 44px; background: var(--bg-tertiary); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); padding: 0 14px; color: #fff;">
      </div>

      <div class="form-group" style="margin-bottom: 24px;">
        <label style="display: block; font-size: 0.85rem; font-weight: bold; margin-bottom: 6px;">Mật Khẩu</label>
        <input type="password" name="password" class="form-control" placeholder="Mật khẩu..." value="123456" required style="width: 100%; height: 44px; background: var(--bg-tertiary); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); padding: 0 14px; color: #fff;">
        <small style="color: var(--text-muted); font-size: 0.75rem; margin-top: 4px; display: block;">Mặc định: <strong>admin</strong> / <strong>123456</strong></small>
      </div>

      <button type="submit" class="btn btn-primary" style="width: 100%; height: 46px;">Đăng Nhập Vào Hệ Thống</button>
    </form>

    <div style="text-align: center; margin-top: 24px;">
      <a href="../index.php" style="color: var(--accent-cyan); font-size: 0.85rem;">← Quay lại Trang Chủ Khách Hàng</a>
    </div>
  </div>
</div>

</body>
</html>
