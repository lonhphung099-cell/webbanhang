<?php
/**
 * NOCTURNE STUDIO - API TRA CỨU ĐƠN HÀNG TỪ MYSQL
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/db.php';

$pdo = getDB();

if (!$pdo) {
    echo json_encode(['status' => 'error', 'message' => 'Không thể kết nối CSDL'], JSON_UNESCAPED_UNICODE);
    exit;
}

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($query)) {
    // Nếu không có param thì lấy 10 đơn mới nhất
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 10");
    $orders = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $orders], JSON_UNESCAPED_UNICODE);
    exit;
}

// Tìm theo mã đơn hàng hoặc SĐT khách hàng
$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_code = ? OR customer_phone = ? ORDER BY created_at DESC");
$stmt->execute([$query, $query]);
$orders = $stmt->fetchAll();

foreach ($orders as &$order) {
    $stmtItems = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmtItems->execute([$order['id']]);
    $order['items'] = $stmtItems->fetchAll();
}

echo json_encode(['status' => 'success', 'data' => $orders], JSON_UNESCAPED_UNICODE);
