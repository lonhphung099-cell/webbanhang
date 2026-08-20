/**
 * NOCTURNE STUDIO - MAIN APP ORCHESTRATOR
 * Quản lý Giao diện, Theme Sáng/Tối, Yêu thích, Quick View, Toast & Sự kiện
 */

const THEME_STORAGE_KEY = "NOCTURNE_THEME_V1";
const WISHLIST_STORAGE_KEY = "NOCTURNE_WISHLIST_V1";

// State Quick View
let currentQuickViewProduct = null;
let selectedQuickViewSize = null;
let selectedQuickViewColor = null;

// Khởi chạy khi DOM sẵn sàng
document.addEventListener("DOMContentLoaded", () => {
  initTheme();
  initProductCatalog();
  initMixMatch();
  renderReviewsSection();
  renderCommunityFeed();
  updateCartBadge();
  updateWishlistBadge();
  setupHeaderScroll();
});

// --- 1. THEME MANAGER (DARK / LIGHT MODE) ---
function initTheme() {
  const savedTheme = localStorage.getItem(THEME_STORAGE_KEY) || "dark";
  document.documentElement.setAttribute("data-theme", savedTheme);
  updateThemeIcon(savedTheme);

  const themeBtns = document.querySelectorAll(".theme-toggle-btn");
  themeBtns.forEach(btn => {
    btn.addEventListener("click", toggleTheme);
  });
}

function toggleTheme() {
  const current = document.documentElement.getAttribute("data-theme") || "dark";
  const next = current === "dark" ? "light" : "dark";
  document.documentElement.setAttribute("data-theme", next);
  localStorage.setItem(THEME_STORAGE_KEY, next);
  updateThemeIcon(next);
  showToast("Chế độ giao diện", `Đã chuyển sang chế độ ${next === 'dark' ? 'Tối (Dark)' : 'Sáng (Light)'}`, "info");
}

function updateThemeIcon(theme) {
  const icons = document.querySelectorAll(".theme-icon");
  icons.forEach(icon => {
    if (theme === "light") {
      icon.innerHTML = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>`;
    } else {
      icon.innerHTML = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>`;
    }
  });
}

// --- 2. WISHLIST MANAGER ---
function getWishlist() {
  return JSON.parse(localStorage.getItem(WISHLIST_STORAGE_KEY)) || [];
}

function toggleWishlist(productId) {
  let list = getWishlist();
  const index = list.indexOf(productId);
  const product = PRODUCTS_DATA.find(p => p.id === productId);

  if (index > -1) {
    list.splice(index, 1);
    showToast("Yêu thích", `Đã xóa "${product ? product.name : ''}" khỏi danh sách`, "info");
  } else {
    list.push(productId);
    showToast("Yêu thích", `Đã lưu "${product ? product.name : ''}" vào danh sách`, "success");
  }

  localStorage.setItem(WISHLIST_STORAGE_KEY, JSON.stringify(list));
  updateWishlistBadge();
  renderProducts(); // Update heart icons
}

function updateWishlistBadge() {
  const list = getWishlist();
  const badges = document.querySelectorAll(".wishlist-badge-count");
  badges.forEach(b => {
    b.textContent = list.length;
    b.style.display = list.length > 0 ? "flex" : "none";
  });
}

// Modal danh sách yêu thích
function openWishlistModal() {
  const list = getWishlist();
  const modal = document.getElementById("wishlistModal");
  const backdrop = document.getElementById("modalBackdrop");
  const container = document.getElementById("wishlistItemsContainer");

  if (!container) return;

  if (list.length === 0) {
    container.innerHTML = `
      <div class="cart-empty" style="padding: 40px 0;">
        <div class="cart-empty-icon">🖤</div>
        <h4>Danh sách yêu thích trống</h4>
        <p style="font-size: 0.85rem; margin-top: 6px;">Hãy thả tim các món đồ Streetwear bạn yêu thích để xem lại sau nhé!</p>
      </div>
    `;
  } else {
    const products = PRODUCTS_DATA.filter(p => list.includes(p.id));
    container.innerHTML = products.map(p => `
      <div class="cart-item" style="margin-bottom: 12px;">
        <img src="${p.image}" alt="${p.name}" class="cart-item-img">
        <div class="cart-item-info">
          <h4>${p.name}</h4>
          <div class="cart-item-price">${formatPrice(p.price)}</div>
        </div>
        <div style="display: flex; gap: 8px;">
          <button class="btn btn-primary" style="padding: 8px 14px; font-size: 0.85rem;" onclick="addToCart('${p.id}')">Thêm giỏ</button>
          <button class="cart-item-del" onclick="toggleWishlist('${p.id}'); openWishlistModal();" title="Bỏ thích">✕</button>
        </div>
      </div>
    `).join("");
  }

  modal.classList.add("active");
  backdrop.classList.add("active");
}

