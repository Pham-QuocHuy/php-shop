<?php
// api_user_order.php - Xử lý thông báo và quản lý đơn hàng cho User
session_start();
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ── 1. Lấy danh sách thông báo ─────────────────────────
if ($action === 'get_notifications') {
    $stmt = $pdo->prepare("
        SELECT * FROM notifications 
        WHERE user_id = ? 
        ORDER BY created_at DESC LIMIT 20
    ");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll();
    
    $unread_count = 0;
    foreach($items as $item) {
        if(!$item['is_read']) $unread_count++;
    }

    echo json_encode(['success' => true, 'notifications' => $items, 'unread_count' => $unread_count]);
    exit;
}

// ── 2. Đánh dấu đã đọc ──────────────────────────────────
if ($action === 'mark_read') {
    $id = intval($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
        $stmt->execute([$id]);
    }
    echo json_encode(['success' => true]);
    exit;
}

// ── 2b. Xóa thông báo ───────────────────────────────────
if ($action === 'delete_notification') {
    $id = intval($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
    }
    echo json_encode(['success' => true]);
    exit;
}

// ── 3. Lấy chi tiết đơn hàng (cho Popup) ───────────────
if ($action === 'get_order_details') {
    $order_id = intval($_GET['id'] ?? 0);
    
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();

    if (!$order) {
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy đơn hàng.']);
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT oi.*, p.name, p.image_path 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$order_id]);
    $items = $stmt->fetchAll();

    echo json_encode(['success' => true, 'order' => $order, 'items' => $items]);
    exit;
}

// ── 4. Hủy đơn hàng ─────────────────────────────────────
if ($action === 'cancel_order') {
    $order_id = intval($_POST['id'] ?? 0);
    
    $stmt = $pdo->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $status = $stmt->fetchColumn();

    $forbidden = ['shipping', 'done', 'cancelled'];
    if (in_array($status, $forbidden)) {
        $msg = 'Không thể hủy đơn hàng này';
        if($status === 'shipping') $msg = 'Đơn hàng đang được giao, không thể tự hủy.';
        if($status === 'done') $msg = 'Đơn hàng đã hoàn thành.';
        echo json_encode(['success' => false, 'message' => $msg]);
        exit;
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$order_id]);

        // Hoàn lại stock
        $stmt = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
        $stmt->execute([$order_id]);
        $items = $stmt->fetchAll();
        
        $upd = $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
        foreach($items as $item) {
            $upd->execute([$item['quantity'], $item['product_id']]);
        }

        // Cập nhật thông báo cũ của đơn hàng này
        $updNoti = $pdo->prepare("UPDATE notifications SET title = ?, message = ? WHERE order_id = ? AND user_id = ?");
        $updNoti->execute([
            "Đơn hàng đã hủy", 
            "Đơn hàng #{$order_id} của bạn đã được hủy thành công. Bạn có thể đặt lại vào giỏ hàng.",
            $order_id,
            $user_id
        ]);

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Đã hủy đơn hàng thành công.']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
    }
    exit;
}

// ── 5. Đặt lại (Re-order) ────────────────────────────────
if ($action === 'reorder') {
    $order_id = intval($_POST['id'] ?? 0);
    
    $pdo->beginTransaction();
    try {
        // 1. Lấy trạng thái và thông tin đơn hàng
        $stmt = $pdo->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$order_id, $user_id]);
        $status = $stmt->fetchColumn();

        if (!$status) {
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy đơn hàng.']);
            exit;
        }

        // 2. Nếu đơn hàng chưa hoàn thành, thực hiện hủy để "sửa"
        if ($status === 'pending' || $status === 'confirmed') {
            // Cập nhật trạng thái đơn hàng thành 'cancelled'
            $stmt = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
            $stmt->execute([$order_id]);

            // Hoàn lại stock
            $stmt = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
            $stmt->execute([$order_id]);
            $items_to_restore = $stmt->fetchAll();
            
            $updProduct = $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
            foreach($items_to_restore as $item) {
                $updProduct->execute([$item['quantity'], $item['product_id']]);
            }

            // Lưu ID đơn hàng đang sửa vào session
            $_SESSION['editing_order_id'] = $order_id;

            // Cập nhật thông báo cũ thành "Đã hủy"
            $updNoti = $pdo->prepare("UPDATE notifications SET title = ?, message = ? WHERE order_id = ? AND user_id = ?");
            $updNoti->execute([
                "Đơn hàng đang sửa", 
                "Đơn hàng #{$order_id} đã được đưa vào giỏ hàng để bạn chỉnh sửa lại.",
                $order_id,
                $user_id
            ]);

            // [MỚI] Thông báo cho Admin
            $user_name = $_SESSION['username'] ?? 'Khách';
            $admNotiTitle = "Khách đang sửa đơn #{$order_id}";
            $admNotiMsg = "Khách hàng {$user_name} đã chọn chỉnh sửa lại đơn hàng #{$order_id}. Đơn cũ đã tạm hủy.";
            $insAdmNoti = $pdo->prepare("INSERT INTO notifications (user_id, title, message, order_id) VALUES (NULL, ?, ?, ?)");
            $insAdmNoti->execute([$admNotiTitle, $admNotiMsg, $order_id]);
        }

        // 3. Đưa các món hàng vào giỏ hàng
        $stmt = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
        $stmt->execute([$order_id]);
        $items = $stmt->fetchAll();

        foreach($items as $item) {
            $check = $pdo->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ? AND status = 'in_cart'");
            $check->execute([$user_id, $item['product_id']]);
            $cart_id = $check->fetchColumn();

            if ($cart_id) {
                $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?")
                    ->execute([$item['quantity'], $cart_id]);
            } else {
                $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity, status) VALUES (?, ?, ?, 'in_cart')")
                    ->execute([$user_id, $item['product_id'], $item['quantity']]);
            }
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Đã đưa đơn hàng vào giỏ hàng để chỉnh sửa.']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Hành động không hợp lệ.']);
