# 🌟 NOCTURNE STUDIO - ĐỒ ÁN WEBSITE BÁN QUẦN ÁO THỜI TRANG GEN Z (PHP + MySQL)

> **Đồ án môn học / Niên luận / Khóa luận:**  Xây dựng Website Thương Mại Điện Tử Thời Trang Giới Trẻ  
> **Tên thương hiệu:** NOCTURNE STUDIO (Streetwear, Y2K & Cyber Aesthetic)  
> **Ngôn ngữ & Công nghệ:** PHP (PDO), MySQL, HTML5 Semantic, CSS3 (Glassmorphism, Animation), Vanilla JS (ES6+), Fetch API

---

## 🚀 1. HƯỚNG DẪN CÀI ĐẶT VÀ CHẠY DỰ ÁN

### Cách 1: Chạy bằng XAMPP (Khuyến nghị cho sinh viên)
1. **Tải & Cài XAMPP**: [https://www.apachefriends.org](https://www.apachefriends.org)
2. **Sao chép thư mục `aoquan`** vào `C:\xampp\htdocs\`
3. **Bật Apache & MySQL** trong XAMPP Control Panel
4. **Import Database**:
   - Mở trình duyệt → `http://localhost/phpmyadmin`
   - Nhấn **New** → Tạo database tên: `nocturne_db`
   - Chọn database `nocturne_db` → Tab **Import** → Chọn file `database/nocturne_db.sql` → Nhấn **Go**
5. **Truy cập website**: `http://localhost/aoquan/index.php`
6. **Truy cập trang Admin**: `http://localhost/aoquan/admin/login.php`

### Cách 2: Chạy bằng Laragon (Nhanh hơn XAMPP)
1. Tải Laragon tại: [https://laragon.org](https://laragon.org)
2. Copy thư mục `aoquan` vào `C:\laragon\www\`
3. Import file SQL tại `http://localhost/phpmyadmin`
4. Truy cập: `http://localhost/aoquan/`

### Cách 3: Mở trực tiếp (Không cần PHP, chế độ Mock)
- Nhấp đúp vào `index.html` → Website chạy với dữ liệu mock (không kết nối MySQL)
- Mọi tính năng vẫn hoạt động đầy đủ nhờ **fallback system**

---

## 📁 2. CẤU TRÚC THƯ MỤC DỰ ÁN

```
aoquan/
├── index.php                   # Trang chủ PHP - render dữ liệu từ MySQL
├── index.html                  # Trang chủ HTML - chế độ chạy không cần PHP
├── README.md                   # Tài liệu này
├── config/
│   └── db.php                  # Kết nối MySQL qua PDO (utf8mb4)
├── database/
│   └── nocturne_db.sql         # Cấu trúc DB đầy đủ + 12 sản phẩm mẫu + dữ liệu test
├── api/
│   ├── products.php            # API lấy & lọc sản phẩm từ MySQL → JSON
│   ├── checkout.php            # API lưu đơn hàng vào MySQL (Transaction)
│   ├── voucher.php             # API kiểm tra mã giảm giá từ MySQL
│   └── orders.php              # API tra cứu đơn hàng theo mã / SĐT
├── includes/
│   ├── header.php              # Thanh điều hướng Glassmorphism + nút admin
│   ├── footer.php              # Footer + Mobile Bottom Nav App Bar
│   └── modals.php              # Giỏ hàng, Quick View, VietQR, Size Guide, Checkout
├── admin/
│   ├── auth.php                # Kiểm tra session đăng nhập Admin
│   ├── login.php               # Trang đăng nhập Admin (mặc định: admin / 123456)
│   ├── logout.php              # Đăng xuất Admin
│   ├── header.php              # Layout sidebar + navigation Admin Panel
│   ├── footer.php              # Đóng layout Admin
│   ├── index.php               # Dashboard: Thống kê doanh thu, đơn hàng, sản phẩm
│   ├── orders.php              # Quản lý đơn hàng: Xem chi tiết, đổi trạng thái, xóa
│   └── products.php            # Quản lý sản phẩm: Thêm, xem danh sách, xóa
├── css/
│   ├── style.css               # Hệ thống thiết kế Cyber Streetwear, Dark/Light Mode, Responsive
│   └── components.css          # Modals, Cart Drawer, VietQR Box, Toast Alert, Size Table
└── js/
    ├── data.js                 # Dữ liệu mock sản phẩm (fallback khi không có PHP)
    ├── cart.js                 # Giỏ hàng + Gọi API PHP (checkout/voucher/orders) có fallback localStorage
    ├── filter.js               # Gọi api/products.php, tìm kiếm & lọc, có fallback mock data
    ├── mixmatch.js             # Module phối đồ tương tác Gen Z (-15% combo)
    └── main.js                 # Theme, Wishlist, Quick View, Toast, Reviews, Community Feed
```

---

## ✨ 3. CÁC TÍNH NĂNG ĐÃ HOÀN THIỆN

### 🎨 Giao Diện
- **Dark / Light Mode** chuyển đổi 1 click, lưu tự động
- **Glassmorphism Navbar** sticky, thay đổi khi cuộn trang
- **Mobile Bottom App Bar** tối ưu cho Smartphone
- **Responsive 100%** PC 4K → iPad → Mobile 375px
- **Micro-animations** mượt mà 60fps trên mọi phần tử tương tác

### 🛍️ Tính Năng Mua Sắm
| Tính năng | Mô tả |
|---|---|
| Tìm kiếm thời gian thực | Gõ từ khóa, sản phẩm lọc ngay lập tức |
| Bộ lọc đa chiều | Theo danh mục, size, sắp xếp giá/đánh giá |
| Modal Xem Nhanh | Gallery ảnh, chọn size/màu, bảng thông số |
| Bảng Hướng Dẫn Size | Số đo chiều cao/cân nặng chuẩn người Việt |
| Giỏ Hàng Trượt | Freeship progress bar, tăng/giảm số lượng |
| Mã Giảm Giá | Xác thực qua PHP API từ bảng `vouchers` MySQL |
| Thanh Toán VietQR | Sinh mã QR động với số tiền và mã đơn thật |
| Lưu đơn vào MySQL | Transaction PDO lưu `orders` + `order_items` |
| Tra Cứu Đơn | Tìm theo mã đơn hàng hoặc SĐT qua PHP API |
| Danh sách Yêu Thích | Lưu vào localStorage, đồng bộ badge đếm |

### ⚡ Tính Năng Độc Quyền
- **Mix & Match (Phối Đồ Ảo)**: Chọn Áo + Quần + Phụ kiện, tính combo -15%
- **Admin Panel đầy đủ**: Thống kê doanh thu thật từ MySQL, quản lý đơn hàng & sản phẩm

---

## 🗄️ 4. CƠ SỞ DỮ LIỆU MYSQL - THIẾT KẾ BẢNG

| Bảng | Mô tả |
|---|---|
| `categories` | 5 danh mục thời trang (Áo thun, Hoodie, Quần, Khoác, Phụ kiện) |
| `products` | 12+ sản phẩm streetwear với ảnh HD, sizes, màu sắc, thông số |
| `orders` | Đơn hàng khách: họ tên, SĐT, địa chỉ, tổng tiền, phương thức thanh toán |
| `order_items` | Chi tiết từng mặt hàng trong đơn (sản phẩm, size, màu, số lượng, giá) |
| `vouchers` | Mã giảm giá có điều kiện đơn tối thiểu (`GENZ10`, `FREESHIP`, `VIP20`, `COMBO15`) |
| `reviews` | Đánh giá khách hàng kèm số sao và bình luận |
| `admins` | Tài khoản quản trị viên (mặc định: `admin` / `123456`) |

---

## 🎓 5. GỢI Ý BÁO CÁO VÀ THUYẾT TRÌNH

### Kịch bản Demo (10 phút)
1. **Mở trang chủ** → Chỉ Dark Mode và chuyển sang Light Mode
2. **Tìm kiếm** "hoodie" → Demo Live Search lọc ngay lập tức
3. **Quick View** sản phẩm → Chọn size M, màu Đen Onyx → Thêm vào giỏ
4. **Mở giỏ hàng** → Nhập mã `GENZ10` → Xem freeship progress bar
5. **Đặt hàng** → Điền thông tin → Chọn VietQR → Mã QR xuất hiện → Xác nhận
6. **Truy cập Admin** (`/admin/`) → Đăng nhập → Thấy doanh thu + đơn mới trong MySQL
7. **Demo Mix & Match** → Phối Hoodie + Parachute + Túi Crossbody → Thêm combo

### Điểm đặc sắc để nhấn mạnh
- ✅ Dữ liệu đơn hàng được lưu **thật vào MySQL** bằng **PDO Transaction**
- ✅ Hệ thống **Fallback thông minh**: Nếu PHP chưa bật → tự dùng localStorage (không bị lỗi)
- ✅ **Chống SQL Injection** hoàn toàn bằng Prepared Statements
- ✅ **Trang Admin** quản lý đơn hàng, đổi trạng thái, thêm sản phẩm mới vào CSDL
