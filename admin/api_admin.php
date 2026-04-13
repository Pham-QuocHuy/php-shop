<?php
// admin/api_admin.php - API xử lý AJAX cho Admin
session_start();
require_once __DIR__ . '/../db.php';

header('Content-Type: application/json');

// 1. Kiểm tra quyền admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Bạn không có quyền truy cập.']);
    exit;
}

$action = $_GET['action'] ?? '';

// ─── Lấy chi tiết đơn hàng ─────────────────────────────
if ($action === 'get_order_details') {
    $order_id = intval($_GET['id'] ?? 0);

    if (!$order_id) {
        echo json_encode(['success' => false, 'message' => 'ID đơn hàng không hợp lệ.']);
        exit;
    }

    // Lấy thông tin đơn hàng
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();

    if (!$order) {
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy đơn hàng.']);
        exit;
    }

    // Lấy các sản phẩm trong đơn hàng
    $stmt = $pdo->prepare("
        SELECT oi.*, p.name, p.image_path 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$order_id]);
    $items = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'order' => $order,
        'items' => $items
    ]);
    exit;
}

// ─── Lấy danh sách thông báo cho Admin ──────────────────
if ($action === 'get_notifications') {
    $showAll = isset($_GET['all']) && $_GET['all'] == '1';
    $limit = $showAll ? 100 : 20;

    // Thông báo cho Admin là những thông báo có user_id IS NULL
    $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id IS NULL ORDER BY created_at DESC LIMIT $limit");
    $stmt->execute();
    $items = $stmt->fetchAll();

    $unread_count = $pdo->query("SELECT COUNT(*) FROM notifications WHERE user_id IS NULL AND is_read = 0")->fetchColumn();

    echo json_encode(['success' => true, 'notifications' => $items, 'unread_count' => (int) $unread_count]);
    exit;
}

// ─── Đánh dấu đã đọc cho Admin ──────────────────────────
if ($action === 'mark_read') {
    $id = intval($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
        $stmt->execute([$id]);
    }
    echo json_encode(['success' => true]);
    exit;
}

// ─── Đánh dấu TẤT CẢ đã đọc cho Admin ───────────────────
if ($action === 'mark_all_read') {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id IS NULL");
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
}

// ─── Xóa thông báo cho Admin ─────────────────────────────
if ($action === 'delete_notification') {
    $id = intval($_POST['id'] ?? 0);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ? AND user_id IS NULL");
        $stmt->execute([$id]);
    }
    echo json_encode(['success' => true]);
    exit;
}

// ─── Xóa TẤT CẢ thông báo cho Admin ──────────────────────
if ($action === 'delete_all_notifications') {
    $stmt = $pdo->prepare("DELETE FROM notifications WHERE user_id IS NULL");
    $stmt->execute();
    echo json_encode(['success' => true]);
    exit;
}



// // ─── Lấy danh sách đơn hàng (PHÂN TRANG AJAX) ─────────────
// if ($action === 'get_orders') {
//     $page = max(1, intval($_GET['page'] ?? 1));
//     $limit = 5;
//     $offset = ($page - 1) * $limit;

//     // Lấy đơn hàng
//     $stmt = $pdo->prepare("
//     SELECT o.*, u.username 
//     FROM orders o
//     LEFT JOIN users u ON o.user_id = u.id
//     ORDER BY o.id DESC
//     LIMIT :limit OFFSET :offset
// ");
//     $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
//     $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
//     $stmt->execute();
//     $orders = $stmt->fetchAll();

//     // Tổng số đơn
//     $total = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

//     echo json_encode([
//         'success' => true,
//         'orders' => $orders,
//         'totalPages' => ceil($total / $limit)
//     ]);
//     exit;
// }
// // ─── Lấy TẤT CẢ đơn hàng ─────────────────────────────
// if ($action === 'get_all_orders') {

//     $stmt = $pdo->query("
//         SELECT * FROM orders 
//         ORDER BY id DESC
//     ");
//     $orders = $stmt->fetchAll();

//     echo json_encode([
//         'success' => true,
//         'orders' => $orders
//     ]);
//     exit;
// }
// if ($action === 'get_orders') {

//     $page = max(1, intval($_GET['page'] ?? 1));
//     $limit = 5;
//     $offset = ($page - 1) * $limit;

//     $total = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

//     $stmt = $pdo->prepare("
//         SELECT o.*, u.username 
//         FROM orders o
//         LEFT JOIN users u ON o.user_id = u.id
//         ORDER BY o.created_at DESC
//         LIMIT $limit OFFSET $offset
//     ");
//     $stmt->execute();

//     echo json_encode([
//         'orders' => $stmt->fetchAll(),
//         'totalPages' => ceil($total / $limit)
//     ]);
//     exit;
// }

// ─── Lấy thông tin 1 sản phẩm ──────────────────────────
if ($action === 'get_product') {
    $id = intval($_GET['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    if ($p) {
        echo json_encode(['success' => true, 'product' => $p]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Không tìm thấy SP.']);
    }
    exit;
}

// ─── Cập nhật sản phẩm ──────────────────────────────────
if ($action === 'update_product') {
    $id = intval($_POST['id'] ?? 0);
    $code = trim($_POST['product_code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $spec = trim($_POST['specification'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $desc = trim($_POST['description'] ?? '');

    if (!$id || !$code || !$name || !$price) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin bắt buộc.']);
        exit;
    }

    try {
        // Check image update
        $imgPath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $newName = uniqid('prod_') . '.' . $ext;
                $dest = __DIR__ . '/../images/' . $newName;
                if (!is_dir(__DIR__ . '/../images/')) mkdir(__DIR__ . '/../images/', 0755, true);
                if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                    $imgPath = 'images/' . $newName;
                }
            }
        }

        if ($imgPath) {
            $stmt = $pdo->prepare("UPDATE products SET product_code=?, name=?, brand=?, specification=?, price=?, stock=?, description=?, image_path=? WHERE id=?");
            $stmt->execute([$code, $name, $brand, $spec, $price, $stock, $desc, $imgPath, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE products SET product_code=?, name=?, brand=?, specification=?, price=?, stock=?, description=? WHERE id=?");
            $stmt->execute([$code, $name, $brand, $spec, $price, $stock, $desc, $id]);
        }

        echo json_encode(['success' => true, 'message' => 'Đã cập nhật sản phẩm thành công!']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
    }
    exit;
}