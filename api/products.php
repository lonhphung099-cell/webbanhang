<?php
/**
 * NOCTURNE STUDIO - API LẤY DANH SÁCH & LỌC SẢN PHẨM TỪ MYSQL
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/db.php';

$pdo = getDB();

if (!$pdo) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Không thể kết nối đến cơ sở dữ liệu MySQL. Vui lòng kiểm tra file config/db.php và import database.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Nếu yêu cầu lấy 1 sản phẩm theo ID
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug 
                           FROM products p 
                           JOIN categories c ON p.category_id = c.id 
                           WHERE p.id = ?");
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch();

    if ($product) {
        // Decode JSON fields
        $product['gallery'] = json_decode($product['gallery'] ?? '[]', true);
        $product['colors'] = json_decode($product['colors'] ?? '[]', true);
        $product['specs'] = json_decode($product['specs'] ?? '{}', true);
        $product['sizes'] = !empty($product['sizes']) ? explode(',', $product['sizes']) : [];

        echo json_encode(['status' => 'success', 'data' => $product], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy sản phẩm'], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

// Lọc sản phẩm
$category = isset($_GET['category']) ? trim($_GET['category']) : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$size = isset($_GET['size']) ? trim($_GET['size']) : 'all';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'featured';

$sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE 1=1";
$params = [];

if ($category !== 'all' && !empty($category)) {
    $sql .= " AND c.slug = ?";
    $params[] = $category;
}

if (!empty($search)) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)";
    $searchTerm = "%{$search}%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

if ($size !== 'all' && !empty($size)) {
    $sql .= " AND FIND_IN_SET(?, p.sizes)";
    $params[] = $size;
}

// Sắp xếp
switch ($sort) {
    case 'price-asc':
        $sql .= " ORDER BY p.price ASC";
        break;
    case 'price-desc':
        $sql .= " ORDER BY p.price DESC";
        break;
    case 'rating':
        $sql .= " ORDER BY p.rating DESC, p.review_count DESC";
        break;
    case 'newest':
        $sql .= " ORDER BY p.is_new DESC, p.created_at DESC";
        break;
    default:
        $sql .= " ORDER BY p.is_trending DESC, p.id ASC";
        break;
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    foreach ($products as &$p) {
        $p['gallery'] = json_decode($p['gallery'] ?? '[]', true);
        $p['colors'] = json_decode($p['colors'] ?? '[]', true);
        $p['specs'] = json_decode($p['specs'] ?? '{}', true);
        $p['sizes'] = !empty($p['sizes']) ? explode(',', $p['sizes']) : [];
        $p['price'] = (float)$p['price'];
        $p['original_price'] = $p['original_price'] ? (float)$p['original_price'] : null;
        $p['rating'] = (float)$p['rating'];
        $p['review_count'] = (int)$p['review_count'];
    }

    echo json_encode([
        'status' => 'success',
        'count' => count($products),
        'data' => $products
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
