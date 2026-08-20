/**
 * NOCTURNE STUDIO - CART & CHECKOUT MODULE
 * Xử lý Giỏ hàng, Mã giảm giá, Tính phí Ship, Thanh toán VietQR & LocalStorage
 */

const CART_STORAGE_KEY = "NOCTURNE_CART_V1";
const ORDERS_STORAGE_KEY = "NOCTURNE_ORDERS_V1";
const FREESHIP_THRESHOLD = 500000; // Miễn phí ship từ 500.000đ
const DEFAULT_SHIPPING_FEE = 30000;

// State giỏ hàng
let cart = JSON.parse(localStorage.getItem(CART_STORAGE_KEY)) || [];
let appliedVoucher = null;

// Lưu giỏ hàng vào LocalStorage
function saveCart() {
  localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
  updateCartBadge();
  renderCartDrawer();
}

// Cập nhật số lượng trên icon giỏ hàng
function updateCartBadge() {
  const count = cart.reduce((sum, item) => sum + item.quantity, 0);
  const badges = document.querySelectorAll(".cart-badge-count");
  badges.forEach(b => {
    b.textContent = count;
    b.style.display = count > 0 ? "flex" : "none";
  });
}

// Thêm sản phẩm vào giỏ hàng
function addToCart(productId, size = null, color = null, quantity = 1, customPrice = null) {
  const product = PRODUCTS_DATA.find(p => p.id === productId);
  if (!product) return;

  const chosenSize = size || (product.sizes ? product.sizes[0] : "Free Size");
  const chosenColor = color || (product.colors ? product.colors[0].name : "Tiêu chuẩn");
  const chosenPrice = customPrice !== null ? customPrice : product.price;

  const itemIndex = cart.findIndex(
    item => item.id === productId && item.size === chosenSize && item.color === chosenColor
  );

  if (itemIndex > -1) {
    cart[itemIndex].quantity += quantity;
  } else {
    cart.push({
      id: product.id,
      name: product.name,
      price: chosenPrice,
      originalPrice: product.originalPrice,
      image: product.image,
      size: chosenSize,
      color: chosenColor,
      quantity: quantity
    });
  }

  saveCart();
  showToast("Đã thêm vào giỏ!", `${product.name} (${chosenSize} - ${chosenColor})`, "success");
  openCartDrawer();
}

// Cập nhật số lượng món hàng
function updateItemQuantity(index, delta) {
  if (!cart[index]) return;
  cart[index].quantity += delta;
  if (cart[index].quantity <= 0) {
    cart.splice(index, 1);
  }
  saveCart();
}

// Xóa sản phẩm khỏi giỏ
function removeFromCart(index) {
  if (!cart[index]) return;
  const removedName = cart[index].name;
  cart.splice(index, 1);
  saveCart();
  showToast("Đã xóa sản phẩm", removedName, "info");
}

// Tính toán chi phí
function calculateCartTotals() {
  const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
  let discount = 0;
  let shipping = subtotal >= FREESHIP_THRESHOLD || subtotal === 0 ? 0 : DEFAULT_SHIPPING_FEE;

  if (appliedVoucher && subtotal >= appliedVoucher.minOrder) {
    if (appliedVoucher.discountPercent) {
      discount = (subtotal * appliedVoucher.discountPercent) / 100;
    } else if (appliedVoucher.discountAmount) {
      discount = appliedVoucher.discountAmount;
    }
  }

  const total = Math.max(0, subtotal - discount + (subtotal > 0 ? shipping : 0));

  return { subtotal, discount, shipping, total };
}

