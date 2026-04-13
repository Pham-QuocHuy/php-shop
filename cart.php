<?php
// cart.php - Xử lý giỏ hàng (có số lượng)
session_start();
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để sử dụng giỏ hàng.']);
    exit;
}

$action = $_POST['action'] ?? '';
$user_id = $_SESSION['user_id'];

if ($action === 'get_count') {
    $stmt = $pdo->prepare("SELECT SUM(quantity) AS total FROM cart WHERE user_id = ? AND status = 'in_cart'");
    $stmt->execute([$user_id]);
    $row = $stmt->fetch();
    echo json_encode([
        'success' => true,
        'cart_count' => (int) ($row['total'] ?? 0)
    ]);
    exit;
}

// ── LIST ─────────────────────────────────────────────────────
if ($action === 'list') {
    $stmt = $pdo->prepare("
        SELECT c.id, c.product_id, c.quantity, c.status, c.updated_at,
               p.name, p.price, p.image_path, p.stock
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ? AND c.status = 'in_cart'
        ORDER BY c.updated_at DESC
    ");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll();
    echo json_encode(['success' => true, 'items' => $items]);
    exit;
}

// ── Các action cần product_id ─────────────────────────────────
$product_id = intval($_POST['product_id'] ?? 0);
$quantity = max(1, intval($_POST['quantity'] ?? 1));

if (!$product_id && $action !== 'list') {
    echo json_encode(['success' => false, 'message' => 'Sản phẩm không hợp lệ.']);
    exit;
}

if ($action === 'add') {
    // Kiểm tra sản phẩm tồn tại & còn hàng
    $check = $pdo->prepare("SELECT id, stock, name FROM products WHERE id = ?");
    $check->execute([$product_id]);
    $prod = $check->fetch();

    if (!$prod) {
        echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại.']); exit;
    }
    if ($prod['stock'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'Sản phẩm đã hết hàng.']); exit;
    }
    if ($quantity > $prod['stock']) {
        echo json_encode(['success' => false, 'message' => "Chỉ còn {$prod['stock']} sản phẩm trong kho."]); exit;
    }

    // Kiểm tra đã có trong giỏ chưa
    $stmt = $pdo->prepare("SELECT id, status, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    $existing = $stmt->fetch();

    if ($existing && $existing['status'] === 'in_cart') {
        $new_qty = $existing['quantity'] + $quantity;
        if ($new_qty > $prod['stock']) {
            echo json_encode(['success' => false, 'message' => "Chỉ còn {$prod['stock']} sản phẩm trong kho."]); exit;
        }
        $pdo->prepare("UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ?")
            ->execute([$new_qty, $existing['id']]);
    } elseif ($existing && $existing['status'] === 'removed') {
        $pdo->prepare("UPDATE cart SET status = 'in_cart', quantity = ?, updated_at = NOW() WHERE id = ?")
            ->execute([$quantity, $existing['id']]);
    } else {
        $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity, status) VALUES (?, ?, ?, 'in_cart')")
            ->execute([$user_id, $product_id, $quantity]);
    }

    // Sau khi thêm/cập nhật, tính tổng số lượng giỏ hàng
    $stmt = $pdo->prepare("SELECT SUM(quantity) AS total FROM cart WHERE user_id = ? AND status = 'in_cart'");
    $stmt->execute([$user_id]);
    $row = $stmt->fetch();
    $cart_count = $row['total'] ?? 0;

    echo json_encode([
        'success' => true,
        'message' => 'Đã thêm vào giỏ hàng!',
        'cart_count' => $cart_count
    ]);
    exit;
}


if ($action === 'update_qty') {
    if ($quantity < 1) {
        echo json_encode(['success' => false, 'message' => 'Số lượng không hợp lệ.']);
        exit;
    }
    // Kiểm tra tồn kho
    $stock = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
    $stock->execute([$product_id]);
    $prod = $stock->fetch();
    if ($quantity > $prod['stock']) {
        echo json_encode(['success' => false, 'message' => "Chỉ còn {$prod['stock']} sản phẩm trong kho."]);
        exit;
    }
    $pdo->prepare("UPDATE cart SET quantity = ?, updated_at = NOW() WHERE user_id = ? AND product_id = ? AND status = 'in_cart'")
        ->execute([$quantity, $user_id, $product_id]);
    echo json_encode(['success' => true, 'message' => 'Đã cập nhật số lượng.']);
    exit;
}

if ($action === 'remove') {
    $pdo->prepare("UPDATE cart SET status = 'removed', updated_at = NOW() WHERE user_id = ? AND product_id = ? AND status = 'in_cart'")
        ->execute([$user_id, $product_id]);
    // Tính lại tổng số lượng
    $stmt = $pdo->prepare("SELECT SUM(quantity) AS total 
                           FROM cart 
                           WHERE user_id = ? AND status = 'in_cart'");
    $stmt->execute([$user_id]);
    $row = $stmt->fetch();
    $cart_count = $row['total'] ?? 0;

    echo json_encode([
        'success' => true,
        'message' => 'Đã xóa khỏi giỏ hàng.',
        'cart_count' => $cart_count
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action không hợp lệ.']);
?>