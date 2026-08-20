<?php
/**
 * NOCTURNE STUDIO - API XỬ LÝ ĐẶT HÀNG & LƯU VÀO CSDL MYSQL
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once __DIR__ . '/../config/db.php';

$pdo = getDB();

if (!$pdo) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Không thể kết nối cơ sở dữ liệu MySQL'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || empty($data['items']) || empty($data['customer'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Dữ liệu đơn hàng không hợp lệ'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$customer = $data['customer'];
$items = $data['items'];
$financials = $data['financials'] ?? [];
$paymentMethod = $data['paymentMethod'] ?? 'COD';

// Sinh mã đơn hàng dạng NOC-XXXXXX
$orderCode = 'NOC-' . strtoupper(substr(uniqid(), -6));

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO orders 
        (order_code, customer_name, customer_phone, customer_address, customer_city, customer_note, subtotal, discount, shipping_fee, total_amount, payment_method, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");

    $stmt->execute([
        $orderCode,
        $customer['name'],
        $customer['phone'],
        $customer['address'],
        $customer['city'] ?? 'TP. Hồ Chí Minh',
        $customer['note'] ?? '',
        $financials['subtotal'] ?? 0,
        $financials['discount'] ?? 0,
        $financials['shipping'] ?? 0,
        $financials['total'] ?? 0,
        $paymentMethod
    ]);

    $orderId = $pdo->lastInsertId();

    // Thêm các món hàng vào order_items
    $stmtItem = $pdo->prepare("INSERT INTO order_items 
        (order_id, product_id, product_name, size, color, quantity, price, image) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($items as $item) {
        $stmtItem->execute([
            $orderId,
            $item['id'],
            $item['name'],
            $item['size'] ?? 'Free Size',
            $item['color'] ?? 'Mặc định',
            $item['quantity'] ?? 1,
            $item['price'] ?? 0,
            $item['image'] ?? ''
        ]);

        // Cập nhật tồn kho sản phẩm
        $stmtStock = $pdo->prepare("UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?");
        $stmtStock->execute([$item['quantity'] ?? 1, $item['id']]);
    }

    $pdo->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Đặt hàng thành công!',
        'order_code' => $orderCode,
        'order_id' => $orderId,
        'total' => $financials['total'] ?? 0
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode([
        'status' => 'error',
        'message' => 'Lỗi khi lưu đơn hàng: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
