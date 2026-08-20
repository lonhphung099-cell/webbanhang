/**
 * NOCTURNE STUDIO - DỮ LIỆU SẢN PHẨM & BỘ SƯU TẬP GEN Z
 * Mock Data chuẩn thời trang Streetwear, Y2K, Cyberpunk & Minimalism
 */

const PRODUCTS_DATA = [
  {
    id: "NOC-01",
    name: "Áo Thun Acid Wash 'Cyber Glitch' Oversize",
    category: "tshirt",
    categoryName: "Áo Thun",
    price: 380000,
    originalPrice: 480000,
    discount: 21,
    rating: 4.9,
    reviewCount: 142,
    badge: "Best Seller",
    isNew: true,
    isTrending: true,
    image: "https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["S", "M", "L", "XL", "Oversize"],
    colors: [
      { name: "Xám Khói Acid", hex: "#4b4b52" },
      { name: "Đen Than", hex: "#1c1c1e" },
      { name: "Tím Neon", hex: "#7c3aed" }
    ],
    stock: 18,
    description: "Chiếc áo thun wash acid cực nghệ mang hơi thở Cyberpunk hiện đại. Chất liệu 100% Cotton 2 chiều định lượng 260gsm dày dặn, đứng form chuẩn streetwear, không xù lông và thấm hút mồ hôi cực tốt.",
    specs: {
      "Chất liệu": "100% Cotton 260GSM cao cấp",
      "Form dáng": "Boxy Oversize fit chuẩn Gen Z",
      "Kỹ thuật in": "In lụa thủ công kết hợp kỹ thuật wash enzyme",
      "Xuất xứ": "Made in Vietnam by NOCTURNE"
    }
  },
  {
    id: "NOC-02",
    name: "Hoodie Nỉ Bông 'Dark Metamorphosis' Boxy Fit",
    category: "hoodie",
    categoryName: "Hoodie & Sweater",
    price: 590000,
    originalPrice: 750000,
    discount: 21,
    rating: 5.0,
    reviewCount: 98,
    badge: "Hot Drop",
    isNew: true,
    isTrending: true,
    image: "https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1509967419530-da38b4704bc6?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1509967419530-da38b4704bc6?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["M", "L", "XL"],
    colors: [
      { name: "Đen Onyx", hex: "#0f0f10" },
      { name: "Xanh Midnight", hex: "#1e293b" }
    ],
    stock: 7,
    description: "Siêu phẩm Hoodie nỉ bông chần đôi 380gsm siêu ấm. Mũ 2 lớp dày trùm kín đầu cực cool, chi tiết graphic in dập nổi 3D lưng áo mang lại phong thái bí ẩn, cuốn hút.",
    specs: {
      "Chất liệu": "Nỉ bông cotton chải kỹ 380GSM",
      "Form dáng": "Boxy Cropped Hoodie hiện đại",
      "Khóa kéo/Chi tiết": "Mũ 2 lớp, túi kangaroo ẩn",
      "Xuất xứ": "Thiết kế độc quyền NOCTURNE"
    }
  },
  {
    id: "NOC-03",
    name: "Quần Parachute Túi Hộp 'Urban Tactical' Khóa Zip",
    category: "pants",
    categoryName: "Quần Dài & Shorts",
    price: 490000,
    originalPrice: 620000,
    discount: 20,
    rating: 4.8,
    reviewCount: 76,
    badge: "Trending",
    isNew: false,
    isTrending: true,
    image: "https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1517445312882-bc9910d016b7?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1517445312882-bc9910d016b7?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["S", "M", "L", "XL"],
    colors: [
      { name: "Đen Obsidian", hex: "#111827" },
      { name: "Xám Xi Măng", hex: "#6b7280" },
      { name: "Xanh Rêu Lính", hex: "#3f4a3c" }
    ],
    stock: 25,
    description: "Quần Parachute Pants chuẩn xu hướng Y2K / Gorpcore. Dây rút ống linh hoạt tùy chỉnh form suông hoặc bo gấu jogger, vải dù gió nhập khẩu chống thấm nhẹ và cực thoáng mát.",
    specs: {
      "Chất liệu": "Vải Dù Gió Micro Polyester cao cấp",
      "Form dáng": "Wide-leg / Loose fit rút dây gấu",
      "Túi": "6 túi đa năng khóa zipper YKK chống rỉ",
      "Xuất xứ": "Made in Vietnam"
    }
  },
  {
    id: "NOC-04",
    name: "Áo Khoác Varsity Bomber Da Phối Nỉ 'Rebel 99'",
    category: "jacket",
    categoryName: "Áo Khoác & Outerwear",
    price: 850000,
    originalPrice: 1100000,
    discount: 22,
    rating: 4.9,
    reviewCount: 65,
    badge: "Limited Edition",
    isNew: true,
    isTrending: true,
    image: "https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["M", "L", "XL"],
    colors: [
      { name: "Đen Phối Trắng Kem", hex: "#18181b" },
      { name: "Xanh Lá Racing", hex: "#14532d" }
    ],
    stock: 5,
    description: "Áo khoác Varsity Bomber kinh điển được làm mới với chi tiết thêu đắp nổi Chenille cao cấp, tay áo phối da PU mềm mịn bền đẹp. Lớp lót chần bông quả trám giữ nhiệt hoàn hảo.",
    specs: {
      "Chất liệu": "Thân dạ nỉ cao cấp + Tay da PU nhập khẩu",
      "Form dáng": "Relaxed Bomber Fit",
      "Họa tiết": "Thêu xù đắp nổi Chenille tinh xảo",
      "Lót trong": "Chần bông quả trám poly giữ ấm"
    }
  },
  {
    id: "NOC-05",
    name: "Áo Sweater Dệt Kim Rách 'Distressed Punk' Unisex",
    category: "hoodie",
    categoryName: "Hoodie & Sweater",
    price: 520000,
    originalPrice: 650000,
    discount: 20,
    rating: 4.7,
    reviewCount: 52,
    badge: "Y2K Grunge",
    isNew: false,
    isTrending: false,
    image: "https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1516762689617-e1cffcef479d?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1516762689617-e1cffcef479d?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["S", "M", "L", "Oversize"],
    colors: [
      { name: "Đen Rách Tua", hex: "#27272a" },
      { name: "Trắng Ngà Off-White", hex: "#e4e4e7" }
    ],
    stock: 14,
    description: "Mẫu sweater len dệt kim với các đường cắt rách distressed thủ công đậm chất Grunge Rock & Y2K. Phù hợp diện layer cùng sơ mi hoặc áo phông bên trong để tạo outfit cực cuốn.",
    specs: {
      "Chất liệu": "Len Acrylic pha Cotton mềm mại không ngứa",
      "Hiệu ứng": "Rách tua gấu và cổ tay thủ công",
      "Form dáng": "Drop-shoulder Oversized",
      "Xuất xứ": "Made in Vietnam"
    }
  },
  {
    id: "NOC-06",
    name: "Quần Jean Ống Suông Rộng 'Washed Flare' Vintage",
    category: "pants",
    categoryName: "Quần Dài & Shorts",
    price: 550000,
    originalPrice: 680000,
    discount: 19,
    rating: 4.9,
    reviewCount: 110,
    badge: "Top Choice",
    isNew: false,
    isTrending: true,
    image: "https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1582418702059-97ebafb35d09?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1582418702059-97ebafb35d09?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["28", "29", "30", "31", "32", "34"],
    colors: [
      { name: "Xanh Denim Wash Cổ Điển", hex: "#3b82f6" },
      { name: "Xám Khói Vintage", hex: "#475569" },
      { name: "Đen Phai", hex: "#334155" }
    ],
    stock: 20,
    description: "Quần Jean ống suông cạp cao tôn dáng hack chân cực đỉnh. Vải Jean Denim 13oz bền chắc, xử lý wash tạo vệt bạc tự nhiên mang lại chất riêng cho mọi set đồ hàng ngày.",
    specs: {
      "Chất liệu": "100% Cotton Denim 13oz không co giãn",
      "Form dáng": "Baggy Wide Straight Leg",
      "Khóa / Đinh tán": "Khóa kéo đồng cổ chống rỉ cao cấp",
      "Xuất xứ": "Made in Vietnam"
    }
  },
  {
    id: "NOC-07",
    name: "Áo Thun Baby Tee 'Sweet Chaos' Ôm Body Y2K",
    category: "tshirt",
    categoryName: "Áo Thun",
    price: 290000,
    originalPrice: 350000,
    discount: 17,
    rating: 4.8,
    reviewCount: 88,
    badge: "Y2K Girl",
    isNew: true,
    isTrending: true,
    image: "https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["S", "M", "L"],
    colors: [
      { name: "Hồng Baby", hex: "#f472b6" },
      { name: "Trắng Tuyết", hex: "#f8fafc" },
      { name: "Đen Mờ", hex: "#18181b" }
    ],
    stock: 30,
    description: "Mẫu Baby Tee hot trend dành cho các nàng mê phong cách Y2K và aesthetic 2000s. Chất thun gân cotton co giãn 4 chiều mềm mịn, bo viền cổ tương phản cực bắt mắt.",
    specs: {
      "Chất liệu": "Thun gân Cotton Spandex co giãn 4 chiều",
      "Form dáng": "Cropped Baby Tee ôm sát nhẹ nhàng",
      "Họa tiết": "In chuyển nhiệt ánh bạc Hologram",
      "Xuất xứ": "Made in Vietnam"
    }
  },
  {
    id: "NOC-08",
    name: "Áo Khoác Gió 'Techwear Reflex' Phản Quang 3M",
    category: "jacket",
    categoryName: "Áo Khoác & Outerwear",
    price: 650000,
    originalPrice: 820000,
    discount: 20,
    rating: 4.9,
    reviewCount: 94,
    badge: "Reflective 3M",
    isNew: false,
    isTrending: true,
    image: "https://images.unsplash.com/photo-1548883354-7622d03aca27?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1548883354-7622d03aca27?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["M", "L", "XL", "XXL"],
    colors: [
      { name: "Bạc Phản Quang", hex: "#94a3b8" },
      { name: "Đen Phối Bạc", hex: "#0f172a" }
    ],
    stock: 12,
    description: "Thiết kế áo khoác gió Techwear với dải viền phản quang 3M phát sáng rực rỡ dưới ánh đèn đêm flash. Có mũ trùm giấu cổ áo tiện lợi, dây rút chỉnh form eo theo sở thích.",
    specs: {
      "Chất liệu": "Polyester trượt nước 2 lớp cao cấp",
      "Phụ kiện": "Chi tiết phản quang 3M Scotchlite",
      "Tính năng": "Cản gió, chống thấm nước mưa nhẹ, chống bụi",
      "Xuất xứ": "Made in Vietnam"
    }
  },
  {
    id: "NOC-09",
    name: "Túi Đeo Chéo Mini 'Utility Tactical Crossbody'",
    category: "accessories",
    categoryName: "Phụ Kiện & Nón",
    price: 260000,
    originalPrice: 320000,
    discount: 18,
    rating: 4.8,
    reviewCount: 135,
    badge: "Must-Have",
    isNew: false,
    isTrending: true,
    image: "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80",
      "https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["One Size"],
    colors: [
      { name: "Đen Tactical", hex: "#18181b" },
      { name: "Xanh Rêu Quân Đội", hex: "#365314" }
    ],
    stock: 45,
    description: "Chiếc túi đeo chéo mini không thể thiếu cho outfit Streetwear. Chất vải Cordura siêu bền chống rách xước, khóa bấm quân đội kim loại siêu đầm tay và chống thấm nước.",
    specs: {
      "Chất liệu": "Vải Cordura 1000D trượt nước siêu bền",
      "Kích thước": "18cm x 13cm x 6cm (Vừa iPhone Pro Max)",
      "Khóa chốt": "Khóa bấm hợp kim sơn tĩnh điện mờ",
      "Ngăn chứa": "1 ngăn chính + 2 ngăn phụ tiện lợi"
    }
  },
  {
    id: "NOC-10",
    name: "Mũ Beanie Len Dệt 'Nocturne Metal Tag'",
    category: "accessories",
    categoryName: "Phụ Kiện & Nón",
    price: 190000,
    originalPrice: 240000,
    discount: 20,
    rating: 4.9,
    reviewCount: 78,
    badge: "Trending",
    isNew: true,
    isTrending: false,
    image: "https://images.unsplash.com/photo-1576871337632-b9aef4c17ab9?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1588850561407-ed78c282e89b?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1576871337632-b9aef4c17ab9?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["Free Size"],
    colors: [
      { name: "Đen Phối Tag Bạc", hex: "#09090b" },
      { name: "Xám Ti-tan", hex: "#64748b" },
      { name: "Đỏ Rượu Burgundy", hex: "#881337" }
    ],
    stock: 35,
    description: "Mũ Beanie len đan gân dày giữ ấm đầu cực phong cách cho những ngày se lạnh hoặc tạo điểm nhấn outfit sân bay/dạo phố. Đính kèm logo kim loại Nocturne dập nổi.",
    specs: {
      "Chất liệu": "Len dệt gân Ribbed Knit cao cấp",
      "Tag": "Hợp kim kẽm khắc laser logo Nocturne",
      "Độ co giãn": "Co giãn linh hoạt, ôm sát vừa vặn",
      "Xuất xứ": "Made in Vietnam"
    }
  },
  {
    id: "NOC-11",
    name: "Áo Sơ Mi Cubano Họa Tiết 'Abstract Dream' Form Rộng",
    category: "tshirt",
    categoryName: "Áo Thun & Sơ Mi",
    price: 420000,
    originalPrice: 520000,
    discount: 19,
    rating: 4.8,
    reviewCount: 47,
    badge: "New Season",
    isNew: true,
    isTrending: false,
    image: "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["M", "L", "XL"],
    colors: [
      { name: "Họa Tiết Loang Xanh", hex: "#0284c7" },
      { name: "Họa Tiết Trắng Đen", hex: "#27272a" }
    ],
    stock: 16,
    description: "Áo sơ mi ngắn tay cổ bẻ Cuba (Camp Collar) với họa tiết trừu tượng độc bản. Vải lụa Rayon mềm rũ, mát rượi khi chạm vào da, thích hợp đi biển, du lịch hoặc cà phê dạo phố cuối tuần.",
    specs: {
      "Chất liệu": "100% Lụa Rayon cao cấp mềm mát",
      "Cổ áo": "Camp Collar phong cách phóng khoáng",
      "Cúc áo": "Cúc xà cừ khắc họa tiết tỉ mỉ",
      "Xuất xứ": "Made in Vietnam"
    }
  },
  {
    id: "NOC-12",
    name: "Quần Short Cargo 6 Túi 'Desert Sand' Dây Đai",
    category: "pants",
    categoryName: "Quần Dài & Shorts",
    price: 390000,
    originalPrice: 480000,
    discount: 18,
    rating: 4.9,
    reviewCount: 62,
    badge: "Summer Drop",
    isNew: true,
    isTrending: true,
    image: "https://images.unsplash.com/photo-1591195853828-11db59a44f6b?auto=format&fit=crop&w=800&q=80",
    hoverImage: "https://images.unsplash.com/photo-1562157873-818bc0726f68?auto=format&fit=crop&w=800&q=80",
    gallery: [
      "https://images.unsplash.com/photo-1591195853828-11db59a44f6b?auto=format&fit=crop&w=800&q=80"
    ],
    sizes: ["S", "M", "L", "XL"],
    colors: [
      { name: "Be Cát Desert", hex: "#d4a373" },
      { name: "Đen Khói", hex: "#1c1917" }
    ],
    stock: 22,
    description: "Quần đùi Cargo dạo phố cực tiện dụng với 6 túi hộp sâu đựng thoải mái ví, điện thoại, chìa khóa. Kèm dây đai webbing gài móc khóa phong cách military hiện đại.",
    specs: {
      "Chất liệu": "Kaki Cotton Twill 100% đứng form",
      "Độ dài": "Ngang đầu gối (Above-Knee Fit)",
      "Đai quần": "Chun co giãn kèm khóa gài điều chỉnh",
      "Xuất xứ": "Made in Vietnam"
    }
  }
];

