-- ==========================================================================
-- NOCTURNE STUDIO - CƠ SỞ DỮ LIỆU THỜI TRANG STREETWEAR GEN Z
-- Hỗ trợ MySQL 5.7+ / MySQL 8.0+ / MariaDB
-- Bộ mã: UTF-8 Unicode (utf8mb4_unicode_ci)
-- ==========================================================================

CREATE DATABASE IF NOT EXISTS `nocturne_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `nocturne_db`;

-- --------------------------------------------------------------------------
-- 1. BẢNG DANH MỤC SẢN PHẨM (categories)
-- --------------------------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `image` VARCHAR(255) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `description`) VALUES
(1, 'Áo Thun & Baby Tee', 'tshirt', 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=700&q=80', 'Áo thun form Boxy Oversize, Baby Tee Y2K chuẩn Gen Z'),
(2, 'Hoodie & Sweater', 'hoodie', 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=700&q=80', 'Nỉ bông cao cấp 380GSM ấm áp, graphic in 3D dập nổi'),
(3, 'Quần Dài & Shorts', 'pants', 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=700&q=80', 'Quần Parachute gió, Cargo túi hộp & Jean Wide-Leg hack dáng'),
(4, 'Áo Khoác Outerwear', 'jacket', 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=700&q=80', 'Varsity Bomber da phối nỉ, Áo gió Techwear phản quang 3M'),
(5, 'Phụ Kiện & Nón', 'accessories', 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=700&q=80', 'Túi đeo chéo mini tactical, Mũ beanie tag kim loại');

-- --------------------------------------------------------------------------
-- 2. BẢNG SẢN PHẨM (products)
-- --------------------------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` VARCHAR(50) PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `category_id` INT NOT NULL,
  `price` DECIMAL(12, 0) NOT NULL,
  `original_price` DECIMAL(12, 0) DEFAULT NULL,
  `discount` INT DEFAULT 0,
  `rating` DECIMAL(2, 1) DEFAULT 5.0,
  `review_count` INT DEFAULT 0,
  `badge` VARCHAR(50) DEFAULT NULL,
  `is_new` TINYINT(1) DEFAULT 0,
  `is_trending` TINYINT(1) DEFAULT 0,
  `stock` INT DEFAULT 50,
  `image` VARCHAR(255) NOT NULL,
  `hover_image` VARCHAR(255) DEFAULT NULL,
  `gallery` TEXT DEFAULT NULL,       -- JSON array chứa các link ảnh chi tiết
  `sizes` VARCHAR(255) DEFAULT NULL,    -- Chuỗi ngăn cách bằng dấu phẩy: S,M,L,XL
  `colors` TEXT DEFAULT NULL,           -- JSON array chứa tên và mã hex màu
  `specs` TEXT DEFAULT NULL,            -- JSON key-value chứa thông số vải, form, xuất xứ
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `name`, `slug`, `category_id`, `price`, `original_price`, `discount`, `rating`, `review_count`, `badge`, `is_new`, `is_trending`, `stock`, `image`, `hover_image`, `gallery`, `sizes`, `colors`, `specs`, `description`) VALUES
('NOC-01', 'Áo Thun Acid Wash \'Cyber Glitch\' Oversize', 'ao-thun-acid-wash-cyber-glitch', 1, 380000, 480000, 21, 4.9, 142, 'Best Seller', 1, 1, 28, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=800&q=80\", \"https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80\"]', 'S,M,L,XL,Oversize', '[{\"name\":\"Xám Khói Acid\",\"hex\":\"#4b4b52\"},{\"name\":\"Đen Than\",\"hex\":\"#1c1c1e\"}]', '{\"Chất liệu\":\"100% Cotton 260GSM cao cấp\",\"Form dáng\":\"Boxy Oversize fit\",\"Kỹ thuật in\":\"In lụa thủ công + Wash enzyme\"}', 'Chiếc áo thun wash acid cực nghệ mang hơi thở Cyberpunk hiện đại. Chất liệu 100% Cotton 2 chiều định lượng 260gsm dày dặn, đứng form chuẩn streetwear.'),

('NOC-02', 'Hoodie Nỉ Bông \'Dark Metamorphosis\' Boxy Fit', 'hoodie-ni-bong-dark-metamorphosis', 2, 590000, 750000, 21, 5.0, 98, 'Hot Drop', 1, 1, 15, 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1509967419530-da38b4704bc6?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80\", \"https://images.unsplash.com/photo-1509967419530-da38b4704bc6?auto=format&fit=crop&w=800&q=80\"]', 'M,L,XL', '[{\"name\":\"Đen Onyx\",\"hex\":\"#0f0f10\"},{\"name\":\"Xanh Midnight\",\"hex\":\"#1e293b\"}]', '{\"Chất liệu\":\"Nỉ bông cotton chải kỹ 380GSM\",\"Form dáng\":\"Boxy Cropped Hoodie\",\"Chi tiết\":\"Mũ 2 lớp, túi kangaroo ẩn\"}', 'Siêu phẩm Hoodie nỉ bông chần đôi 380gsm siêu ấm. Mũ 2 lớp dày trùm kín đầu cực cool, chi tiết graphic in dập nổi 3D lưng áo.'),

('NOC-03', 'Quần Parachute Túi Hộp \'Urban Tactical\' Khóa Zip', 'quan-parachute-tui-hop-urban-tactical', 3, 490000, 620000, 20, 4.8, 76, 'Trending', 0, 1, 35, 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1517445312882-bc9910d016b7?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=800&q=80\"]', 'S,M,L,XL', '[{\"name\":\"Đen Obsidian\",\"hex\":\"#111827\"},{\"name\":\"Xám Xi Măng\",\"hex\":\"#6b7280\"}]', '{\"Chất liệu\":\"Vải Dù Gió Micro Polyester\",\"Form dáng\":\"Wide-leg rút dây gấu\",\"Khóa\":\"Khóa zipper YKK\"}', 'Quần Parachute Pants chuẩn xu hướng Y2K / Gorpcore. Dây rút ống linh hoạt tùy chỉnh form suông hoặc bo gấu jogger.'),

('NOC-04', 'Áo Khoác Varsity Bomber Da Phối Nỉ \'Rebel 99\'', 'ao-khoac-varsity-bomber-rebel-99', 4, 850000, 1100000, 22, 4.9, 65, 'Limited Edition', 1, 1, 10, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=800&q=80\"]', 'M,L,XL', '[{\"name\":\"Đen Phối Trắng Kem\",\"hex\":\"#18181b\"},{\"name\":\"Xanh Lá Racing\",\"hex\":\"#14532d\"}]', '{\"Chất liệu\":\"Thân dạ nỉ + Tay da PU cao cấp\",\"Form dáng\":\"Relaxed Bomber Fit\",\"Họa tiết\":\"Thêu xù Chenille\"}', 'Áo khoác Varsity Bomber kinh điển được làm mới với chi tiết thêu đắp nổi Chenille cao cấp, tay áo phối da PU mềm mịn bền đẹp.'),

('NOC-05', 'Áo Sweater Dệt Kim Rách \'Distressed Punk\' Unisex', 'ao-sweater-det-kim-rach-distressed-punk', 2, 520000, 650000, 20, 4.7, 52, 'Y2K Grunge', 0, 0, 18, 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1516762689617-e1cffcef479d?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=800&q=80\"]', 'S,M,L,Oversize', '[{\"name\":\"Đen Rách Tua\",\"hex\":\"#27272a\"},{\"name\":\"Trắng Ngà\",\"hex\":\"#e4e4e7\"}]', '{\"Chất liệu\":\"Len Acrylic pha Cotton mềm\",\"Hiệu ứng\":\"Rách tua gấu thủ công\",\"Form dáng\":\"Drop-shoulder Oversized\"}', 'Mẫu sweater len dệt kim với các đường cắt rách distressed thủ công đậm chất Grunge Rock & Y2K.'),

('NOC-06', 'Quần Jean Ống Suông Rộng \'Washed Flare\' Vintage', 'quan-jean-ong-suong-washed-flare', 3, 550000, 680000, 19, 4.9, 110, 'Top Choice', 0, 1, 24, 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1582418702059-97ebafb35d09?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=800&q=80\"]', 'S,M,L,XL', '[{\"name\":\"Xanh Denim Wash\",\"hex\":\"#3b82f6\"},{\"name\":\"Xám Khói Vintage\",\"hex\":\"#475569\"}]', '{\"Chất liệu\":\"100% Cotton Denim 13oz\",\"Form dáng\":\"Baggy Wide Straight Leg\",\"Khóa\":\"Đồng cổ chống rỉ\"}', 'Quần Jean ống suông cạp cao tôn dáng hack chân cực đỉnh. Vải Jean Denim 13oz bền chắc, xử lý wash tự nhiên.'),

('NOC-07', 'Áo Thun Baby Tee \'Sweet Chaos\' Ôm Body Y2K', 'ao-thun-baby-tee-sweet-chaos', 1, 290000, 350000, 17, 4.8, 88, 'Y2K Girl', 1, 1, 40, 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80\"]', 'S,M,L', '[{\"name\":\"Hồng Baby\",\"hex\":\"#f472b6\"},{\"name\":\"Trắng Tuyết\",\"hex\":\"#f8fafc\"}]', '{\"Chất liệu\":\"Thun gân Cotton Spandex 4 chiều\",\"Form dáng\":\"Cropped Baby Tee ôm nhẹ\",\"Họa tiết\":\"In Hologram bạc\"}', 'Mẫu Baby Tee hot trend dành cho các nàng mê phong cách Y2K và aesthetic 2000s.'),

('NOC-08', 'Áo Khoác Gió \'Techwear Reflex\' Phản Quang 3M', 'ao-khoac-gio-techwear-reflex', 4, 650000, 820000, 20, 4.9, 94, 'Reflective 3M', 0, 1, 15, 'https://images.unsplash.com/photo-1548883354-7622d03aca27?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1548883354-7622d03aca27?auto=format&fit=crop&w=800&q=80\"]', 'M,L,XL', '[{\"name\":\"Bạc Phản Quang\",\"hex\":\"#94a3b8\"},{\"name\":\"Đen Phối Bạc\",\"hex\":\"#0f172a\"}]', '{\"Chất liệu\":\"Polyester trượt nước 2 lớp\",\"Phụ kiện\":\"Dải phản quang 3M Scotchlite\",\"Tính năng\":\"Cản gió, chống nước nhẹ\"}', 'Thiết kế áo khoác gió Techwear với dải viền phản quang 3M phát sáng rực rỡ dưới ánh đèn flash.'),

('NOC-09', 'Túi Đeo Chéo Mini \'Utility Tactical Crossbody\'', 'tui-deo-cheo-utility-tactical', 5, 260000, 320000, 18, 4.8, 135, 'Must-Have', 0, 1, 50, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80\"]', 'One Size', '[{\"name\":\"Đen Tactical\",\"hex\":\"#18181b\"},{\"name\":\"Xanh Rêu Quân Đội\",\"hex\":\"#365314\"}]', '{\"Chất liệu\":\"Vải Cordura 1000D chống rách\",\"Kích thước\":\"18x13x6cm\",\"Khóa\":\"Hợp kim sơn tĩnh điện\"}', 'Chiếc túi đeo chéo mini không thể thiếu cho outfit Streetwear. Vải Cordura siêu bền và khóa bấm kim loại chắc chắn.'),

('NOC-10', 'Mũ Beanie Len Dệt \'Nocturne Metal Tag\'', 'mu-beanie-len-det-metal-tag', 5, 190000, 240000, 20, 4.9, 78, 'Trending', 1, 0, 40, 'https://images.unsplash.com/photo-1576871337632-b9aef4c17ab9?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1576871337632-b9aef4c17ab9?auto=format&fit=crop&w=800&q=80\"]', 'Free Size', '[{\"name\":\"Đen Tag Bạc\",\"hex\":\"#09090b\"},{\"name\":\"Xám Titan\",\"hex\":\"#64748b\"}]', '{\"Chất liệu\":\"Len dệt gân Ribbed Knit\",\"Tag\":\"Hợp kim khắc laser logo Nocturne\"}', 'Mũ Beanie len đan gân dày giữ ấm đầu cực phong cách cho outfit dạo phố.'),

('NOC-11', 'Áo Sơ Mi Cubano Họa Tiết \'Abstract Dream\' Form Rộng', 'ao-so-mi-cubano-abstract-dream', 1, 420000, 520000, 19, 4.8, 47, 'New Season', 1, 0, 20, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80\"]', 'M,L,XL', '[{\"name\":\"Loang Xanh\",\"hex\":\"#0284c7\"},{\"name\":\"Trắng Đen\",\"hex\":\"#27272a\"}]', '{\"Chất liệu\":\"100% Lụa Rayon mềm mát\",\"Cổ áo\":\"Camp Collar Cuba\"}', 'Áo sơ mi ngắn tay cổ bẻ Cuba (Camp Collar) với họa tiết trừu tượng độc bản. Vải lụa Rayon mềm rũ mát rượi.'),

('NOC-12', 'Quần Short Cargo 6 Túi \'Desert Sand\' Dây Đai', 'quan-short-cargo-desert-sand', 3, 390000, 480000, 18, 4.9, 62, 'Summer Drop', 1, 1, 26, 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?auto=format&fit=crop&w=800&q=80', 'https://images.unsplash.com/photo-1562157873-818bc0726f68?auto=format&fit=crop&w=800&q=80', '[\"https://images.unsplash.com/photo-1591195853828-11db59a44f6b?auto=format&fit=crop&w=800&q=80\"]', 'S,M,L,XL', '[{\"name\":\"Be Cát Desert\",\"hex\":\"#d4a373\"},{\"name\":\"Đen Khói\",\"hex\":\"#1c1917\"}]', '{\"Chất liệu\":\"Kaki Cotton Twill 100%\",\"Độ dài\":\"Ngang gối\"}', 'Quần đùi Cargo dạo phố cực tiện dụng với 6 túi hộp sâu kèm dây đai webbing gài móc khóa.');

-- --------------------------------------------------------------------------
-- 3. BẢNG MÃ GIẢM GIÁ (vouchers)
-- --------------------------------------------------------------------------
DROP TABLE IF EXISTS `vouchers`;
CREATE TABLE `vouchers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `discount_percent` INT DEFAULT 0,
  `discount_amount` DECIMAL(12, 0) DEFAULT 0,
  `min_order` DECIMAL(12, 0) DEFAULT 0,
  `description` VARCHAR(255) NOT NULL,
  `status` ENUM('active', 'expired') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `vouchers` (`code`, `discount_percent`, `discount_amount`, `min_order`, `description`, `status`) VALUES
('GENZ10', 10, 0, 0, 'Giảm ngay 10% tổng đơn hàng cho thành viên Gen Z', 'active'),
('FREESHIP', 0, 30000, 300000, 'Miễn phí vận chuyển (Tối đa 30.000đ) cho đơn từ 300k', 'active'),
('VIP20', 20, 0, 800000, 'Giảm 20% cho đơn hàng thời trang từ 800.000đ', 'active'),
('COMBO15', 15, 0, 500000, 'Ưu đãi set phối đồ Mix & Match -15%', 'active');

-- --------------------------------------------------------------------------
-- 4. BẢNG ĐƠN HÀNG (orders)
-- --------------------------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_code` VARCHAR(50) NOT NULL UNIQUE,
  `customer_name` VARCHAR(150) NOT NULL,
  `customer_phone` VARCHAR(30) NOT NULL,
  `customer_address` VARCHAR(255) NOT NULL,
  `customer_city` VARCHAR(100) NOT NULL,
  `customer_note` TEXT DEFAULT NULL,
  `subtotal` DECIMAL(12, 0) NOT NULL,
  `discount` DECIMAL(12, 0) DEFAULT 0,
  `shipping_fee` DECIMAL(12, 0) DEFAULT 0,
  `total_amount` DECIMAL(12, 0) NOT NULL,
  `payment_method` VARCHAR(100) NOT NULL,
  `status` ENUM('pending', 'processing', 'shipping', 'completed', 'cancelled') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu đơn hàng
INSERT INTO `orders` (`order_code`, `customer_name`, `customer_phone`, `customer_address`, `customer_city`, `customer_note`, `subtotal`, `discount`, `shipping_fee`, `total_amount`, `payment_method`, `status`, `created_at`) VALUES
('NOC-892145', 'Trần Hoàng Long', '0901234567', '45 Lê Duẩn, Phường Bến Nghé', 'Hồ Chí Minh', 'Giao trong giờ hành chính', 970000, 97000, 0, 873000, 'Chuyển khoản VietQR', 'completed', NOW() - INTERVAL 2 DAY),
('NOC-673412', 'Nguyễn Thị Mai', '0987654321', '88 Cầu Giấy, Phường Dịch Vọng', 'Hà Nội', 'Gọi trước khi đến', 590000, 0, 0, 590000, 'Thanh toán khi nhận hàng (COD)', 'shipping', NOW() - INTERVAL 1 DAY);

-- --------------------------------------------------------------------------
-- 5. BẢNG CHI TIẾT ĐƠN HÀNG (order_items)
-- --------------------------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` VARCHAR(50) NOT NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `size` VARCHAR(50) NOT NULL,
  `color` VARCHAR(50) NOT NULL,
  `quantity` INT NOT NULL DEFAULT 1,
  `price` DECIMAL(12, 0) NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `size`, `color`, `quantity`, `price`, `image`) VALUES
(1, 'NOC-01', 'Áo Thun Acid Wash \'Cyber Glitch\' Oversize', 'L', 'Xám Khói Acid', 1, 380000, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=800&q=80'),
(1, 'NOC-02', 'Hoodie Nỉ Bông \'Dark Metamorphosis\' Boxy Fit', 'XL', 'Đen Onyx', 1, 590000, 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80'),
(2, 'NOC-02', 'Hoodie Nỉ Bông \'Dark Metamorphosis\' Boxy Fit', 'M', 'Đen Onyx', 1, 590000, 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80');

-- --------------------------------------------------------------------------
-- 6. BẢNG ĐÁNH GIÁ (reviews)
-- --------------------------------------------------------------------------
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `product_id` VARCHAR(50) DEFAULT NULL,
  `user_name` VARCHAR(100) NOT NULL,
  `user_avatar` VARCHAR(255) DEFAULT NULL,
  `rating` INT NOT NULL DEFAULT 5,
  `comment` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `reviews` (`product_id`, `user_name`, `user_avatar`, `rating`, `comment`, `created_at`) VALUES
('NOC-02', 'Minh Quân (Quân K)', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80', 5, 'Áo hoodie form boxy đỉnh chóp luôn shop ơi! Nỉ dày 380gsm đứng form đúng ý mình tìm bao lâu nay.', NOW() - INTERVAL 3 DAY),
('NOC-03', 'Khánh Linh (Lynne)', 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=150&q=80', 5, 'Quần Parachute mặc hack dáng cực kỳ, đi fes hay nhảy nhóm đều nổi bật nhất hội luôn.', NOW() - INTERVAL 5 DAY),
('NOC-01', 'Hải Đăng (Dang_Street)', 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=150&q=80', 5, 'Vải áo thun wash acid siêu mịn mát, không hề bị cứng ráp như mấy chỗ khác. Đóng gói rất đẹp!', NOW() - INTERVAL 7 DAY);

-- --------------------------------------------------------------------------
-- 7. BẢNG QUẢN TRỊ VIÊN (admins)
-- --------------------------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `fullname` VARCHAR(100) NOT NULL,
  `role` VARCHAR(50) DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mật khẩu mặc định là: 123456 (được hash bằng md5 hoặc password_hash)
INSERT INTO `admins` (`username`, `password`, `fullname`, `role`) VALUES
('admin', '$2y$10$e8wFqA6n3H44hB7tYfG6ce2f9n231d7e2f183794f1b80c38466e1', 'Quản Trị Viên Nocturne', 'super_admin');
