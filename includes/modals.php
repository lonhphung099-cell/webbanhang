<!-- MODALS & DRAWERS TEMPLATE -->

<!-- Backdrop -->
<div class="modal-backdrop" id="modalBackdrop" onclick="closeAllModals()"></div>
<div class="drawer-backdrop" id="drawerBackdrop" onclick="closeCartDrawer()"></div>

<!-- CART DRAWER -->
<aside class="cart-drawer" id="cartDrawer">
  <div class="drawer-header">
    <h3>
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
      <span>Giỏ Hàng Của Bạn</span>
    </h3>
    <button class="drawer-close" onclick="closeCartDrawer()" title="Đóng giỏ hàng">✕</button>
  </div>

  <!-- Free Shipping Progress -->
  <div class="freeship-progress-box">
    <div class="freeship-text" id="freeshipText"></div>
    <div class="progress-bar-bg">
      <div class="progress-bar-fill" id="freeshipFill"></div>
    </div>
  </div>

  <!-- Items List -->
  <div class="cart-items-body" id="cartItemsContainer"></div>

  <!-- Footer & Checkout -->
  <div class="drawer-footer">
    <div class="voucher-box">
      <input type="text" id="voucherInput" placeholder="Mã giảm giá (GENZ10, VIP20)...">
      <button class="btn-voucher-apply" onclick="applyVoucher()">Áp Dụng</button>
    </div>

    <div id="voucherActiveTag" class="active-voucher-tag" style="display: none;"></div>

    <div class="summary-row">
      <span>Tạm tính:</span>
      <strong id="cartSubtotal">0đ</strong>
    </div>
    <div class="summary-row">
      <span>Giảm giá:</span>
      <strong id="cartDiscount" style="color: var(--accent-pink);">0đ</strong>
    </div>
    <div class="summary-row">
      <span>Phí vận chuyển:</span>
      <strong id="cartShipping">0đ</strong>
    </div>
    <div class="summary-row total">
      <span>Tổng thanh toán:</span>
      <span id="cartTotal" style="color: var(--accent-cyan);">0đ</span>
    </div>

    <button class="btn btn-primary btn-checkout" onclick="openCheckoutModal()">Tiến Hành Đặt Hàng →</button>
  </div>
</aside>

<!-- QUICK VIEW MODAL -->
<div class="modal-container" id="quickViewModal">
  <button class="modal-close-btn" onclick="closeQuickView()">✕</button>
  <div class="quickview-grid">
    <!-- Gallery -->
    <div class="qv-gallery">
      <div class="qv-main-img-box">
        <img id="qvMainImg" src="" alt="Quick View Main">
      </div>
      <div class="qv-thumbs-row" id="qvThumbs"></div>
    </div>

    <!-- Info -->
    <div class="qv-info">
      <div class="qv-category" id="qvCategory">Áo Thun</div>
      <h2 class="qv-title" id="qvTitle">Tên sản phẩm</h2>
      
      <div class="qv-price-row">
        <span class="qv-price" id="qvPrice">0đ</span>
        <span class="qv-original-price" id="qvOriginalPrice"></span>
      </div>

      <p class="qv-desc" id="qvDescription">Mô tả sản phẩm...</p>

      <!-- Color selector -->
      <div class="qv-section-label">Màu Sắc:</div>
      <div class="qv-color-swatches" id="qvColors"></div>

      <!-- Size selector -->
      <div class="qv-section-label">
        <span>Kích Cỡ (Size):</span>
        <span class="size-guide-link" onclick="openSizeGuide()">📏 Bảng Hướng Dẫn Chọn Size</span>
      </div>
      <div class="qv-sizes-row" id="qvSizes"></div>

      <!-- Specs -->
      <div class="qv-section-label">Thông Số & Chất Liệu:</div>
      <div id="qvSpecs" style="margin-bottom: 24px;"></div>

      <!-- Action -->
      <div class="qv-actions-row">
        <button class="btn btn-primary" style="flex: 1;" onclick="addQuickViewToCart()">
          + Thêm Vào Giỏ Hàng
        </button>
      </div>
    </div>
  </div>
</div>