function closeWishlistModal() {
  document.getElementById("wishlistModal").classList.remove("active");
  document.getElementById("modalBackdrop").classList.remove("active");
}

// --- 3. QUICK VIEW MODAL MANAGER ---
function openQuickView(productId) {
  // Tìm sản phẩm trong cache MySQL (allProducts) hoặc mock data
  const product = (typeof findProductById === 'function' ? findProductById(productId) : null)
    || (typeof PRODUCTS_DATA !== 'undefined' ? PRODUCTS_DATA.find(p => p.id === productId) : null);
  if (!product) return;

  currentQuickViewProduct = product;
  selectedQuickViewSize = product.sizes ? product.sizes[0] : null;
  selectedQuickViewColor = product.colors ? product.colors[0].name : null;

  const modal = document.getElementById("quickViewModal");
  const backdrop = document.getElementById("modalBackdrop");

  // Điền dữ liệu vào Modal
  document.getElementById("qvCategory").textContent = product.categoryName;
  document.getElementById("qvTitle").textContent = product.name;
  document.getElementById("qvPrice").textContent = formatPrice(product.price);
  
  const origPriceEl = document.getElementById("qvOriginalPrice");
  if (origPriceEl) {
    origPriceEl.textContent = product.originalPrice ? formatPrice(product.originalPrice) : "";
  }

  document.getElementById("qvDescription").textContent = product.description;
  document.getElementById("qvMainImg").src = product.image;

  // Thư viện ảnh Thumbnail
  const thumbsContainer = document.getElementById("qvThumbs");
  if (thumbsContainer) {
    const gallery = product.gallery || [product.image];
    thumbsContainer.innerHTML = gallery.map((img, i) => `
      <div class="qv-thumb ${i === 0 ? 'active' : ''}" onclick="switchQuickViewImg('${img}', this)">
        <img src="${img}" alt="Thumb">
      </div>
    `).join("");
  }

  // Danh sách Size
  const sizesContainer = document.getElementById("qvSizes");
  if (sizesContainer && product.sizes) {
    sizesContainer.innerHTML = product.sizes.map((s, i) => `
      <button class="qv-size-btn ${i === 0 ? 'active' : ''}" onclick="selectQuickViewSize('${s}', this)">${s}</button>
    `).join("");
  }

  // Bảng Màu Sắc
  const colorsContainer = document.getElementById("qvColors");
  if (colorsContainer && product.colors) {
    colorsContainer.innerHTML = product.colors.map((c, i) => `
      <div class="color-swatch ${i === 0 ? 'active' : ''}" 
           style="background-color: ${c.hex};" 
           title="${c.name}" 
           onclick="selectQuickViewColor('${c.name}', this)"></div>
    `).join("");
  }

  // Thông số kỹ thuật
  const specsContainer = document.getElementById("qvSpecs");
  if (specsContainer && product.specs) {
    specsContainer.innerHTML = Object.entries(product.specs).map(([k, v]) => `
      <div style="font-size: 0.85rem; margin-bottom: 4px;">
        <span style="color: var(--text-muted);">${k}:</span> <strong>${v}</strong>
      </div>
    `).join("");
  }

  modal.classList.add("active");
  backdrop.classList.add("active");
}

function switchQuickViewImg(src, thumbEl) {
  document.getElementById("qvMainImg").src = src;
  document.querySelectorAll(".qv-thumb").forEach(t => t.classList.remove("active"));
  thumbEl.classList.add("active");
}

function selectQuickViewSize(size, btnEl) {
  selectedQuickViewSize = size;
  document.querySelectorAll(".qv-size-btn").forEach(b => b.classList.remove("active"));
  btnEl.classList.add("active");
}

function selectQuickViewColor(colorName, swatchEl) {
  selectedQuickViewColor = colorName;
  document.querySelectorAll(".color-swatch").forEach(s => s.classList.remove("active"));
  swatchEl.classList.add("active");
}

function addQuickViewToCart() {
  if (!currentQuickViewProduct) return;
  addToCart(currentQuickViewProduct.id, selectedQuickViewSize, selectedQuickViewColor, 1);
  closeQuickView();
}

function closeQuickView() {
  document.getElementById("quickViewModal").classList.remove("active");
  document.getElementById("modalBackdrop").classList.remove("active");
}