// Dữ liệu cho tính năng MIX & MATCH (Phối đồ Gen Z)
const MIX_MATCH_DATA = {
  tops: [
    {
      id: "NOC-01",
      name: "Áo Thun Acid Wash Cyber",
      price: 380000,
      image: "https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=600&q=80"
    },
    {
      id: "NOC-02",
      name: "Hoodie Nỉ Dark Metamorphosis",
      price: 590000,
      image: "https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=600&q=80"
    },
    {
      id: "NOC-04",
      name: "Áo Varsity Bomber Rebel",
      price: 850000,
      image: "https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=600&q=80"
    },
    {
      id: "NOC-07",
      name: "Áo Baby Tee Sweet Chaos",
      price: 290000,
      image: "https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=600&q=80"
    }
  ],
  bottoms: [
    {
      id: "NOC-03",
      name: "Quần Parachute Urban Tactical",
      price: 490000,
      image: "https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=600&q=80"
    },
    {
      id: "NOC-06",
      name: "Quần Jean Ống Suông Washed Flare",
      price: 550000,
      image: "https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=600&q=80"
    },
    {
      id: "NOC-12",
      name: "Quần Short Cargo 6 Túi Desert",
      price: 390000,
      image: "https://images.unsplash.com/photo-1591195853828-11db59a44f6b?auto=format&fit=crop&w=600&q=80"
    }
  ],
  accessories: [
    {
      id: "NOC-09",
      name: "Túi Đeo Chéo Tactical Crossbody",
      price: 260000,
      image: "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=600&q=80"
    },
    {
      id: "NOC-10",
      name: "Mũ Beanie Len Nocturne Metal",
      price: 190000,
      image: "https://images.unsplash.com/photo-1576871337632-b9aef4c17ab9?auto=format&fit=crop&w=600&q=80"
    }
  ]
};

