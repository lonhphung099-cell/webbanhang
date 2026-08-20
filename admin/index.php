<?php
/**
 * NOCTURNE STUDIO - ADMIN DASHBOARD (BẢNG ĐIỀU KHIỂN TỔNG QUAN)
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/header.php';

$pdo = getDB();

$totalRevenue = 0;
$totalOrders = 0;
$totalProducts = 0;
$activeVouchers = 0;
$recentOrders = [];

if ($pdo) {
    try {
        // Tổng doanh thu
        $stmtRev = $pdo->query("SELECT SUM(total_amount) AS revenue FROM orders WHERE status != 'cancelled'");
        $totalRevenue = $stmtRev->fetch()['revenue'] ?? 0;

        // Tổng đơn hàng
        $stmtOrd = $pdo->query("SELECT COUNT(*) AS total_orders FROM orders");
        $totalOrders = $stmtOrd->fetch()['total_orders'] ?? 0;

        // Tổng sản phẩm
        $stmtProd = $pdo->query("SELECT COUNT(*) AS total_prods FROM products");
        $totalProducts = $stmtProd->fetch()['total_prods'] ?? 0;

        // Mã giảm giá
        $stmtVouc = $pdo->query("SELECT COUNT(*) AS total_vouchers FROM vouchers WHERE status = 'active'");
        $activeVouchers = $stmtVouc->fetch()['total_vouchers'] ?? 0;

        // Đơn hàng gần đây
        $stmtRecent = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 8");
        $recentOrders = $stmtRecent->fetchAll();
    } catch (PDOException $e) {
        // Fallback gracefully
    }
}
?>

<!-- Stat Cards -->
<div class="stat-cards-grid">
  <div class="admin-stat-card">
    <h4>💰 Doanh Thu Thực Tế</h4>
    <div class="val" style="color: var(--accent-cyan);"><?= formatPriceVND($totalRevenue) ?></div>
    <small style="color: var(--text-muted);">Tính từ các đơn không bị hủy</small>
  </div>

  <div class="admin-stat-card">
    <h4>📦 Tổng Đơn Hàng</h4>
    <div class="val"><?= number_format($totalOrders) ?></div>
    <small style="color: var(--accent-green);">Đã ghi nhận trong MySQL</small>
  </div>

  <div class="admin-stat-card">
    <h4>👕 Mẫu Sản Phẩm</h4>
    <div class="val"><?= number_format($totalProducts) ?></div>
    <small style="color: var(--accent-purple);">Đang mở bán trên web</small>
  </div>

  <div class="admin-stat-card">
    <h4>🏷️ Mã Voucher Active</h4>
    <div class="val" style="color: var(--accent-gold);"><?= number_format($activeVouchers) ?></div>
    <small style="color: var(--text-muted);">Đang cho phép áp dụng</small>
  </div>
</div>

<!-- Recent Orders Table -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
  <h3 style="font-family: var(--font-display); font-size: 1.3rem; font-weight: 800;">
    ĐƠN HÀNG MỚI NHẤT
  </h3>
  <a href="orders.php" class="btn btn-outline" style="padding: 6px 14px; font-size: 0.85rem;">Xem Tất Cả Đơn Hàng →</a>
</div>

<table class="admin-table">
  <thead>
    <tr>
      <th>Mã Đơn Hàng</th>
      <th>Khách Hàng</th>
      <th>Số Điện Thoại</th>
      <th>Tổng Tiền</th>
      <th>Thanh Toán</th>
      <th>Trạng Thái</th>
      <th>Thời Gian</th>
      <th>Thao Tác</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($recentOrders)): ?>
      <?php foreach ($recentOrders as $ord): ?>
        <tr>
          <td><strong style="color: var(--accent-cyan);"><?= htmlspecialchars($ord['order_code']) ?></strong></td>
          <td><strong><?= htmlspecialchars($ord['customer_name']) ?></strong><br><small style="color: var(--text-muted);"><?= htmlspecialchars($ord['customer_city']) ?></small></td>
          <td><?= htmlspecialchars($ord['customer_phone']) ?></td>
          <td><strong><?= formatPriceVND($ord['total_amount']) ?></strong></td>
          <td><small><?= htmlspecialchars($ord['payment_method']) ?></small></td>
          <td>
            <span class="badge-status status-<?= htmlspecialchars($ord['status']) ?>">
              <?= htmlspecialchars($ord['status']) ?>
            </span>
          </td>
          <td><small><?= date('d/m/Y H:i', strtotime($ord['created_at'])) ?></small></td>
          <td>
            <a href="orders.php?view=<?= $ord['id'] ?>" class="btn btn-primary" style="padding: 4px 10px; font-size: 0.75rem;">Chi Tiết</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">
          Chưa có đơn hàng nào trong cơ sở dữ liệu. Hãy đặt đơn thử trên trang chủ!
        </td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/footer.php'; ?>