// --- 4. SIZE GUIDE MODAL ---
function openSizeGuide() {
  const modal = document.getElementById("sizeGuideModal");
  const backdrop = document.getElementById("modalBackdrop");
  modal.classList.add("active");
  backdrop.classList.add("active");
}

function closeSizeGuide() {
  document.getElementById("sizeGuideModal").classList.remove("active");
  if (!document.getElementById("quickViewModal").classList.contains("active")) {
    document.getElementById("modalBackdrop").classList.remove("active");
  }
}

// --- 5. TOAST NOTIFICATION ENGINE ---
function showToast(title, message, type = "info") {
  const container = document.getElementById("toastContainer");
  if (!container) return;

  const toast = document.createElement("div");
  toast.className = `toast ${type}`;
  
  let iconSvg = "ℹ️";
  if (type === "success") iconSvg = "✓";
  if (type === "error") iconSvg = "✕";

  toast.innerHTML = `
    <div class="toast-icon">${iconSvg}</div>
    <div class="toast-msg">
      <h5>${title}</h5>
      <p>${message}</p>
    </div>
  `;

  container.appendChild(toast);

  // Animation vào
  requestAnimationFrame(() => {
    toast.classList.add("show");
  });

  // Tự động biến mất sau 3.5 giây
  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 400);
  }, 3500);
}

// --- 6. REVIEWS & COMMUNITY FEED RENDER ---
function renderReviewsSection() {
  const container = document.getElementById("reviewsContainer");
  if (!container) return;

  container.innerHTML = REVIEWS_DATA.map(r => `
    <div class="review-card">
      <div>
        <div class="review-header">
          <img src="${r.avatar}" alt="${r.name}" class="reviewer-avatar">
          <div class="reviewer-info">
            <h4>${r.name}</h4>
            <p>${r.date}</p>
          </div>
        </div>
        <div class="review-stars">${"★".repeat(r.rating)}</div>
        <p class="review-comment">"${r.comment}"</p>
      </div>
      <div class="review-product-tag">Đã mua: ${r.productName}</div>
    </div>
  `).join("");
}

function renderCommunityFeed() {
  const container = document.getElementById("communityFeed");
  if (!container) return;

  container.innerHTML = COMMUNITY_POSTS.map(p => `
    <div class="community-card">
      <img src="${p.image}" alt="${p.user}">
      <div class="community-card-overlay">
        <strong>${p.user}</strong>
        <span>❤️ ${p.likes}</span>
        <small>${p.tag}</small>
      </div>
    </div>
  `).join("");
}

// --- 7. NEWSLETTER SUBSCRIPTION ---
function submitNewsletter(e) {
  e.preventDefault();
  const input = document.getElementById("newsletterEmail");
  if (!input || !input.value.trim()) return;

  showToast("Chào mừng bạn!", "Đã đăng ký nhận tin! Mã giảm giá 50k của bạn: NOCVIP50", "success");
  input.value = "";
}

// --- 8. TRA CỨU ĐƠN HÀNG (ORDER LOOKUP) ---
function openOrderLookupModal() {
  const orders = JSON.parse(localStorage.getItem(ORDERS_STORAGE_KEY)) || [];
  const modal = document.getElementById("orderLookupModal");
  const backdrop = document.getElementById("modalBackdrop");
  const list = document.getElementById("orderHistoryList");

  if (list) {
    if (orders.length === 0) {
      list.innerHTML = `
        <div style="text-align: center; padding: 30px; color: var(--text-muted);">
          <p>Bạn chưa có đơn hàng nào được lưu.</p>
        </div>
      `;
    } else {
      list.innerHTML = orders.map(o => `
        <div style="background: var(--bg-tertiary); padding: 16px; border-radius: var(--radius-sm); margin-bottom: 12px; border: 1px solid var(--border-subtle);">
          <div style="display: flex; justify-content: space-between; font-weight: bold; margin-bottom: 6px;">
            <span style="color: var(--accent-cyan);">${o.id}</span>
            <span>${formatPrice(o.financials.total)}</span>
          </div>
          <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 6px;">Ngày đặt: ${o.date} | ${o.paymentMethod}</div>
          <div style="font-size: 0.85rem; color: var(--accent-green); font-weight: 600;">Trạng thái: ${o.status}</div>
        </div>
      `).join("");
    }
  }

  modal.classList.add("active");
  backdrop.classList.add("active");
}

function closeOrderLookupModal() {
  document.getElementById("orderLookupModal").classList.remove("active");
  document.getElementById("modalBackdrop").classList.remove("active");
}

// Header Sticky Effect
function setupHeaderScroll() {
  const header = document.querySelector(".header");
  window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  });
}
