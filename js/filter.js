/**
 * NOCTURNE STUDIO - FILTER & CATALOG MODULE
 * Tìm kiếm thời gian thực, Lọc danh mục, Tầm giá, Size, Sắp xếp
 */

let currentFilter = {
  category: "all",
  search: "",
  size: "all",
  sort: "featured"
};

// Khởi tạo bộ lọc & Render sản phẩm
function initProductCatalog() {
  renderProducts();
  setupFilterEventListeners();
}

// Render danh sách sản phẩm theo bộ lọc
function renderProducts() {
  const container = document.getElementById("productsGrid");
  const countEl = document.getElementById("productsFoundCount");
  if (!container) return;

  let filtered = PRODUCTS_DATA.filter(product => {
    // Lọc theo Danh mục
    if (currentFilter.category !== "all" && product.category !== currentFilter.category) {
      return false;
    }

    // Lọc theo Từ khóa tìm kiếm
    if (currentFilter.search) {
      const q = currentFilter.search.toLowerCase();
      const matchName = product.name.toLowerCase().includes(q);
      const matchCategory = product.categoryName.toLowerCase().includes(q);
      const matchDesc = product.description.toLowerCase().includes(q);
      if (!matchName && !matchCategory && !matchDesc) return false;
    }

    // Lọc theo Size
    if (currentFilter.size !== "all") {
      if (!product.sizes.includes(currentFilter.size)) return false;
    }

    return true;
  });

  // Sắp xếp
  if (currentFilter.sort === "price-asc") {
    filtered.sort((a, b) => a.price - b.price);
  } else if (currentFilter.sort === "price-desc") {
    filtered.sort((a, b) => b.price - a.price);
  } else if (currentFilter.sort === "rating") {
    filtered.sort((a, b) => b.rating - a.rating);
  } else if (currentFilter.sort === "newest") {
    filtered.sort((a, b) => (b.isNew === a.isNew ? 0 : b.isNew ? 1 : -1));
  }

  // Cập nhật số lượng tìm thấy
  if (countEl) {
    countEl.textContent = `Hiển thị ${filtered.length} sản phẩm`;
  }

  // Render HTML
  if (filtered.length === 0) {
    container.innerHTML = `
      <div class="no-results">
        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="1.5" style="margin-bottom: 16px;">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <h3>Không tìm thấy sản phẩm phù hợp</h3>
        <p>Thử tìm kiếm với từ khóa khác hoặc xóa bộ lọc để xem toàn bộ bộ sưu tập.</p>
        <button class="btn btn-primary" onclick="resetFilters()">Xem tất cả sản phẩm</button>
      </div>
    `;
    return;
  }

  const wishlist = getWishlist();

  container.innerHTML = filtered.map(product => {
    const isWishlisted = wishlist.includes(product.id);
    return `
      <div class="product-card" data-id="${product.id}">
        <div class="product-thumb">
          ${product.badge ? `<span class="product-badge">${product.badge}</span>` : ''}
          <img src="${product.image}" alt="${product.name}" class="img-main" loading="lazy">
          ${product.hoverImage ? `<img src="${product.hoverImage}" alt="${product.name}" class="img-hover" loading="lazy">` : ''}
          
          <!-- Floating Action Buttons -->
          <div class="product-actions-floating">
            <button class="action-btn-float ${isWishlisted ? 'wishlisted' : ''}" onclick="toggleWishlist('${product.id}')" title="Yêu thích">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="${isWishlisted ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="2">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
              </svg>
            </button>
            <button class="action-btn-float" onclick="openQuickView('${product.id}')" title="Xem nhanh">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
              </svg>
            </button>
          </div>
        </div>

        <div class="product-content">
          <div class="product-category-name">${product.categoryName}</div>
          <h3 class="product-title" onclick="openQuickView('${product.id}')" style="cursor: pointer;">${product.name}</h3>
          
          <div class="product-rating">
            <span>★ ${product.rating.toFixed(1)}</span>
            <span class="count">(${product.reviewCount} đánh giá)</span>
          </div>

          <div class="product-footer">
            <div class="price-wrap">
              <span class="price-current">${formatPrice(product.price)}</span>
              ${product.originalPrice ? `<span class="price-original">${formatPrice(product.originalPrice)}</span>` : ''}
            </div>

            <button class="btn-add-cart" onclick="addToCart('${product.id}')" title="Thêm nhanh vào giỏ">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
              </svg>
            </button>
          </div>
        </div>
      </div>
    `;
  }).join("");
}

// Cài đặt sự kiện tương tác bộ lọc
function setupFilterEventListeners() {
  // Lọc theo Tab Danh mục
  const tabs = document.querySelectorAll(".category-tabs .tab-btn");
  tabs.forEach(tab => {
    tab.addEventListener("click", () => {
      tabs.forEach(t => t.classList.remove("active"));
      tab.classList.add("active");
      currentFilter.category = tab.dataset.category || "all";
      renderProducts();
    });
  });

  // Tìm kiếm Live Search
  const searchInput = document.getElementById("searchInput");
  if (searchInput) {
    searchInput.addEventListener("input", (e) => {
      currentFilter.search = e.target.value.trim();
      renderProducts();
    });
  }

  // Lọc theo Size
  const sizePills = document.querySelectorAll(".size-pills .size-pill");
  sizePills.forEach(pill => {
    pill.addEventListener("click", () => {
      if (pill.classList.contains("active")) {
        pill.classList.remove("active");
        currentFilter.size = "all";
      } else {
        sizePills.forEach(p => p.classList.remove("active"));
        pill.classList.add("active");
        currentFilter.size = pill.dataset.size;
      }
      renderProducts();
    });
  });

  // Sắp xếp
  const sortSelect = document.getElementById("sortSelect");
  if (sortSelect) {
    sortSelect.addEventListener("change", (e) => {
      currentFilter.sort = e.target.value;
      renderProducts();
    });
  }
}

// Reset bộ lọc
function resetFilters() {
  currentFilter = { category: "all", search: "", size: "all", sort: "featured" };

  const searchInput = document.getElementById("searchInput");
  if (searchInput) searchInput.value = "";

  const tabs = document.querySelectorAll(".category-tabs .tab-btn");
  tabs.forEach(t => t.classList.toggle("active", t.dataset.category === "all"));

  const sizePills = document.querySelectorAll(".size-pills .size-pill");
  sizePills.forEach(p => p.classList.remove("active"));

  const sortSelect = document.getElementById("sortSelect");
  if (sortSelect) sortSelect.value = "featured";

  renderProducts();
}
