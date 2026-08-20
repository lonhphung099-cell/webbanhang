<?php
/**
 * NOCTURNE STUDIO - QUẢN LÝ ĐƠN HÀNG (ADMIN ORDERS)
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/header.php';

$pdo = getDB();
$message = '';
$error = '';

// Xử lý cập nhật trạng thái đơn hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $orderId = (int)$_POST['order_id'];
    $newStatus = trim($_POST['status']);

    if ($pdo) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $orderId]);
        $message = "Đã cập nhật trạng thái đơn hàng sang: " . strtoupper($newStatus);
    }
}

// Xử lý xóa đơn hàng
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    if ($pdo) {
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$delId]);
        $message = "Đã xóa đơn hàng khỏi cơ sở dữ liệu!";
    }
}

// Xem chi tiết một đơn hàng cụ thể
$viewOrder = null;
$viewItems = [];
if (isset($_GET['view'])) {
    $viewId = (int)$_GET['view'];
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$viewId]);
        $viewOrder = $stmt->fetch();

        if ($viewOrder) {
            $stmtItems = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
            $stmtItems->execute([$viewId]);
            $viewItems = $stmtItems->fetchAll();
        }
    }
}

// Lấy danh sách tất cả đơn hàng
$ordersList = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
    $ordersList = $stmt->fetchAll();
}
?>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
  <h2 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">
    QUẢN LÝ ĐƠN HÀNG (<?= count($ordersList) ?> đơn)
  </h2>
</div>

<?php if (!empty($message)): ?>
  <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid var(--accent-green); color: var(--accent-green); padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: 20px; font-weight: 600;">
    ✓ <?= htmlspecialchars($message) ?>
  </div>
<?php endif; ?>

<?php if ($viewOrder): ?>
  <!-- Chi Tiết Đơn Hàng Modal / Box -->
  <div style="background: var(--bg-secondary); border: 1px solid var(--border-active); border-radius: var(--radius-lg); padding: 28px; margin-bottom: 36px;">
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-subtle); padding-bottom: 16px; margin-bottom: 20px;">
      <div>
        <h3 style="font-family: var(--font-display); font-size: 1.3rem; color: var(--accent-cyan);">
          CHI TIẾT ĐƠN HÀNG #<?= htmlspecialchars($viewOrder['order_code']) ?>
        </h3>
        <small style="color: var(--text-muted);">Ngày tạo: <?= date('d/m/Y H:i:s', strtotime($viewOrder['created_at'])) ?></small>
      </div>
      <a href="orders.php" class="btn btn-outline" style="padding: 6px 14px; font-size: 0.85rem;">✕ Đóng xem chi tiết</a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 24px;">
      <!-- Khách hàng -->
      <div style="background: var(--bg-tertiary); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border-subtle);">
        <h4 style="font-size: 0.95rem; color: var(--accent-cyan); margin-bottom: 12px; text-transform: uppercase;">Thông Tin Người Nhận</h4>
        <p><strong>Họ tên:</strong> <?= htmlspecialchars($viewOrder['customer_name']) ?></p>
        <p><strong>SĐT:</strong> <?= htmlspecialchars($viewOrder['customer_phone']) ?></p>
        <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($viewOrder['customer_address']) ?>, <?= htmlspecialchars($viewOrder['customer_city']) ?></p>
        <p><strong>Ghi chú:</strong> <?= htmlspecialchars($viewOrder['customer_note'] ?: 'Không có') ?></p>
      </div>

      <!-- Thanh toán & Đổi trạng thái -->
      <div style="background: var(--bg-tertiary); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border-subtle);">
        <h4 style="font-size: 0.95rem; color: var(--accent-gold); margin-bottom: 12px; text-transform: uppercase;">Thanh Toán & Trạng Thái</h4>
        <p><strong>Phương thức:</strong> <?= htmlspecialchars($viewOrder['payment_method']) ?></p>
        <p><strong>Tạm tính:</strong> <?= formatPriceVND($viewOrder['subtotal']) ?></p>
        <p><strong>Giảm giá:</strong> -<?= formatPriceVND($viewOrder['discount']) ?></p>
        <p><strong>Phí ship:</strong> <?= formatPriceVND($viewOrder['shipping_fee']) ?></p>
        <p style="font-size: 1.1rem; color: var(--accent-cyan); margin-top: 6px;"><strong>Tổng thanh toán:</strong> <?= formatPriceVND($viewOrder['total_amount']) ?></p>

        <!-- Form cập nhật trạng thái -->
        <form method="POST" action="orders.php?view=<?= $viewOrder['id'] ?>" style="display: flex; gap: 10px; align-items: center; margin-top: 16px;">
          <input type="hidden" name="action" value="update_status">
          <input type="hidden" name="order_id" value="<?= $viewOrder['id'] ?>">
          <select name="status" class="form-control" style="background: var(--bg-secondary); width: auto; flex: 1;">
            <option value="pending" <?= $viewOrder['status'] === 'pending' ? 'selected' : '' ?>>Chờ xử lý (Pending)</option>
            <option value="processing" <?= $viewOrder['status'] === 'processing' ? 'selected' : '' ?>>Đang đóng gói (Processing)</option>
            <option value="shipping" <?= $viewOrder['status'] === 'shipping' ? 'selected' : '' ?>>Đang giao hàng (Shipping)</option>
            <option value="completed" <?= $viewOrder['status'] === 'completed' ? 'selected' : '' ?>>Đã hoàn thành (Completed)</option>
            <option value="cancelled" <?= $viewOrder['status'] === 'cancelled' ? 'selected' : '' ?>>Đã hủy (Cancelled)</option>
          </select>
          <button type="submit" class="btn btn-primary" style="padding: 10px 16px;">Cập Nhật</button>
        </form>
      </div>
    </div>

    <!-- Danh sách sản phẩm mua -->
    <h4 style="margin-bottom: 12px; font-size: 0.95rem; text-transform: uppercase;">Danh Sách Món Hàng (<?= count($viewItems) ?> món)</h4>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Hình Ảnh</th>
          <th>Tên Sản Phẩm</th>
          <th>Size</th>
          <th>Màu Sắc</th>
          <th>Số Lượng</th>
          <th>Đơn Giá</th>
          <th>Thành Tiền</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($viewItems as $it): ?>
          <tr>
            <td><img src="<?= htmlspecialchars($it['image']) ?>" alt="Thumb" style="width: 50px; height: 50px; border-radius: var(--radius-sm); object-fit: cover;"></td>
            <td><strong><?= htmlspecialchars($it['product_name']) ?></strong></td>
            <td><span class="badge-count" style="position: static;"><?= htmlspecialchars($it['size']) ?></span></td>
            <td><?= htmlspecialchars($it['color']) ?></td>
            <td><?= $it['quantity'] ?></td>
            <td><?= formatPriceVND($it['price']) ?></td>
            <td><strong><?= formatPriceVND($it['price'] * $it['quantity']) ?></strong></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<!-- Bảng toàn bộ đơn hàng -->
<table class="admin-table">
  <thead>
    <tr>
      <th>Mã Đơn</th>
      <th>Khách Hàng</th>
      <th>Số Điện Thoại</th>
      <th>Địa Chỉ</th>
      <th>Tổng Tiền</th>
      <th>Hình Thức</th>
      <th>Trạng Thái</th>
      <th>Ngày Đặt</th>
      <th>Thao Tác</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($ordersList)): ?>
      <?php foreach ($ordersList as $o): ?>
        <tr>
          <td><strong style="color: var(--accent-cyan);"><?= htmlspecialchars($o['order_code']) ?></strong></td>
          <td><?= htmlspecialchars($o['customer_name']) ?></td>
          <td><?= htmlspecialchars($o['customer_phone']) ?></td>
          <td><small><?= htmlspecialchars($o['customer_city']) ?></small></td>
          <td><strong><?= formatPriceVND($o['total_amount']) ?></strong></td>
          <td><small><?= htmlspecialchars($o['payment_method']) ?></small></td>
          <td>
            <span class="badge-status status-<?= htmlspecialchars($o['status']) ?>">
              <?= htmlspecialchars($o['status']) ?>
            </span>
          </td>
          <td><small><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></small></td>
          <td>
            <div style="display: flex; gap: 6px;">
              <a href="orders.php?view=<?= $o['id'] ?>" class="btn btn-primary" style="padding: 4px 8px; font-size: 0.75rem;">Xem</a>
              <a href="orders.php?delete=<?= $o['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?');" class="btn btn-outline" style="padding: 4px 8px; font-size: 0.75rem; color: var(--accent-pink);">Xóa</a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="9" style="text-align: center; padding: 40px; color: var(--text-muted);">
          Chưa có đơn hàng nào trong cơ sở dữ liệu.
        </td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/footer.php'; ?>
