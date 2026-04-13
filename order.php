<?php
// order.php - Xử lý đặt hàng: tạo đơn, trừ stock, xóa giỏ
session_start();
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập.']);
    exit;
}

$action = $_POST['action'] ?? '';
$user_id = $_SESSION['user_id'];

// ── Lấy thông tin giỏ hàng để hiển thị form ──────────────────
if ($action === 'get_cart_summary') {
    $stmt = $pdo->prepare("
        SELECT c.product_id, c.quantity,
               p.name, p.price, p.stock, p.image_path
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ? AND c.status = 'in_cart'
        ORDER BY c.updated_at DESC
    ");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll();

    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    echo json_encode(['success' => true, 'items' => $items, 'total' => $total]);
    exit;
}

// ── Đặt hàng ─────────────────────────────────────────────────
if ($action === 'place_order') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $note = trim($_POST['note'] ?? '');

    if (!$full_name || !$phone || !$address) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ họ tên, số điện thoại và địa chỉ.']);
        exit;
    }

    // Lấy giỏ hàng
    $stmt = $pdo->prepare("
        SELECT c.product_id, c.quantity,
               p.name, p.price, p.stock
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ? AND c.status = 'in_cart'
    ");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll();

    if (empty($cart_items)) {
        echo json_encode(['success' => false, 'message' => 'Giỏ hàng trống.']);
        exit;
    }

    // Kiểm tra tồn kho trước khi xử lý
    foreach ($cart_items as $item) {
        if ($item['stock'] < $item['quantity']) {
            echo json_encode([
                'success' => false,
                'message' => "Sản phẩm «{$item['name']}» chỉ còn {$item['stock']} sản phẩm, không đủ số lượng yêu cầu."
            ]);
            exit;
        }
    }

    // Tính tổng tiền
    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Bắt đầu transaction
    $pdo->beginTransaction();
    try {
        // Tạo đơn hàng
        $stmt = $pdo->prepare("
            INSERT INTO orders (user_id, full_name, phone, address, note, total_amount, status)
            VALUES (?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([$user_id, $full_name, $phone, $address, $note, $total]);
        $order_id = $pdo->lastInsertId();

        // Thêm từng sản phẩm vào order_items và trừ stock
        $ins = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
        $upd = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

        foreach ($cart_items as $item) {
            $ins->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
            $upd->execute([$item['quantity'], $item['product_id']]);
        }

        // Xóa giỏ hàng (đánh dấu removed)
        $pdo->prepare("UPDATE cart SET status = 'removed', updated_at = NOW() WHERE user_id = ? AND status = 'in_cart'")
            ->execute([$user_id]);

        $pdo->commit();

        // Tạo thông báo cho Admin
        $user_name = $_SESSION['username'] ?? 'Khách';
        $old_id_for_admin = $_SESSION['editing_order_id'] ?? null;
        
        if ($old_id_for_admin) {
            $notiTitle = "Đơn cập nhật #{$order_id}";
            $notiMsg = "Khách hàng {$user_name} vừa cập nhật đơn hàng #{$old_id_for_admin} thành đơn hàng mới #{$order_id}. Tổng trị giá: " . number_format($total, 0, ',', '.') . "đ.";
        } else {
            $notiTitle = "Đơn hàng mới #{$order_id}";
            $notiMsg = "Khách hàng {$user_name} vừa đặt một đơn hàng mới #{$order_id} với tổng trị giá " . number_format($total, 0, ',', '.') . "đ.";
        }

        $insNoti = $pdo->prepare("INSERT INTO notifications (user_id, title, message, order_id) VALUES (NULL, ?, ?, ?)");
        $insNoti->execute([$notiTitle, $notiMsg, $order_id]);

        // Tạo thông báo cho User
        $old_id = $_SESSION['editing_order_id'] ?? null;
        if ($old_id) {
            $userNotiTitle = "Cập nhật đơn hàng thành công";
            $userNotiMsg = "Bạn đã cập nhật đơn hàng #{$old_id} thành đơn hàng mới #{$order_id} thành công.";
            unset($_SESSION['editing_order_id']); // Xóa sau khi dùng
        } else {
            $userNotiTitle = "Đặt hàng thành công";
            $userNotiMsg = "Đơn hàng #{$order_id} của bạn đã được đặt thành công. Chúng tôi sẽ sớm liên hệ!";
        }
        $insUserNoti = $pdo->prepare("INSERT INTO notifications (user_id, title, message, order_id) VALUES (?, ?, ?, ?)");
        $insUserNoti->execute([$user_id, $userNotiTitle, $userNotiMsg, $order_id]);

        echo json_encode([
            'success' => true,
            'message' => 'Đặt hàng thành công! Chúng tôi sẽ liên hệ xác nhận sớm.',
            'order_id' => $order_id
        ]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action không hợp lệ.']);
?>