// Dữ liệu Đánh giá từ khách hàng thực tế (Reviews)
const REVIEWS_DATA = [
  {
    name: "Minh Quân (Quân K)",
    avatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80",
    rating: 5,
    date: "18/08/2026",
    comment: "Áo hoodie form boxy đỉnh chóp luôn shop ơi! Nỉ dày 380gsm đứng form đúng ý mình tìm bao lâu nay. Đóng gói hộp box xịn xò thơm phức, 10/10 điểm!",
    productName: "Hoodie Nỉ Bông 'Dark Metamorphosis'"
  },
  {
    name: "Khánh Linh (Lynne)",
    avatar: "https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=150&q=80",
    rating: 5,
    date: "15/08/2026",
    comment: "Quần Parachute mặc hack dáng cực kỳ, đi fes hay nhảy nhóm đều nổi bật nhất hội luôn. Đã giới thiệu cho cả team cùng mua. Sẽ ủng hộ Nocturne dài dài!",
    productName: "Quần Parachute Túi Hộp 'Urban Tactical'"
  },
  {
    name: "Hải Đăng (Dang_Street)",
    avatar: "https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=150&q=80",
    rating: 5,
    date: "12/08/2026",
    comment: "Vải áo thun wash acid siêu mịn mát, không hề bị cứng ráp như mấy chỗ khác. Giao hàng hỏa tốc trong 2 tiếng tại TP.HCM. Tuyệt vời!",
    productName: "Áo Thun Acid Wash 'Cyber Glitch'"
  }
];