<!-- SIZE GUIDE MODAL -->
<div class="modal-container size-guide-modal" id="sizeGuideModal">
  <button class="modal-close-btn" onclick="closeSizeGuide()">✕</button>
  <h3 style="font-family: var(--font-display); font-size: 1.4rem; font-weight: 800; margin-bottom: 6px;">BẢNG HƯỚNG DẪN CHỌN SIZE CHUẨN GEN Z</h3>
  <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 20px;">Dành riêng cho form dáng Streetwear & Oversize tại NOCTURNE STUDIO.</p>
  
  <h4 style="font-size: 0.95rem; color: var(--accent-cyan); margin-bottom: 8px;">1. Bảng Size Áo (T-Shirt, Hoodie, Outerwear):</h4>
  <table class="size-table">
    <thead>
      <tr>
        <th>Size</th>
        <th>Chiều Cao</th>
        <th>Cân Nặng</th>
        <th>Dài Áo</th>
        <th>Rộng Ngực</th>
      </tr>
    </thead>
    <tbody>
      <tr><td><strong>S</strong></td><td>1m50 - 1m62</td><td>45kg - 53kg</td><td>68cm</td><td>106cm</td></tr>
      <tr><td><strong>M</strong></td><td>1m63 - 1m70</td><td>54kg - 63kg</td><td>71cm</td><td>112cm</td></tr>
      <tr><td><strong>L</strong></td><td>1m71 - 1m78</td><td>64kg - 73kg</td><td>74cm</td><td>118cm</td></tr>
      <tr><td><strong>XL</strong></td><td>1m79 - 1m86</td><td>74kg - 85kg</td><td>77cm</td><td>124cm</td></tr>
      <tr><td><strong>Oversize</strong></td><td>Mọi dáng người</td><td>Free Fit Boxy</td><td>78cm</td><td>130cm</td></tr>
    </tbody>
  </table>

  <h4 style="font-size: 0.95rem; color: var(--accent-cyan); margin: 20px 0 8px;">2. Bảng Size Quần (Parachute, Jean, Cargo):</h4>
  <table class="size-table">
    <thead>
      <tr>
        <th>Size</th>
        <th>Vòng Eo</th>
        <th>Dài Quần</th>
        <th>Vòng Mông</th>
        <th>Chiều Cao Phù Hợp</th>
      </tr>
    </thead>
    <tbody>
      <tr><td><strong>28 / S</strong></td><td>72cm</td><td>98cm</td><td>96cm</td><td>1m55 - 1m65</td></tr>
      <tr><td><strong>30 / M</strong></td><td>76cm</td><td>101cm</td><td>102cm</td><td>1m65 - 1m72</td></tr>
      <tr><td><strong>32 / L</strong></td><td>82cm</td><td>104cm</td><td>108cm</td><td>1m72 - 1m80</td></tr>
      <tr><td><strong>34 / XL</strong></td><td>88cm</td><td>106cm</td><td>114cm</td><td>1m78 - 1m88</td></tr>
    </tbody>
  </table>
</div>

<!-- CHECKOUT MODAL -->
<div class="modal-container checkout-modal" id="checkoutModal">
  <button class="modal-close-btn" onclick="closeCheckoutModal()">✕</button>
  <div class="checkout-grid">
    <!-- Checkout Form -->
    <form class="checkout-form" onsubmit="submitCheckout(event)">
      <h4>THÔNG TIN GIAO HÀNG</h4>
      <div class="form-group">
        <label>Họ và Tên người nhận *</label>
        <input type="text" id="custName" class="form-control" placeholder="Nguyễn Văn A" required>
      </div>
      <div class="form-group">
        <label>Số điện thoại *</label>
        <input type="tel" id="custPhone" class="form-control" placeholder="0988 888 888" required>
      </div>
      <div class="form-group">
        <label>Địa chỉ nhận hàng (Số nhà, Tên đường) *</label>
        <input type="text" id="custAddress" class="form-control" placeholder="Số 123 Đường Nguyễn Trãi, Phường 2" required>
      </div>
      <div class="form-group">
        <label>Tỉnh / Thành Phố</label>
        <select id="custCity" class="form-control" style="background: var(--bg-tertiary);">
          <option value="Hồ Chí Minh">TP. Hồ Chí Minh</option>
          <option value="Hà Nội">Hà Nội</option>
          <option value="Đà Nẵng">Đà Nẵng</option>
          <option value="Hải Phòng">Hải Phòng</option>
          <option value="Cần Thơ">Cần Thơ</option>
          <option value="Bình Dương">Bình Dương</option>
          <option value="Đồng Nai">Đồng Nai</option>
          <option value="Tỉnh thành khác">Tỉnh thành khác</option>
        </select>
      </div>
      <div class="form-group">
        <label>Ghi chú đơn hàng (Tùy chọn)</label>
        <input type="text" id="custNote" class="form-control" placeholder="Giao giờ hành chính, gọi trước khi đến...">
      </div>

      <h4 style="margin-top: 24px;">PHƯƠNG THỨC THANH TOÁN</h4>
      <div class="payment-methods">
        <label class="payment-option active">
          <input type="radio" name="paymentMethod" value="vietqr" checked onchange="updatePaymentMethodUI('vietqr', calculateCartTotals().total)">
          <span>⚡ Chuyển khoản VietQR (Tự động xác nhận qua mã QR)</span>
        </label>
        <label class="payment-option">
          <input type="radio" name="paymentMethod" value="momo" onchange="updatePaymentMethodUI('momo', calculateCartTotals().total)">
          <span>📱 Ví MoMo</span>
        </label>
        <label class="payment-option">
          <input type="radio" name="paymentMethod" value="cod" onchange="updatePaymentMethodUI('cod', calculateCartTotals().total)">
          <span>💵 Thanh toán khi nhận hàng (COD)</span>
        </label>
      </div>

      <!-- VietQR Box -->
      <div class="qr-payment-box active" id="vietqrBox">
        <p style="font-weight: bold; color: #1e293b; margin-bottom: 6px;">QUÉT MÃ VIETQR ĐỂ THANH TOÁN TỰ ĐỘNG</p>
        <img id="vietqrImage" src="" alt="VietQR Code">
        <div class="qr-info-row">
          <span>Ngân hàng:</span>
          <span>MB BANK (Quân Đội)</span>
        </div>
        <div class="qr-info-row">
          <span>Số tài khoản:</span>
          <span>0988888888</span>
        </div>
        <div class="qr-info-row">
          <span>Chủ tài khoản:</span>
          <span>NOCTURNE STUDIO</span>
        </div>
        <div class="qr-info-row">
          <span>Số tiền:</span>
          <span id="vietqrAmount" style="color: #e11d48;"></span>
        </div>
        <div class="qr-info-row">
          <span>Nội dung chuyển khoản:</span>
          <span id="vietqrOrderCode" style="color: #2563eb; font-weight: 800;"></span>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" id="btnSubmitCheckout" style="width: 100%; margin-top: 24px;">Xác Nhận Đặt Hàng Ngay</button>
    </form>

    <!-- Order Summary Column -->
    <div class="checkout-summary-box">
      <h4>ĐƠN HÀNG CỦA BẠN</h4>
      <div id="checkoutSummaryList" style="max-height: 240px; overflow-y: auto; margin-bottom: 16px;"></div>
      <div style="border-top: 1px solid var(--border-subtle); padding-top: 14px;">
        <div style="display: flex; justify-content: space-between; font-size: 1.1rem; font-weight: 800;">
          <span>Tổng cộng:</span>
          <span id="checkoutFinalTotal" style="color: var(--accent-cyan);">0đ</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ORDER SUCCESS MODAL -->