// Render Cart Drawer
function renderCartDrawer() {
  const itemsContainer = document.getElementById("cartItemsContainer");
  const subtotalEl = document.getElementById("cartSubtotal");
  const discountEl = document.getElementById("cartDiscount");
  const shippingEl = document.getElementById("cartShipping");
  const totalEl = document.getElementById("cartTotal");
  const freeshipText = document.getElementById("freeshipText");
  const freeshipFill = document.getElementById("freeshipFill");
  const voucherActiveTag = document.getElementById("voucherActiveTag");

  if (!itemsContainer) return;

  const { subtotal, discount, shipping, total } = calculateCartTotals();

  // Cập nhật thanh tiến trình Freeship
  if (subtotal >= FREESHIP_THRESHOLD) {
    freeshipText.innerHTML = `🎉 <strong>Chúc mừng!</strong> Bạn đã được MIỄN PHÍ VẬN CHUYỂN`;
    freeshipFill.style.width = "100%";
  } else {
    const remaining = FREESHIP_THRESHOLD - subtotal;
    const pct = (subtotal / FREESHIP_THRESHOLD) * 100;
    freeshipText.innerHTML = `Mua thêm <strong>${formatPrice(remaining)}</strong> để được FREESHIP`;
    freeshipFill.style.width = `${pct}%`;
  }

  // Render danh sách sản phẩm
  if (cart.length === 0) {
    itemsContainer.innerHTML = `
      <div class="cart-empty">
        <div class="cart-empty-icon">🛍️</div>
        <h4>Giỏ hàng của bạn đang trống!</h4>
        <p style="margin-top: 6px; font-size: 0.85rem;">Hãy khám phá các mẫu Streetwear hot nhất hôm nay nhé.</p>
      </div>
    `;
  } else {
    itemsContainer.innerHTML = cart.map((item, index) => `
      <div class="cart-item">
        <img src="${item.image}" alt="${item.name}" class="cart-item-img">
        <div class="cart-item-info">
          <h4>${item.name}</h4>
          <div class="cart-item-variant">Size: <strong>${item.size}</strong> | Màu: <strong>${item.color}</strong></div>
          <div class="cart-item-price">${formatPrice(item.price)}</div>
        </div>
        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
          <button class="cart-item-del" onclick="removeFromCart(${index})" title="Xóa món này">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
          </button>
          <div class="cart-qty-ctrl">
            <button class="qty-btn" onclick="updateItemQuantity(${index}, -1)">-</button>
            <span class="qty-val">${item.quantity}</span>
            <button class="qty-btn" onclick="updateItemQuantity(${index}, 1)">+</button>
          </div>
        </div>
      </div>
    `).join("");
  }

  // Cập nhật tóm tắt tiền
  if (subtotalEl) subtotalEl.textContent = formatPrice(subtotal);
  if (discountEl) discountEl.textContent = `-${formatPrice(discount)}`;
  if (shippingEl) shippingEl.textContent = shipping === 0 ? "Miễn phí" : formatPrice(shipping);
  if (totalEl) totalEl.textContent = formatPrice(total);

  // Hiển thị tag voucher nếu có
  if (voucherActiveTag) {
    if (appliedVoucher) {
      voucherActiveTag.style.display = "flex";
      voucherActiveTag.innerHTML = `
        <span>Mã <strong>${appliedVoucher.code}</strong>: ${appliedVoucher.desc}</span>
        <button onclick="removeVoucher()" style="color: var(--accent-pink); font-weight: bold; cursor: pointer;">✕</button>
      `;
    } else {
      voucherActiveTag.style.display = "none";
    }
  }
}

// Áp dụng mã Voucher
function applyVoucher() {
  const input = document.getElementById("voucherInput");
  if (!input) return;
  const code = input.value.trim().toUpperCase();

  if (!code) {
    showToast("Thông báo", "Vui lòng nhập mã giảm giá", "info");
    return;
  }

  if (VOUCHERS[code]) {
    const { subtotal } = calculateCartTotals();
    const v = VOUCHERS[code];
    if (subtotal < v.minOrder) {
      showToast("Chưa đủ điều kiện", `Mã này áp dụng cho đơn từ ${formatPrice(v.minOrder)}`, "error");
      return;
    }
    appliedVoucher = { ...v, code };
    input.value = "";
    saveCart();
    showToast("Thành công!", `Đã áp dụng mã ${code}: ${v.desc}`, "success");
  } else {
    showToast("Mã không hợp lệ", "Hãy thử các mã: GENZ10, FREESHIP, VIP20", "error");
  }
}

// Xóa mã Voucher
function removeVoucher() {
  appliedVoucher = null;
  saveCart();
  showToast("Thông báo", "Đã gỡ mã giảm giá", "info");
}

// Đóng / Mở Giỏ Hàng
function openCartDrawer() {
  document.getElementById("cartDrawer").classList.add("active");
  document.getElementById("drawerBackdrop").classList.add("active");
  renderCartDrawer();
}

function closeCartDrawer() {
  document.getElementById("cartDrawer").classList.remove("active");
  document.getElementById("drawerBackdrop").classList.remove("active");
}

