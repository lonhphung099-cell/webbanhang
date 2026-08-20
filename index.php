<?php
/**
 * NOCTURNE STUDIO - TRANG CHỦ WEBSITE BÁN QUẦN ÁO STREETWEAR (PHP + MYSQL)
 */

require_once __DIR__ . '/config/db.php';

$pdo = getDB();

// Lấy danh sách danh mục từ MySQL
$categories = [];
$featuredProducts = [];
$reviews = [];

if ($pdo) {
    try {
        $stmtCat = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
        $categories = $stmtCat->fetchAll();

        $stmtProd = $pdo->query("SELECT p.*, c.name AS category_name, c.slug AS category_slug 
                                 FROM products p 
                                 JOIN categories c ON p.category_id = c.id 
                                 ORDER BY p.is_trending DESC, p.id ASC");
        $featuredProducts = $stmtProd->fetchAll();

        $stmtRev = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC LIMIT 3");
        $reviews = $stmtRev->fetchAll();
    } catch (PDOException $e) {
        // Fallback gracefully
    }
}
?>
<!DOCTYPE html>
<html lang="vi" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="NOCTURNE STUDIO - Thương hiệu thời trang Streetwear, Y2K & Cyber Aesthetic hàng đầu cho giới trẻ. Đa dạng mẫu áo thun oversize, hoodie boxy, quần parachute, varsity jacket.">
  <meta name="keywords" content="thời trang giới trẻ, streetwear việt nam, áo thun oversize, hoodie boxy, quần parachute, y2k style, nocturne studio">
  <meta property="og:title" content="NOCTURNE STUDIO | Gen Z Streetwear & Urban Fashion (PHP & MySQL)">
  <meta property="og:description" content="Khám phá bộ sưu tập thời trang đường phố chuẩn gu giới trẻ với ưu đãi độc quyền.">
  <meta property="og:image" content="https://images.unsplash.com/photo-1509967419530-da38b4704bc6?auto=format&fit=crop&w=1200&q=80">
  <title>NOCTURNE STUDIO | Đồ Án Website Thời Trang Giới Trẻ PHP & MySQL</title>

  <!-- Google Fonts & Stylesheets -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/components.css">
</head>
<body>

  <!-- HEADER -->
  <?php include __DIR__ . '/includes/header.php'; ?>

  <?php if (!$pdo): ?>
  <!-- Cảnh báo kết nối Database nếu người dùng chưa bật MySQL hoặc chưa import file .sql -->
  <div style="background: linear-gradient(135deg, #ef4444, #b91c1c); color: #fff; padding: 14px 24px; text-align: center; font-size: 0.9rem; font-weight: 700;">
    ⚠️ <strong>Thông báo cơ sở dữ liệu:</strong> Chưa kết nối được MySQL. Vui lòng bật XAMPP/MySQL và import file <code>database/nocturne_db.sql</code> vào phpMyAdmin. (Hệ thống sẽ chạy ở chế độ Client Mockup tạm thời).
  </div>
  <?php endif; ?>

  <!-- 3. HERO BANNER SECTION -->
  <section id="home" class="hero">
    <div class="hero-glow-bg"></div>
    <div class="hero-glow-bg-2"></div>
    
    <div class="container hero-grid">
      <div class="hero-content">
        <div class="hero-tag">
          <span>⚡ NEW COLLECTION DROP 2026</span>
        </div>
        <h1 class="hero-title">
          <span>ĐỊNH HÌNH GU</span>
          <span class="hero-title-highlight">STREETWEAR GEN Z</span>
          <span>BẤT QUY TẮC</span>
        </h1>
        <p class="hero-desc">
          Khám phá không gian thời trang đậm chất Y2K, Cyberpunk & Minimalism. Tự tin thể hiện cá tính riêng với chất liệu cao cấp chuẩn form quốc tế.
        </p>
        <div class="hero-btns">
          <a href="#products" class="btn btn-primary">
            <span>Khám Phá Ngay</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="#mixmatch" class="btn btn-outline">
            <span>Thử Phối Đồ Ảo</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
          </a>
        </div>

        <div class="hero-stats">
          <div class="stat-item">
            <h3>15K+</h3>
            <p>Khách hàng Gen Z</p>
          </div>
          <div class="stat-item">
            <h3>99.8%</h3>
            <p>Đánh giá 5 sao</p>
          </div>
          <div class="stat-item">
            <h3>2 Giờ</h3>
            <p>Giao hỏa tốc nội thành</p>
          </div>
        </div>
      </div>

      <!-- Hero Visual Showcase -->
      <div class="hero-visual">
        <div class="hero-card-stack">
          <img src="https://images.unsplash.com/photo-1509967419530-da38b4704bc6?auto=format&fit=crop&w=900&q=80" alt="Streetwear Hero" class="hero-image-main">
          <div class="hero-floating-badge">
            <div class="floating-info">
              <h4>Hoodie Nỉ Bông Boxy Fit</h4>
              <p>Mẫu Drop Bán Chạy Nhất #1</p>
            </div>
            <button class="btn btn-primary" style="padding: 8px 16px; font-size: 0.85rem;" onclick="addToCart('NOC-02')">
              + Mua Ngay
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. TRUST BADGES / FEATURES -->
  <section class="container">
    <div class="features-grid">
      <div class="feature-item">
        <div class="feature-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="feature-text">
          <h4>Cam Kết Chính Hãng</h4>
          <p>100% Cotton định lượng cao & Form chuẩn</p>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
        </div>
        <div class="feature-text">
          <h4>Đổi Trả Trong 30 Ngày</h4>
          <p>Hỗ trợ đổi size tận nơi miễn phí</p>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        </div>
        <div class="feature-text">
          <h4>Thanh Toán Linh Hoạt</h4>
          <p>VietQR, MoMo và COD nhận hàng</p>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/></svg>
        </div>
        <div class="feature-text">
          <h4>Hỗ Trợ 24/7</h4>
          <p>Tư vấn phối đồ & chọn size chuẩn xác</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. CATEGORIES SHOWCASE -->
  <section id="categories" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">DANH MỤC NỔI BẬT</span>
        <h2 class="section-title">KHÁM PHÁ THEO PHONG CÁCH</h2>
        <p class="section-subtitle">Mỗi danh mục là một tuyên ngôn phong cách riêng biệt dành cho các tín đồ thời trang.</p>
      </div>

      <div class="categories-grid">
        <?php if (!empty($categories)): ?>
          <?php foreach ($categories as $cat): ?>
            <div class="category-card" onclick="filterByCategory('<?= htmlspecialchars($cat['slug']) ?>')">
              <img src="<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['name']) ?>">
              <div class="category-overlay">
                <h3><?= htmlspecialchars($cat['name']) ?></h3>
                <p><?= htmlspecialchars($cat['description']) ?> →</p>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="category-card" onclick="filterByCategory('tshirt')">
            <img src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=700&q=80" alt="Áo Thun">
            <div class="category-overlay">
              <h3>Áo Thun & Baby Tee</h3>
              <p>Form Boxy & Graphic In Nổi →</p>
            </div>
          </div>
          <div class="category-card" onclick="filterByCategory('hoodie')">
            <img src="https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=700&q=80" alt="Hoodie & Sweater">
            <div class="category-overlay">
              <h3>Hoodie & Sweater</h3>
              <p>Nỉ Bông 380GSM Cực Dày →</p>
            </div>
          </div>
          <div class="category-card" onclick="filterByCategory('pants')">
            <img src="https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=700&q=80" alt="Quần Parachute">
            <div class="category-overlay">
              <h3>Quần Dài & Shorts</h3>
              <p>Parachute & Wide-Leg Denim →</p>
            </div>
          </div>
          <div class="category-card" onclick="filterByCategory('jacket')">
            <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=700&q=80" alt="Áo Khoác">
            <div class="category-overlay">
              <h3>Áo Khoác Varsity & Gió</h3>
              <p>Techwear & Leather Bomber →</p>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- 6. PRODUCT CATALOG & FILTERS -->
  <section id="products" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">DROP MỚI NHẤT</span>
        <h2 class="section-title">BỘ SƯU TẬP NOCTURNE</h2>
        <p class="section-subtitle">Dữ liệu sản phẩm được đồng bộ trực tiếp từ MySQL Database.</p>
      </div>

      <!-- Filter Controls Bar -->
      <div class="filter-wrapper">
        <div class="filter-top-row">
          <!-- Live Search Input -->
          <div class="search-box">
            <input type="text" id="searchInput" placeholder="Tìm theo tên áo, quần, chất liệu, mã...">
            <span class="search-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
          </div>

          <!-- Category Filter Tabs -->
          <div class="category-tabs">
            <button class="tab-btn active" data-category="all">Tất Cả</button>
            <button class="tab-btn" data-category="tshirt">Áo Thun</button>
            <button class="tab-btn" data-category="hoodie">Hoodie & Sweater</button>
            <button class="tab-btn" data-category="pants">Quần Dài & Short</button>
            <button class="tab-btn" data-category="jacket">Áo Khoác</button>
            <button class="tab-btn" data-category="accessories">Phụ Kiện</button>
          </div>
        </div>

        <!-- Filter Bottom Row (Sizes, Sort, Count) -->
        <div class="filter-bottom-row">
          <div class="filter-group">
            <span class="filter-label">Chọn Size:</span>
            <div class="size-pills">
              <button class="size-pill" data-size="S">S</button>
              <button class="size-pill" data-size="M">M</button>
              <button class="size-pill" data-size="L">L</button>
              <button class="size-pill" data-size="XL">XL</button>
              <button class="size-pill" data-size="Oversize" style="width: auto; padding: 0 10px;">Oversize</button>
            </div>
          </div>

          <div class="filter-group">
            <span id="productsFoundCount" style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;"></span>
            <select class="sort-select" id="sortSelect">
              <option value="featured">Nổi Bật Nhất</option>
              <option value="newest">Mới Nhất</option>
              <option value="price-asc">Giá: Thấp đến Cao</option>
              <option value="price-desc">Giá: Cao đến Thấp</option>
              <option value="rating">Đánh Giá Cao Nhất</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Products Grid Container -->
      <div class="products-grid" id="productsGrid">
        <!-- Rendered dynamically via filter.js interacting with api/products.php -->
      </div>
    </div>
  </section>

  <!-- 7. MIX & MATCH SECTION (OUTFIT BUILDER) -->
  <section id="mixmatch" class="section mixmatch-section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">TÍNH NĂNG ĐỘC BẢN</span>
        <h2 class="section-title">PHỐI ĐỒ TƯƠNG TÁC (MIX & MATCH)</h2>
        <p class="section-subtitle">Tự do phối Áo + Quần + Phụ kiện để tạo nên set đồ ưng ý và nhận ngay ưu đãi giảm 15% cho combo.</p>
      </div>

      <div class="mixmatch-container">
        <!-- Live Outfit Preview Column -->
        <div class="outfit-display">
          <div class="outfit-item-preview">
            <span class="outfit-slot-label">Áo (Top)</span>
            <img id="previewTopImg" src="" alt="Top Preview">
          </div>
          <div class="outfit-item-preview">
            <span class="outfit-slot-label">Quần (Bottom)</span>
            <img id="previewBottomImg" src="" alt="Bottom Preview">
          </div>
          <div class="outfit-item-preview" style="height: 120px;">
            <span class="outfit-slot-label">Phụ Kiện (Accessory)</span>
            <img id="previewAccImg" src="" alt="Accessory Preview">
          </div>
        </div>

        <!-- Selection Controls Column -->
        <div class="mixmatch-selector">
          <!-- Tops Selector -->
          <div class="selector-group">
            <h4>1. Chọn Áo (Tops)</h4>
            <div class="items-slider" id="mixTopsList"></div>
          </div>

          <!-- Bottoms Selector -->
          <div class="selector-group">
            <h4>2. Chọn Quần (Bottoms)</h4>
            <div class="items-slider" id="mixBottomsList"></div>
          </div>

          <!-- Accessories Selector -->
          <div class="selector-group">
            <h4>3. Chọn Phụ Kiện (Accessories)</h4>
            <div class="items-slider" id="mixAccessoriesList"></div>
          </div>

          <!-- Combo Price & Add Cart Bar -->
          <div class="mixmatch-checkout-bar">
            <div class="combo-price-wrap">
              <span class="combo-label">Giá Combo (-15%):</span>
              <div style="display: flex; align-items: baseline; gap: 8px;">
                <span class="combo-price" id="mixMatchTotalPrice">0đ</span>
                <span id="mixMatchOrigPrice" style="font-size: 0.95rem; color: var(--text-muted); text-decoration: line-through;">0đ</span>
              </div>
            </div>

            <button class="btn btn-primary" onclick="addOutfitToCart()">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
              <span>Thêm Trọn Set</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. REVIEWS & COMMUNITY FEED -->
  <section id="reviews" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">FEEDBACK KHÁCH HÀNG</span>
        <h2 class="section-title">GIỚI TRẺ NÓI GÌ VỀ NOCTURNE?</h2>
        <p class="section-subtitle">Hơn 15.000 khách hàng đã tin tưởng và đồng hành cùng phong cách của chúng tôi.</p>
      </div>

      <div class="reviews-grid" id="reviewsContainer">
        <!-- Rendered by main.js / PHP -->
      </div>
    </div>
  </section>

  <!-- 9. #OOTD INSTAGRAM FEED -->
  <section id="community" class="section" style="padding-top: 0;">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">CỘNG ĐỒNG #NOCTURNE_OOTD</span>
        <h2 class="section-title">CHECK-IN STREETWEAR</h2>
        <p class="section-subtitle">Gắn thẻ <strong>@nocturne.studio</strong> trên Instagram / TikTok để xuất hiện trên trang chủ và nhận voucher 100k!</p>
      </div>

      <div class="community-grid" id="communityFeed">
        <!-- Rendered by main.js -->
      </div>
    </div>
  </section>

  <!-- 10. NEWSLETTER BOX -->
  <section class="container">
    <div class="newsletter-card">
      <h2 style="font-family: var(--font-display); font-size: 2.2rem; font-weight: 900; margin-bottom: 12px;">NHẬN VOUCHER 50.000Đ NGAY</h2>
      <p style="color: var(--text-secondary); max-width: 500px; margin: 0 auto;">Đăng ký nhận thông tin về các đợt Drop giới hạn và nhận ngay mã quà tặng cho đơn đầu tiên.</p>
      <form class="newsletter-form" onsubmit="submitNewsletter(event)">
        <input type="email" id="newsletterEmail" placeholder="Nhập địa chỉ email của bạn..." required>
        <button type="submit" class="btn btn-primary">Đăng Ký</button>
      </form>
    </div>
  </section>

  <!-- FOOTER -->
  <?php include __DIR__ . '/includes/footer.php'; ?>

  <!-- MODALS -->
  <?php include __DIR__ . '/includes/modals.php'; ?>

  <!-- JavaScript Modules -->
  <script src="js/data.js"></script>
  <script src="js/cart.js"></script>
  <script src="js/filter.js"></script>
  <script src="js/mixmatch.js"></script>
  <script src="js/main.js"></script>

  <script>
    function filterByCategory(slug) {
      const tab = document.querySelector(`.category-tabs .tab-btn[data-category="${slug}"]`);
      if (tab) tab.click();
      window.location.href = '#products';
    }

    function closeAllModals() {
      document.querySelectorAll(".modal-container").forEach(m => m.classList.remove("active"));
      document.getElementById("modalBackdrop").classList.remove("active");
    }
  </script>
</body>
</html>
