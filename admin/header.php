<?php
require_once __DIR__ . '/auth.php';
checkAdminAuth();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bảng Quản Trị Hệ Thống | NOCTURNE STUDIO ADMIN</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/components.css">
  <style>
    .admin-layout {
      display: flex;
      min-height: 100vh;
    }
    .admin-sidebar {
      width: 260px;
      background: var(--bg-secondary);
      border-right: 1px solid var(--border-subtle);
      padding: 24px;
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
    }
    .admin-nav-links {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-top: 30px;
    }
    .admin-nav-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 16px;
      border-radius: var(--radius-sm);
      color: var(--text-secondary);
      font-weight: 600;
      font-size: 0.9rem;
      transition: all var(--transition-fast);
    }
    .admin-nav-link:hover, .admin-nav-link.active {
      background: var(--bg-tertiary);
      color: var(--accent-cyan);
      border-left: 3px solid var(--accent-cyan);
    }
    .admin-main {
      flex: 1;
      background: var(--bg-primary);
      padding: 30px 40px;
      overflow-y: auto;
    }
    .admin-topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 36px;
      padding-bottom: 20px;
      border-bottom: 1px solid var(--border-subtle);
    }
    .stat-cards-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 36px;
    }
    .admin-stat-card {
      background: var(--bg-glass-card);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      padding: 20px;
      backdrop-filter: blur(12px);
    }
    .admin-stat-card h4 {
      font-size: 0.85rem;
      color: var(--text-muted);
      text-transform: uppercase;
      margin-bottom: 8px;
    }
    .admin-stat-card .val {
      font-family: var(--font-display);
      font-size: 1.8rem;
      font-weight: 900;
      color: var(--text-primary);
    }
    .admin-table {
      width: 100%;
      border-collapse: collapse;
      background: var(--bg-glass-card);
      border: 1px solid var(--border-subtle);
      border-radius: var(--radius-md);
      overflow: hidden;
    }
    .admin-table th, .admin-table td {
      padding: 14px 18px;
      text-align: left;
      border-bottom: 1px solid var(--border-subtle);
      font-size: 0.9rem;
    }
    .admin-table th {
      background: var(--bg-tertiary);
      color: var(--accent-cyan);
      font-weight: 700;
      text-transform: uppercase;
      font-size: 0.8rem;
    }
    .admin-table tr:hover {
      background: var(--bg-card-hover);
    }
    .badge-status {
      padding: 4px 10px;
      border-radius: var(--radius-full);
      font-size: 0.75rem;
      font-weight: 800;
      text-transform: uppercase;
      display: inline-block;
    }
    .status-pending { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
    .status-processing { background: rgba(59, 130, 246, 0.15); color: #3b82f6; }
    .status-shipping { background: rgba(168, 85, 247, 0.15); color: #a855f7; }
    .status-completed { background: rgba(16, 185, 129, 0.15); color: #10b981; }
    .status-cancelled { background: rgba(239, 68, 68, 0.15); color: #ef4444; }

    @media (max-width: 1024px) {
      .admin-layout { flex-direction: column; }
      .admin-sidebar { width: 100%; }
      .stat-cards-grid { grid-template-columns: repeat(2, 1fr); }
    }
  </style>
</head>
<body>

<div class="admin-layout">
  <!-- Sidebar -->
  <aside class="admin-sidebar">
    <a href="../index.php" class="logo" style="margin-bottom: 10px;">
      <span class="logo-glow">NOCTURNE</span>
      <span class="logo-tag">ADMIN</span>
    </a>
    <p style="font-size: 0.75rem; color: var(--text-muted);">Hệ thống quản trị PHP & MySQL</p>

    <ul class="admin-nav-links">
      <li>
        <a href="index.php" class="admin-nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">
          📊 Tổng Quan (Dashboard)
        </a>
      </li>
      <li>
        <a href="orders.php" class="admin-nav-link <?= $currentPage === 'orders.php' ? 'active' : '' ?>">
          📦 Quản Lý Đơn Hàng
        </a>
      </li>
      <li>
        <a href="products.php" class="admin-nav-link <?= $currentPage === 'products.php' ? 'active' : '' ?>">
          👕 Quản Lý Sản Phẩm
        </a>
      </li>
      <li style="margin-top: 30px; border-top: 1px solid var(--border-subtle); padding-top: 16px;">
        <a href="../index.php" class="admin-nav-link" target="_blank">
          🌐 Xem Website Khách Hàng ↗
        </a>
      </li>
      <li>
        <a href="logout.php" class="admin-nav-link" style="color: var(--accent-pink);">
          🚪 Đăng Xuất (<?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>)
        </a>
      </li>
    </ul>
  </aside>

  <!-- Main Content Area -->
  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <h2 style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 800;">
          Xin chào, <?= htmlspecialchars($_SESSION['admin_fullname'] ?? 'Quản Trị Viên') ?> 👋
        </h2>
        <p style="font-size: 0.85rem; color: var(--text-muted);">Quản lý cơ sở dữ liệu thời trang Streetwear</p>
      </div>

      <div style="display: flex; gap: 12px; align-items: center;">
        <span style="font-size: 0.85rem; color: var(--text-secondary);">Hôm nay: <?= date('d/m/Y') ?></span>
      </div>
    </div>