// Dữ liệu Lookbook & Instagram #OOTD Community
const COMMUNITY_POSTS = [
  {
    user: "@viet_streetwear",
    image: "https://images.unsplash.com/photo-1509967419530-da38b4704bc6?auto=format&fit=crop&w=800&q=80",
    likes: "2.4k",
    tag: "#NocturneStyle"
  },
  {
    user: "@linhdan_y2k",
    image: "https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=800&q=80",
    likes: "4.1k",
    tag: "#OOTD"
  },
  {
    user: "@kenzo.archive",
    image: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80",
    likes: "1.9k",
    tag: "#GenZFashion"
  },
  {
    user: "@cyber_baddie",
    image: "https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=800&q=80",
    likes: "3.8k",
    tag: "#StreetCulture"
  }
];

// Danh sách Mã Voucher áp dụng
const VOUCHERS = {
  "GENZ10": { discountPercent: 10, minOrder: 0, desc: "Giảm 10% cho thành viên Gen Z" },
  "FREESHIP": { discountAmount: 30000, minOrder: 300000, desc: "Miễn phí vận chuyển (Tối đa 30k)" },
  "VIP20": { discountPercent: 20, minOrder: 800000, desc: "Giảm 20% cho đơn hàng từ 800k" },
  "COMBO15": { discountPercent: 15, minOrder: 500000, desc: "Ưu đãi Set Mix & Match -15%" }
};