<div class="modal-container" id="orderSuccessModal" style="max-width: 500px;">
  <button class="modal-close-btn" onclick="closeOrderSuccessModal()">✕</button>
  <div class="order-success-card">
    <div class="order-success-icon">✓</div>
    <h3 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">ĐẶT HÀNG THÀNH CÔNG!</h3>
    <p style="color: var(--text-secondary); margin-top: 8px;">Cảm ơn bạn đã tin chọn NOCTURNE STUDIO. Đơn hàng của bạn đã được ghi nhận vào cơ sở dữ liệu MySQL.</p>
    <div class="order-code-badge" id="successOrderCode">NOC-123456</div>
    <p style="font-size: 0.9rem; margin-bottom: 20px;">Tổng thanh toán: <strong id="successOrderTotal" style="color: var(--accent-cyan);"></strong></p>
    <button class="btn btn-primary" onclick="closeOrderSuccessModal()">Tiếp Tục Mua Sắm</button>
  </div>
</div>

<!-- WISHLIST MODAL -->
<div class="modal-container" id="wishlistModal" style="max-width: 600px; padding: 30px;">
  <button class="modal-close-btn" onclick="closeWishlistModal()">✕</button>
  <h3 style="font-family: var(--font-display); font-size: 1.4rem; font-weight: 800; margin-bottom: 20px;">DANH SÁCH SẢN PHẨM YÊU THÍCH</h3>
  <div id="wishlistItemsContainer" style="max-height: 400px; overflow-y: auto;"></div>
</div>

<!-- ORDER LOOKUP MODAL -->
<div class="modal-container" id="orderLookupModal" style="max-width: 600px; padding: 30px;">
  <button class="modal-close-btn" onclick="closeOrderLookupModal()">✕</button>
  <h3 style="font-family: var(--font-display); font-size: 1.4rem; font-weight: 800; margin-bottom: 12px;">LỊCH SỬ & TRA CỨU ĐƠN HÀNG</h3>
  <div style="display: flex; gap: 8px; margin-bottom: 16px;">
    <input type="text" id="orderSearchInput" placeholder="Nhập mã đơn (NOC-...) hoặc SĐT" style="flex: 1; height: 42px; background: var(--bg-tertiary); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); padding: 0 12px; color: var(--text-primary);">
    <button class="btn btn-primary" style="padding: 0 16px;" onclick="searchUserOrders()">Tra Cứu</button>
  </div>
  <div id="orderHistoryList" style="max-height: 400px; overflow-y: auto;"></div>
</div>

<!-- TOAST ALERTS CONTAINER -->
<div class="toast-container" id="toastContainer"></div>
