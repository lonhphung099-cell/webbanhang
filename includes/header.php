<!-- 1. TOP ANNOUNCEMENT BAR -->
<div class="announcement-bar">
  <div class="announcement-content">
    <span class="announcement-badge">🔥 DROP MÙA HÈ 2026</span>
    <span>Miễn phí vận chuyển toàn quốc cho đơn hàng từ <strong>500.000đ</strong> | Nhập mã <strong>GENZ10</strong> giảm ngay 10%</span>
  </div>
</div>

<!-- 2. STICKY HEADER & NAVBAR -->
<header class="header">
  <div class="container nav-wrapper">
    <!-- Brand Logo -->
    <a href="index.php" class="logo">
      <span class="logo-glow">NOCTURNE</span>
      <span class="logo-tag">STUDIO</span>
    </a>

    <!-- Desktop Navigation Links -->
    <nav>
      <ul class="nav-menu">
        <li><a href="index.php#home" class="nav-link active">Trang Chủ</a></li>
        <li><a href="index.php#categories" class="nav-link">Bộ Sưu Tập</a></li>
        <li><a href="index.php#products" class="nav-link">Sản Phẩm</a></li>
        <li><a href="index.php#mixmatch" class="nav-link">Phối Đồ (Mix & Match)</a></li>
        <li><a href="index.php#reviews" class="nav-link">Đánh Giá</a></li>
        <li><a href="index.php#community" class="nav-link">#OOTD</a></li>
        <li><a href="admin/index.php" class="nav-link" style="color: var(--accent-gold);" title="Trang quản trị dành cho Admin">⚡ Admin</a></li>
      </ul>
    </nav>

    <!-- Action Buttons -->
    <div class="nav-actions">
      <!-- Theme Toggle -->
      <button class="nav-btn theme-toggle-btn" title="Chuyển chế độ Sáng / Tối">
        <span class="theme-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        </span>
      </button>

      <!-- Order Lookup -->
      <button class="nav-btn" onclick="openOrderLookupModal()" title="Tra cứu đơn hàng">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
          <polyline points="14 2 14 8 20 8"></polyline>
          <line x1="16" y1="13" x2="8" y2="13"></line>
          <line x1="16" y1="17" x2="8" y2="17"></line>
          <polyline points="10 9 9 9 8 9"></polyline>
        </svg>
      </button>

      <!-- Wishlist Button -->
      <button class="nav-btn" onclick="openWishlistModal()" title="Danh sách yêu thích">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
        </svg>
        <span class="badge-count wishlist-badge-count" style="display: none;">0</span>
      </button>

      <!-- Cart Button -->
      <button class="nav-btn" onclick="openCartDrawer()" title="Giỏ hàng">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <path d="M16 10a4 4 0 0 1-8 0"></path>
        </svg>
        <span class="badge-count cart-badge-count" style="display: none;">0</span>
      </button>
    </div>
  </div>
</header>
