<?php
/**
 * NOCTURNE STUDIO - QUẢN LÝ SẢN PHẨM (ADMIN PRODUCTS)
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/header.php';

$pdo = getDB();
$message = '';
$error = '';

// Xử lý thêm sản phẩm mới
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_product') {
    $id = trim($_POST['id']);
    $name = trim($_POST['name']);
    $categoryId = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $origPrice = !empty($_POST['original_price']) ? (float)$_POST['original_price'] : $price;
    $stock = (int)$_POST['stock'];
    $badge = trim($_POST['badge']);
    $image = trim($_POST['image']);
    $description = trim($_POST['description']);
    $sizes = trim($_POST['sizes']);

    if ($pdo && !empty($id) && !empty($name) && !empty($image)) {
        try {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
            $stmt = $pdo->prepare("INSERT INTO products 
                (id, name, slug, category_id, price, original_price, stock, badge, image, description, sizes, is_trending) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
            $stmt->execute([$id, $name, $slug, $categoryId, $price, $origPrice, $stock, $badge, $image, $description, $sizes]);
            $message = "Thêm sản phẩm [{$name}] thành công!";
        } catch (PDOException $e) {
            $error = "Lỗi: " . $e->getMessage();
        }
    } else {
        $error = "Vui lòng nhập đầy đủ mã SP, tên sản phẩm và link ảnh!";
    }
}

// Xử lý xóa sản phẩm
if (isset($_GET['delete'])) {
    $delId = trim($_GET['delete']);
    if ($pdo) {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$delId]);
        $message = "Đã xóa sản phẩm {$delId} khỏi cơ sở dữ liệu!";
    }
}

// Lấy danh mục
$categories = [];
if ($pdo) {
    $stmtCat = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
    $categories = $stmtCat->fetchAll();
}

// Lấy danh sách sản phẩm
$productsList = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id ASC");
    $productsList = $stmt->fetchAll();
}
?>

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
  <h2 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">
    QUẢN LÝ SẢN PHẨM (<?= count($productsList) ?> sản phẩm)
  </h2>
  <button class="btn btn-primary" onclick="document.getElementById('addProductBox').style.display = 'block';">+ Thêm Sản Phẩm Mới</button>
</div>

<?php if (!empty($message)): ?>
  <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid var(--accent-green); color: var(--accent-green); padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: 20px; font-weight: 600;">
    ✓ <?= htmlspecialchars($message) ?>
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid var(--accent-pink); color: var(--accent-pink); padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: 20px; font-weight: 600;">
    ✕ <?= htmlspecialchars($error) ?>
  </div>
<?php endif; ?>

<!-- Box Thêm Sản Phẩm Mới -->
<div id="addProductBox" style="display: none; background: var(--bg-secondary); border: 1px solid var(--border-active); border-radius: var(--radius-lg); padding: 28px; margin-bottom: 30px;">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3 style="font-family: var(--font-display); font-size: 1.3rem; color: var(--accent-cyan);">THÊM SẢN PHẨM STREETWEAR MỚI</h3>
    <button onclick="document.getElementById('addProductBox').style.display = 'none';" style="color: var(--text-muted); font-size: 1.2rem; cursor: pointer;">✕</button>
  </div>

  <form method="POST" action="products.php">
    <input type="hidden" name="action" value="add_product">
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
      <div class="form-group">
        <label>Mã Sản Phẩm (VD: NOC-13) *</label>
        <input type="text" name="id" class="form-control" placeholder="NOC-13" required>
      </div>
      <div class="form-group">
        <label>Tên Sản Phẩm *</label>
        <input type="text" name="name" class="form-control" placeholder="Áo Thun..." required>
      </div>
      <div class="form-group">
        <label>Danh Mục *</label>
        <select name="category_id" class="form-control" style="background: var(--bg-tertiary);">
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Giá Bán (VNĐ) *</label>
        <input type="number" name="price" class="form-control" placeholder="380000" required>
      </div>
      <div class="form-group">
        <label>Giá Gốc (Trước giảm)</label>
        <input type="number" name="original_price" class="form-control" placeholder="480000">
      </div>
      <div class="form-group">
        <label>Số Lượng Tồn Kho</label>
        <input type="number" name="stock" class="form-control" value="30">
      </div>
      <div class="form-group">
        <label>Badge Nổi Bật (VD: Hot Drop, Best Seller)</label>
        <input type="text" name="badge" class="form-control" placeholder="Hot Drop">
      </div>
      <div class="form-group">
        <label>Danh Sách Size (Cách nhau bởi dấu phẩy)</label>
        <input type="text" name="sizes" class="form-control" value="S,M,L,XL,Oversize">
      </div>
      <div class="form-group">
        <label>Link Ảnh Đại Diện (URL Unsplash / Image) *</label>
        <input type="url" name="image" class="form-control" placeholder="https://images.unsplash.com/..." required>
      </div>
    </div>
    <div class="form-group" style="margin-top: 14px;">
      <label>Mô Tả Sản Phẩm</label>
      <textarea name="description" class="form-control" style="height: 80px; padding: 10px;" placeholder="Mô tả chất liệu, form dáng..."></textarea>
    </div>
    <div style="margin-top: 20px; display: flex; gap: 12px;">
      <button type="submit" class="btn btn-primary">Lưu Sản Phẩm Vào CSDL</button>
      <button type="button" class="btn btn-outline" onclick="document.getElementById('addProductBox').style.display = 'none';">Hủy</button>
    </div>
  </form>
</div>

<!-- Bảng Sản Phẩm -->
<table class="admin-table">
  <thead>
    <tr>
      <th>Ảnh</th>
      <th>Mã SP</th>
      <th>Tên Sản Phẩm</th>
      <th>Danh Mục</th>
      <th>Giá Bán</th>
      <th>Tồn Kho</th>
      <th>Badge</th>
      <th>Thao Tác</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($productsList)): ?>
      <?php foreach ($productsList as $p): ?>
        <tr>
          <td><img src="<?= htmlspecialchars($p['image']) ?>" alt="Thumb" style="width: 45px; height: 45px; border-radius: var(--radius-sm); object-fit: cover;"></td>
          <td><strong style="color: var(--accent-cyan);"><?= htmlspecialchars($p['id']) ?></strong></td>
          <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
          <td><?= htmlspecialchars($p['category_name']) ?></td>
          <td><strong style="color: var(--accent-green);"><?= formatPriceVND($p['price']) ?></strong></td>
          <td><?= $p['stock'] ?> cái</td>
          <td>
            <?php if (!empty($p['badge'])): ?>
              <span class="product-badge" style="position: static;"><?= htmlspecialchars($p['badge']) ?></span>
            <?php else: ?>
              <span style="color: var(--text-muted);">-</span>
            <?php endif; ?>
          </td>
          <td>
            <a href="products.php?delete=<?= urlencode($p['id']) ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');" class="btn btn-outline" style="padding: 4px 8px; font-size: 0.75rem; color: var(--accent-pink);">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-muted);">
          Chưa có sản phẩm nào trong CSDL.
        </td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/footer.php'; ?>