// Bảng Kích Thước Chuẩn (Size Guide)
const SIZE_GUIDE_DATA = {
  tops: [
    { size: "S", height: "1m50 - 1m62", weight: "45kg - 53kg", length: "68cm", chest: "106cm" },
    { size: "M", height: "1m63 - 1m70", weight: "54kg - 63kg", length: "71cm", chest: "112cm" },
    { size: "L", height: "1m71 - 1m78", weight: "64kg - 73kg", length: "74cm", chest: "118cm" },
    { size: "XL", height: "1m79 - 1m86", weight: "74kg - 85kg", length: "77cm", chest: "124cm" },
    { size: "Oversize", height: "Mọi chiều cao", weight: "Free Fit Boxy", length: "78cm", chest: "130cm" }
  ],
  bottoms: [
    { size: "28 / S", waist: "72cm", length: "98cm", hips: "96cm", height: "1m55 - 1m65" },
    { size: "30 / M", waist: "76cm", length: "101cm", hips: "102cm", height: "1m65 - 1m72" },
    { size: "32 / L", waist: "82cm", length: "104cm", hips: "108cm", height: "1m72 - 1m80" },
    { size: "34 / XL", waist: "88cm", length: "106cm", hips: "114cm", height: "1m78 - 1m88" }
  ]
};
