/**
 * NOCTURNE STUDIO - MIX & MATCH (OUTFIT BUILDER) MODULE
 * Trình phối đồ tương tác Gen Z & mua trọn set với ưu đãi 15%
 */

let mixMatchState = {
  topIndex: 0,
  bottomIndex: 0,
  accessoryIndex: 0
};

// Khởi tạo giao diện Mix & Match
function initMixMatch() {
  renderMixMatchOptions();
  updateMixMatchPreview();
}

// Render danh sách các món đồ để chọn
function renderMixMatchOptions() {
  const topList = document.getElementById("mixTopsList");
  const bottomList = document.getElementById("mixBottomsList");
  const accList = document.getElementById("mixAccessoriesList");

  if (topList) {
    topList.innerHTML = MIX_MATCH_DATA.tops.map((item, idx) => `
      <div class="mix-option-card ${idx === mixMatchState.topIndex ? 'selected' : ''}" onclick="selectMixItem('top', ${idx})" title="${item.name}">
        <img src="${item.image}" alt="${item.name}">
      </div>
    `).join("");
  }

  if (bottomList) {
    bottomList.innerHTML = MIX_MATCH_DATA.bottoms.map((item, idx) => `
      <div class="mix-option-card ${idx === mixMatchState.bottomIndex ? 'selected' : ''}" onclick="selectMixItem('bottom', ${idx})" title="${item.name}">
        <img src="${item.image}" alt="${item.name}">
      </div>
    `).join("");
  }

  if (accList) {
    accList.innerHTML = MIX_MATCH_DATA.accessories.map((item, idx) => `
      <div class="mix-option-card ${idx === mixMatchState.accessoryIndex ? 'selected' : ''}" onclick="selectMixItem('acc', ${idx})" title="${item.name}">
        <img src="${item.image}" alt="${item.name}">
      </div>
    `).join("");
  }
}

// Chọn item trong Mix & Match
function selectMixItem(type, index) {
  if (type === "top") mixMatchState.topIndex = index;
  if (type === "bottom") mixMatchState.bottomIndex = index;
  if (type === "acc") mixMatchState.accessoryIndex = index;

  renderMixMatchOptions();
  updateMixMatchPreview();
}

// Cập nhật hình ảnh preview của cả Outfit & Tính tiền combo
function updateMixMatchPreview() {
  const top = MIX_MATCH_DATA.tops[mixMatchState.topIndex];
  const bottom = MIX_MATCH_DATA.bottoms[mixMatchState.bottomIndex];
  const acc = MIX_MATCH_DATA.accessories[mixMatchState.accessoryIndex];

  const topImg = document.getElementById("previewTopImg");
  const bottomImg = document.getElementById("previewBottomImg");
  const accImg = document.getElementById("previewAccImg");

  if (topImg && top) topImg.src = top.image;
  if (bottomImg && bottom) bottomImg.src = bottom.image;
  if (accImg && acc) accImg.src = acc.image;

  // Tính tổng tiền & giảm 15% cho combo
  const originalTotal = (top ? top.price : 0) + (bottom ? bottom.price : 0) + (acc ? acc.price : 0);
  const comboDiscount = 0.15; // Giảm 15%
  const discountedTotal = Math.round(originalTotal * (1 - comboDiscount));

  const priceEl = document.getElementById("mixMatchTotalPrice");
  const origPriceEl = document.getElementById("mixMatchOrigPrice");

  if (priceEl) priceEl.textContent = formatPrice(discountedTotal);
  if (origPriceEl) origPriceEl.textContent = formatPrice(originalTotal);
}

// Thêm toàn bộ Outfit vào Giỏ hàng
function addOutfitToCart() {
  const top = MIX_MATCH_DATA.tops[mixMatchState.topIndex];
  const bottom = MIX_MATCH_DATA.bottoms[mixMatchState.bottomIndex];
  const acc = MIX_MATCH_DATA.accessories[mixMatchState.accessoryIndex];

  // Giảm 15% trực tiếp cho từng món khi mua combo
  if (top) addToCart(top.id, "M", null, 1, Math.round(top.price * 0.85));
  if (bottom) addToCart(bottom.id, "L", null, 1, Math.round(bottom.price * 0.85));
  if (acc) addToCart(acc.id, "One Size", null, 1, Math.round(acc.price * 0.85));

  showToast("Combo Set Đã Thêm!", "Đã áp dụng ưu đãi giảm 15% cho trọn bộ outfit", "success");
}
