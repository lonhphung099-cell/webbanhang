<?php
/**
 * NOCTURNE STUDIO - API KIỂM TRA MÃ GIẢM GIÁ TỪ MYSQL
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/db.php';

$pdo = getDB();

if (!$pdo) {
    echo json_encode(['status' => 'error', 'message' => 'Không thể kết nối CSDL'], JSON_UNESCAPED_UNICODE);
    exit;
}

$code = isset($_GET['code']) ? strtoupper(trim($_GET['code'])) : '';
$subtotal = isset($_GET['subtotal']) ? (float)$_GET['subtotal'] : 0;

if (empty($code)) {
    echo json_encode(['status' => 'error', 'message' => 'Vui lòng nhập mã giảm giá'], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM vouchers WHERE code = ? AND status = 'active'");
$stmt->execute([$code]);
$voucher = $stmt->fetch();

if (!$voucher) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Mã giảm giá không tồn tại hoặc đã hết hạn'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($subtotal < (float)$voucher['min_order']) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Mã này áp dụng cho đơn hàng từ ' . number_format($voucher['min_order'], 0, ',', '.') . '₫'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'status' => 'success',
    'data' => [
        'code' => $voucher['code'],
        'discount_percent' => (int)$voucher['discount_percent'],
        'discount_amount' => (float)$voucher['discount_amount'],
        'min_order' => (float)$voucher['min_order'],
        'description' => $voucher['description']
    ]
], JSON_UNESCAPED_UNICODE);