// Checkout Modal
function openCheckoutModal() {
  if (cart.length === 0) {
    showToast("Giỏ hàng trống", "Vui lòng chọn sản phẩm trước khi thanh toán", "error");
    return;
  }
  closeCartDrawer();

  const modal = document.getElementById("checkoutModal");
  const backdrop = document.getElementById("modalBackdrop");
  const summaryList = document.getElementById("checkoutSummaryList");
  const checkoutTotal = document.getElementById("checkoutFinalTotal");

  const { subtotal, discount, shipping, total } = calculateCartTotals();

  if (summaryList) {
    summaryList.innerHTML = cart.map(i => `
      <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 8px;">
        <span>${i.name} (x${i.quantity})</span>
        <strong>${formatPrice(i.price * i.quantity)}</strong>
      </div>
    `).join("");
  }

  if (checkoutTotal) checkoutTotal.textContent = formatPrice(total);

  // Reset QR View
  updatePaymentMethodUI("vietqr", total);

  modal.classList.add("active");
  backdrop.classList.add("active");
}

function closeCheckoutModal() {
  document.getElementById("checkoutModal").classList.remove("active");
  document.getElementById("modalBackdrop").classList.remove("active");
}

// Cập nhật phương thức thanh toán trong Checkout Form
function updatePaymentMethodUI(method, totalAmount) {
  const qrBox = document.getElementById("vietqrBox");
  const qrImg = document.getElementById("vietqrImage");
  const qrAmount = document.getElementById("vietqrAmount");
  const qrOrderCode = document.getElementById("vietqrOrderCode");

  if (!qrBox) return;

  if (method === "vietqr") {
    qrBox.classList.add("active");
    const fakeCode = "NOC" + Math.floor(100000 + Math.random() * 900000);
    if (qrAmount) qrAmount.textContent = formatPrice(totalAmount);
    if (qrOrderCode) qrOrderCode.textContent = fakeCode;
    if (qrImg) {
      // Dynamic VietQR generator URL
      qrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=2|99|0988888888|NOCTURNE+STUDIO|info@nocturne.vn|0|0|${totalAmount}|${fakeCode}|transfer_myqr`;
    }
  } else {
    qrBox.classList.remove("active");
  }
}

// Xử lý Hoàn tất Đặt hàng
function submitCheckout(event) {
  event.preventDefault();

  const name = document.getElementById("custName").value.trim();
  const phone = document.getElementById("custPhone").value.trim();
  const address = document.getElementById("custAddress").value.trim();
  const city = document.getElementById("custCity").value;
  const note = document.getElementById("custNote").value.trim();
  const paymentMethod = document.querySelector("input[name='paymentMethod']:checked").value;

  if (!name || !phone || !address) {
    showToast("Thiếu thông tin", "Vui lòng nhập đầy đủ họ tên, SĐT và địa chỉ", "error");
    return;
  }

  const { subtotal, discount, shipping, total } = calculateCartTotals();
  const orderId = "NOC-" + Math.floor(100000 + Math.random() * 900000);

  const orderData = {
    id: orderId,
    date: new Date().toLocaleString("vi-VN"),
    customer: { name, phone, address: `${address}, ${city}`, note },
    items: [...cart],
    financials: { subtotal, discount, shipping, total },
    paymentMethod: paymentMethod === "vietqr" ? "Chuyển khoản VietQR" : (paymentMethod === "momo" ? "Ví MoMo" : "Thanh toán khi nhận hàng (COD)"),
    status: "Đang xử lý / Chờ giao hàng"
  };

  // Lưu lịch sử đơn hàng
  const orders = JSON.parse(localStorage.getItem(ORDERS_STORAGE_KEY)) || [];
  orders.unshift(orderData);
  localStorage.setItem(ORDERS_STORAGE_KEY, JSON.stringify(orders));

  // Reset giỏ hàng
  cart = [];
  appliedVoucher = null;
  saveCart();

  // Đóng checkout & mở thông báo thành công
  closeCheckoutModal();
  showOrderSuccessModal(orderData);
}

// Modal đặt hàng thành công
function showOrderSuccessModal(order) {
  const modal = document.getElementById("orderSuccessModal");
  const backdrop = document.getElementById("modalBackdrop");
  const codeEl = document.getElementById("successOrderCode");
  const totalEl = document.getElementById("successOrderTotal");

  if (codeEl) codeEl.textContent = order.id;
  if (totalEl) totalEl.textContent = formatPrice(order.financials.total);

  modal.classList.add("active");
  backdrop.classList.add("active");
  showToast("Đặt hàng thành công!", `Mã đơn hàng: ${order.id}`, "success");
}

function closeOrderSuccessModal() {
  document.getElementById("orderSuccessModal").classList.remove("active");
  document.getElementById("modalBackdrop").classList.remove("active");
}

// Utility: Format tiền VNĐ
function formatPrice(number) {
  return new Intl.NumberFormat("vi-VN", { style: "currency", currency: "VND" }).format(number);
}
